<?php


namespace App\Traits;


use App\Models\MetaTag;
use Illuminate\Support\Facades\Redis;

trait MetaTagTrait
{
    public function metaTag()
    {
        return $this->morphOne(MetaTag::class, 'model');
    }

    public function editMetaTag($request)
    {

        $this->metaTag()->update([
            'flag' => $request->flag != '' ? str_replace(' ', '-', $request->flag) : NULL,
            'title' => filled($request->meta_title) ? $request->meta_title : null,
            'description' => filled($request->description) ? $request->description : null,
            'canonical' => filled($request->canonical) ? $request->canonical : null,
            'no_index' => $request->has('index') ? $request->index : NULL,
        ]);

        cache()->forget(get_class($this).'_'.$this->id.'_meta_cached');
    }

    public function addMetaTag($request)
    {
        $this->metaTag()->create([
            'flag' => $request->flag != '' ? str_replace(' ', '-', $request->flag) : NULL,
            'title' => $request->meta_title,
            'description' => $request->description,
            'canonical' => $request->canonical,
            'no_index' => $request->has('index') ? $request->index : NULL,
        ]);


    }
}
