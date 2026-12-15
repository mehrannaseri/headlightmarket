<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\HomeSection;
use App\Models\NewsLetter;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    public function index()
    {
        // categories without any product are left off the home page
        $categories = Category::with('file.data', 'metaTag')->hasProducts()
            ->where('selected', 1)
            ->orderByDesc('created_at')->get();
        // nothing picked as "selected" yet: show the part-type categories of the vehicle finder
        if($categories->isEmpty())
            $categories = Category::with('file.data', 'metaTag')->hasProducts()->where('in_finder', 1)->orderBy('coding')->get();

//        $best_sales = Product::with('file.data', 'price', 'discount')->where('best_sale', 1)->limit(6)->get();
//        $new_products = Product::with('file.data', 'price', 'discount')->where('new', 1)->orderByDesc('created_at')->limit(6)->get();
        $sliders = Banner::getSlider();
        $top_banners = Banner::getBanners('top', 3);
        $bottom_banners = Banner::getBanners('bottom', 2);
        $middle_right_banners = Banner::getBanners('middle-right', 2);
        $middle_center_banners = Banner::getBanners('middle-center', 1);
        $middle_left_banners = Banner::getBanners('middle-left', 2);
        $middle_banners = array('right' => $middle_right_banners , 'center' => $middle_center_banners, 'left' => $middle_left_banners);
        $blogs =  Blog::with('active_comments', 'file', 'metaTag')
            ->where('publication_at', '<=', \Morilog\Jalali\Jalalian::now()->format('Y-m-d H:i:s'))
            ->orWhere('publication_at', NULL)->orderByDesc('publication_at')->limit(3)->get();

        // special offers: discounted ones first (ending soonest first), then the ones picked in the panel
        $offers = Product::with('file.data', 'price', 'discount')->onOffer()->orderByDesc('id')->limit(16)->get()
            ->sortBy(function($product){ return $product->discount ? '0 '.$product->discount->expire_at : '1'; })->values();

        // sections with nothing in them have no content type to render (and would break the view)
        $sections = HomeSection::with('contents.content')->orderBy('position')->get()
            ->filter(function($section){ return $section->contents->isNotEmpty(); })->values();

        return view('index',
            compact('sliders', 'top_banners', 'categories', 'middle_banners', 'bottom_banners', 'blogs', 'sections', 'offers'));
    }

    public function offers()
    {
        $products = Product::with('file.data', 'price', 'discount')->onOffer()->orderByDesc('id')->paginate(24);
        return view('offers', compact('products'));
    }

    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:newsletters,email,'.$request->email
        ]);
        if($validator->fails())
            return response()->json(['status' => 0 ,'message' => 'ایمیل تکراری است']);
        NewsLetter::create([
            'email' => $request->email,
        ]);
        return response()->json(['status' => 200 ,'message' => 'از عضویت شما متشکریم']);
    }

  	public function search(Request $request)
    {
       $q = $request->q;

      	if(empty($q) or $q == ''){
         	 return $this->index();
        }


      // multi-word queries (e.g. "چراغ جلو پژو 206" from the vehicle finder) also match
      // products that contain every word, in any order
      $words = array_values(array_filter(preg_split('/\s+/u', trim($q))));

      $q = '%'.$q.'%';

        $products = Product::with('file.data', 'price', 'discount')->where(function($query) use ($q, $words){
        	$query->where('name', 'like', $q)
              ->orWhere('detail', 'like', $q)
              ->orWhere('model', 'like', $q)
              ->orWhereHas('carModels', function($query) use ($q){ $query->where('car_models.name', 'like', $q); })
              ->orWhereHas('categories', function($query) use ($q){ $query->where('categories.title', 'like', $q); });
          $query->when(count($words) > 1, function($query) use ($words){
            $query->orWhere(function($query) use ($words){
              foreach ($words as $word){
                $query->where(function($query) use ($word){
                  // a word may also be the car model ("206") or the category ("کاسه") the product is linked to
                  $query->where('name', 'like', '%'.$word.'%')
                      ->orWhere('model', 'like', '%'.$word.'%')
                      ->orWhereHas('carModels', function($query) use ($word){ $query->where('car_models.name', 'like', '%'.$word.'%'); })
                      ->orWhereHas('categories', function($query) use ($word){ $query->where('categories.title', 'like', '%'.$word.'%'); });
                });
              }
            });
          });
        })->orderByDesc('created_at')->paginate(12, ['*'], 'products')->withQueryString();

        $blogs =  Blog::with('active_comments', 'file', 'metaTag')
          	->where(function($query) use ($q){
            	$query->where('title', 'like', $q)
                ->orWhere('detail', 'like', $q)
                ->orWhere('summary', 'like', $q);
              $q = explode(' ', $q);
          $query->when(count($q) > 1, function($query) use ($q){
              foreach ($q as $value){
                  $query->where('title', 'like', $value)
                      ->orWhere('detail', 'like', $value)
                      ->orWhere('summary', 'like', $value);
              }
            });
            })
            ->where('publication_at', '<=', \Morilog\Jalali\Jalalian::now()->format('Y-m-d H:i:s'))
            ->orWhere('publication_at', NULL)->orderByDesc('publication_at')
            ->paginate(9, ['*'], 'blogs')->withQueryString();
        return view('search',
            compact('products', 'blogs'));
    }

}
