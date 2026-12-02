<?php

namespace App\Libraries;

class BreadCrumb
{
    private $result = [];
    public function generate($item)
    {
        array_push($this->result, [
            'title' => $item->title ?? $item->name,
            'link' => Helper::link($item)
        ]);


        $this->getItem($item);

        array_push($this->result, [
            'title' => config('setting.brand.name'),
            'link' => url()->asset('/')
        ]);

        return array_reverse($this->result);

    }

    public function getItem($model)
    {
        $parent = null;
        switch((get_class($model))){
            case "App\\Models\\Product":
                $parent = $model->load('categories')->categories->first();
                break;
            case "App\\Models\\Category":
                $parent = $model->load('parent')->parent;
                break;
        }

        if (!is_null($parent)){
            array_push($this->result, [
                'title' => $parent->title,
                'link' => Helper::link($parent)
            ]);
            $this->getItem($parent);

        }
    }
}
