<?php
/**
 * Created by PhpStorm.
 * User: Kubak
 * Date: 6/25/2019
 * Time: 11:41 AM
 */

namespace App\Filters;


use App\Models\Attribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class AbstractFilter
{
    protected $request;

    protected $filters = [];

    public function __construct(Request $request)
    {
        $this->request = $request;
    }
    public function filter(Builder $builder)
    {
        $this->filters = array_merge($this->filters ,$this->generateFilters());

        foreach($this->getFilters() as $filter => $value)
        {
            if(! is_array($value) AND ($value != 'false' AND $value != '')) {
                $this->resolveFilter($filter)->filter($builder, $value);
            }
            elseif(is_array($value) AND (! array_key_exists('min' , $value) OR ! array_key_exists('max' , $value))) {
                $value = $this->change($value);
                if(sizeof($value) > 0)
                    $this->resolveFilter($filter)->filter($builder, $value);
            }
            elseif(is_array($value) AND array_key_exists('min' , $value)) {
                $this->resolveFilter($filter)->filter($builder, $value);
            }
        }
        return $builder;
    }

    protected function getFilters()
    {
        //$this->filters = $this->generateFilters();
        return $this->request->filter;
        return array_filter($this->request->only(array_keys($this->filters)));
    }

    protected function resolveFilter($filter)
    {
        return new $this->filters[$filter];
    }

    protected function change($array)
    {
        $new_array = array();
        for ($i = 0 ; $i < sizeof($array); $i++){
            if(array_key_exists($i,$array) AND $array[$i] != '')
                array_push($new_array , $array[$i]);
        }
        return $new_array;
    }

    protected function generateFilters()
    {
        $filters = Attribute::get()->pluck('name');
        $newFilters = array();
        $i = sizeof($this->filters);
        foreach ($filters as $fil){
            $newFilters[$fil] = ItemsFilter::class;
        }

        return  $newFilters;
    }
}
