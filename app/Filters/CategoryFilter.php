<?php
/**
 * Created by PhpStorm.
 * User: Kubak
 * Date: 7/13/2019
 * Time: 11:47 AM
 */

namespace App\Filters;


use App\Models\Category;

class CategoryFilter
{
    public function filter($builder, $value)
    {
        $category = Category::where('parent_id', $value)->pluck('id')->toArray();

        return $builder->whereHas('categories', function($builder) use ($category, $value){
            $builder->whereIn('category_id' , $category)
                ->orWhere('category_id', $value);
        });
    }
}
