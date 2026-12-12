<?php

use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Database\Migrations\Migration;

/**
 * Every product, category, article and tag gets a flag (its url), made from its name as the panel
 * now does on save. Without one a category page could not be found at all and Helper::link gave no
 * link for models with no metatags row. Old name-based urls of products, articles and tags still
 * resolve and redirect to the flag.
 */
class FillMissingSeoFlags extends Migration
{
    public function up()
    {
        foreach ([Product::class, Category::class, Blog::class, Tag::class] as $class) {
            $query = method_exists($class, 'bootSoftDeletes') ? $class::withTrashed() : $class::query();
            $query->with('metaTag')->get()->each(function ($model) use ($class) {
                $metaTag = $model->metaTag ?: $model->metaTag()->make();
                if ($metaTag->flag != '')
                    return;
                $flag = $class::flagFromName($model->seoName(), $metaTag->id);
                if ($flag)
                    $metaTag->fill(['flag' => $flag])->save();
            });
        }
    }

    public function down()
    {
        // the flags are urls by now; they stay
    }
}
