<?php

namespace App\Http\Controllers;

use App\Libraries\Filter;
use App\Libraries\Helper;
use App\Libraries\SchemaGenerator;
use App\Models\Category;
use App\Models\MetaTag;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Spatie\SchemaOrg\Schema;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public $paginate = 12;
    public function index($title)
    {

        $metatag = MetaTag::with(['model' => function($query){
            $query->with('faq_schema', 'metaTag', 'seo_text.file');
            $query->whereNull('deleted_at');
        }])->where('model_type', Category::class)->byFlag($title)->first();

        $category = optional($metatag)->model;

        if(! $category)
            return abort(404);

        if($category and $category->metaTag !== NULL AND $category->metaTag->flag != NULL AND $title != $category->metaTag->flag)
            return redirect(Helper::link($category), 301);
        $child = Category::where('coding', 'LIKE', $category->coding.'%')->get();

        $products = Product::whereHas('categories', function($query) use ($child){
            $query->whereIn('id', $child->pluck('id'));
        })->orderByDesc('quantity')->orderByDesc('id')->paginate($this->paginate);

        $filters = Filter::generate($child);
        $child->forget(0);

        $list_schema = SchemaGenerator::list($products);

        return view('products', compact('category', 'child', 'products', 'filters', 'list_schema'));
    }

    public function filter($id, Request $request)
    {
//        $filter = array();
//        foreach($request->filter as $key=> $value){
//            $filter[$key] = explode(',', $value);
//        }
        $category = Category::find($id);

        $child = Category::where('coding', 'LIKE', $category->coding.'%')->pluck('id')->toArray();

        $products = Product::filter($request)->whereHas('categories', function($query) use($child){
            $query->whereIn('category_id', $child);
        })->orderByDesc('created_at')->paginate($this->paginate)->withQueryString();
        $paginate = $products->links('part.pagination')->render();
        $view = View::make('part.card', ['products' => $products, 'size' => 'col-xs-12 col-sm-4 col-lg-3'])->render();
        return response()->json(['list' => $view, 'paginate' => $paginate]);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
