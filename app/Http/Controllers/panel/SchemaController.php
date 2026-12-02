<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Libraries\Helper;
use App\Libraries\PanelHelper;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class SchemaController extends Controller
{
    public function index($type, $id)
    {
        switch ($type) {
            case 'Product' :
                $model = Product::withTrashed()->find($id);
            break;
            case 'Category' :
                $model = Category::with('faq_schema')->find($id);
            break;
            case 'Tag' :
                $model = Tag::find($id);
            break;
            case 'Blog' :
                $model = Blog::withTrashed()->find($id);
            break;
        }

        $schema = [];

        if($model->faq_schema){
            $schema = $model->faq_schema->data;
            $entity = json_decode($schema, true);
            $schema = $entity['mainEntity'];
        }

        return view('panel.seo.faq_schema', compact('model', 'schema'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'model_type' => 'required',
            'model_id' => 'required',
            'question' => 'required|array',
            'question.*' => 'required',
            'answer' => 'required|array',
            'answer.*' => 'required'
        ]);
        $data = [];
        foreach ($request->question as $key=> $question){
            array_push($data, [
                "@type" => "Question",
                "name" => "$question",
                "acceptedAnswer" => [
                    "@type" => "Answer",
                    "text" => $request->answer[$key]
                ]
            ]);
        }

        $schema = array(
            "@context" => "https://schema.org",
            "@type" => "FAQPage",
            "mainEntity" => $data
        );
        $data = json_encode($schema, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE);

        $model = PanelHelper::getClass($request->model_type, $request->model_id);
        if($model != ''){
            if($model->faq_schema){
                Faq::edit($model, $data);
            }
            else{
                Faq::add($model, $data);
            }
        }

        return back()->with('success', 'انجام شد');
    }
}
