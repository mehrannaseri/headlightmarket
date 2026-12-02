<?php


namespace App\Libraries;


use App\Models\Attribute;
use App\Models\Category;
use App\Models\Price;
use App\Models\Product;
use App\Models\Value;
use Illuminate\Support\Facades\View;
use phpDocumentor\Reflection\Types\Static_;

class Filter
{
    public static function generate($category)
    {
        $category = $category->pluck('id')->toArray();

        $products = (new static())->get_products($category);

        $filters = (new static())->get_properties($products);

        $price_range = (new static())->get_price_range($products);

        return array($filters, $price_range);
    }
    protected function get_products($category)
    {
        $products_category = Product::by_category($category);
        return array_unique($products_category);
    }

    protected function get_properties($products)
    {
        $attrs = Value::get_products($products);

        $values = $attrs->pluck('id')->toArray();
        $attrs = $attrs->pluck('attribute_id')->toArray();

        return $this->generate_items($attrs,$values);
    }

    protected function generate_items($attrs,$values){
        return Attribute::generate_by_values($attrs,$values);
    }

    protected function get_price_range($products)
    {
        $max_price = Price::max($products);
        $min_price = Price::min($products);
        return array($min_price, $max_price);
    }

}
