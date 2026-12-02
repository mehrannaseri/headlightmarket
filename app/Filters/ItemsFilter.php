<?php
/**
 * Created by PhpStorm.
 * User: Kubak
 * Date: 6/25/2019
 * Time: 11:39 AM
 */

namespace App\Filters;


class ItemsFilter
{
    public function filter($builder, $value)
    {
        return $builder->whereHas('values', function ($builder) use ($value){
            $builder->whereIn('id' , explode(',', $value));
        });
    }
}
