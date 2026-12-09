<?php

namespace App\Http\Controllers;

use App\Libraries\Helper;
use App\Libraries\SchemaGenerator;
use App\Models\Banner;
use App\Models\BuyerComment;
use App\Models\MetaTag;
use App\Models\Product;
use App\Models\Rate;
use App\Models\Support;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\SchemaOrg\Schema;

class ProductController extends Controller
{
    public function torobpayOffer($id, Request $request)
    {
        $request->validate(['variant' => 'nullable|integer|min:1']);
        $product = Product::with('categories', 'variants')->findOrFail($id);
        $offer = null;
        if ($product->quantity > 0 && optional($product->categories->first())->online_pay) {
            $price = null;
            $variantId = null;
            if ($product->isVariable()) {
                $variant = $product->variants->firstWhere('id', (int)$request->input('variant'));
                if ($variant && $variant->quantity > 0) {
                    $price = $product->getVariantPrice($variant)[1];
                    $variantId = $variant->id;
                }
            } else {
                $price = $product->getPrice()[1];
            }
            if (is_numeric($price) && $price > 0) {
                $offer = (new \App\ThirdParty\Payment\TorobPayProductOffer())->estimate($product->id, $variantId, (int)$price);
            }
        }
        return response()->json(['offer' => $offer])->header('Cache-Control', 'no-store');
    }

    public function index($title)
    {

//        $product = Product::with(['specifications' => function($query){
//            $query->groupBy('title.title');
//        }])
//            ->with('faq_schema', 'advantage','active_comments', 'metaTag', 'rates','values.attribute', 'tags','categories', 'price', 'discount', 'files.data.size')->find($id);
//        if(! $product)
//            return abort(404);

        $relations = ['faq_schema', 'advantage', 'active_comments', 'metaTag', 'rates', 'values.attribute', 'tags', 'categories', 'price', 'discount', 'files.data.size'];
        $withProduct = ['model' => function($query) use ($relations){
            $query->with($relations);
        }];

        // only product meta tags: a category can share the same flag
        $metatag = MetaTag::with($withProduct)->where('model_type', Product::class)->byFlag($title)->first();
        $product = optional($metatag)->model;

        // a product saved without a flag is linked by its name (see Helper::link)
        if(! $product)
            $product = Product::with($relations)->whereRaw("REPLACE(name, ' ', '-') = ?", [$title])->first();

        if(! $product){
            $metatag = MetaTag::with($withProduct)->where('model_type', Product::class)->where('flag', 'like', "%{$title}%")->first();
            $product = optional($metatag)->model;
        }

        if(! $product)
            return abort(404);
        $product->loadMissing('variant_attributes', 'variants.values', 'carModels');

        if($product->metaTag !== NULL AND $product->metaTag->flag != NULL AND $title != $product->metaTag->flag)
            return redirect(Helper::link($product), 301);
        $rates['sum'] = $product->rates->avg('value');
        $rates['count'] = $product->rates->count();

        $brand = '';
        $values = [];
        $product->values->each(function($value) use (&$brand, &$values){
            if(array_key_exists($value->attribute->name, $values)){
                $val = $values[$value->attribute->name];
                $val = $val."، ".$value->value;
                $values[$value->attribute->name] = $val;
            }
            else{
                $values[$value->attribute->name] = $value->value;
            }

            if(preg_match('/^[برند]+$/', $value->attribute->name)){
                $brand = $value->value;
            }
        });

        $thumbs = collect();
        $originals = collect();
        for($i = 0; $i < sizeof($product->files); $i++){
//            if($product->files[$i]->data->size->width == 400 AND $product->files[$i]->data->size->height == 400)
//                $thumbs->push($product->files[$i]->data);
//            else
                $originals->push($product->files[$i]->data);
        }
        $supporters = Support::all();

        // specifications grouped by their title, in the order the groups were added
        $specifications = $product->specifications()->with('title')->orderBy('title_id')->orderBy('id')->get()
            ->groupBy(function($spec){
                return optional($spec->title)->title ?: \App\Models\Title::DEFAULT;
            });

        $customer_rate = -1;
        if(Auth::guard('customer')->check()){
            $rate = $product->rates()->where('user_id', Auth::id())->first();
            if( $rate){
                $customer_rate = $rate->value;
            }
        }
        $faqs = [];
        if($product->faq_schema){
            $schema = json_decode($product->faq_schema, TRUE);
            $schema = json_decode($schema['data'], TRUE);
            $schema = $schema['mainEntity'];
            foreach($schema as $schem){
                array_push($faqs, ['question' => $schem['name'], 'answer' => $schem['acceptedAnswer']['text']]);
            }
        }

//        $tags = $product->tags->pluck('id')->toArray();

//        $related_products = Product::with('file')->whereHas('tags', function($query) use ($tags){
//            $query->whereIn('tag_id', $tags);
//        })->where('id', '!=', $product->id)->orderByDesc('created_at')->get();

        $product_schema = SchemaGenerator::product($product, $brand, $originals, $rates);

        $related_products = Product::whereHas('categories', function($query) use ($product){
            $query->whereIn('id', $product->categories->pluck('id')->toArray());
        })
            ->where('id', '!=', $product->id)->orderByDesc('created_at')->limit(6)->get();

        $satisfactions = BuyerComment::whereHas('cart_item', function($query) use ($product){
            $query->where('product_id', $product->id);
        })->with('order')->where('status', 3)->orderByDesc('id')->get();


        return view('detail', compact('product', 'satisfactions', 'values', 'product_schema', 'faqs', 'brand',  'related_products', 'thumbs', 'originals', 'supporters', 'specifications', 'rates', 'customer_rate'));
    }

    public function rating(Request $request)
    {
//        if(! Auth::guard('customer')->check())
//            return response()->json(['code' => 0 , 'msg' => "برای امتیاز دادن \nلازم است وارد حساب کاربری خود شوید\n به صورت اتوماتیک به صفحه ورود منتقل می شوید", 'class' => 'warning']);
        $product = Product::find($request->id);
        if(! $product)
            return response()->json(['code' => 2, 'msg' => "خطایی رخ داد", 'class' => 'error']);

        $user_rate = $product->rates()->when(auth()->guard('customer')->check(), function($query){
            $query->where('user_id', Auth::guard('customer')->id());
        })->when(!auth()->guard('customer')->check(), function($query) use ($request){
            $query->where('ip', $request->getClientIp());
        })->first();
        if( ! $user_rate){
            $rate = Rate::add($product, $request);
            return response()->json(['code' => 100 , 'msg' => "امتیاز شما ثبت شد", 'class' => 'success', 'count' => $rate[1], 'rate' => $rate[0]]);
        }
        else{
            return response()->json(['code' => 1, 'msg' => "شما قبلا به این محصول امتیاز داده اید", 'class' => 'info']);
        }

    }
}
