<?php


namespace App\Traits;


use App\Libraries\FileManager;
use App\Models\MetaTag;
use Illuminate\Validation\Rule;

/**
 * SEO of a model with its own page (product, category, blog, tag): one row in metatags, edited with
 * panel.part.meta_tags and rendered by App\Libraries\Seo::metaTag. The flag is the page's url.
 */
trait MetaTagTrait
{
    public function metaTag()
    {
        return $this->morphOne(MetaTag::class, 'model');
    }

    /** What {name} stands for in the SEO texts and what a missing flag is made from. */
    public function seoName()
    {
        return $this->getAttribute('name') ?? $this->getAttribute('title');
    }

    /** The typed flag as it is stored: spaces become dashes, empty means "make one from the name". */
    public static function normalizeFlag($flag)
    {
        $flag = trim((string) $flag);
        return $flag === '' ? null : str_replace(' ', '-', $flag);
    }

    /** Validation of the panel's SEO fields; run normalizeFlag on the request first. */
    public static function seoRules($model = null)
    {
        return [
            // two pages of the same kind can't share a url
            'flag' => ['nullable', 'max:255', Rule::unique('metatags', 'flag')->where('model_type', static::class)
                ->ignore(optional(optional($model)->metaTag)->id)],
            'meta_title' => 'nullable|max:191',
            'description' => 'nullable|max:1000',
            'canonical' => 'nullable|url|max:1000',
            'meta_index' => 'nullable|in:0,1',
            'meta_image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    public static function seoMessages()
    {
        return [
            'flag.unique' => 'این پیوند یکتا مال صفحه دیگری از همین نوع است',
            'flag.max' => 'پیوند یکتا خیلی طولانی است',
            'meta_title.max' => 'متا عنوان خیلی طولانی است',
            'description.max' => 'متا توضیح خیلی طولانی است',
            'canonical.url' => 'لینک canonical باید یک آدرس کامل (https://...) باشد',
            'meta_image.mimes' => 'تصویر اشتراک گذاری باید jpg، png یا webp باشد',
            'meta_image.max' => 'حجم تصویر اشتراک گذاری حداکثر ۲ مگابایت است',
        ];
    }

    /** Creates or updates the model's row in metatags from the panel's SEO fields. */
    public function saveMetaTag($request)
    {
        $metaTag = $this->metaTag ?: $this->metaTag()->make();

        $image = $metaTag->image;
        if($request->hasFile('meta_image') || $request->boolean('meta_image_remove')){
            FileManager::removeUpload($image, 'seo');
            $image = null;
        }
        if($request->hasFile('meta_image'))
            $image = FileManager::uploadAs($request->file('meta_image'), 'seo');

        $metaTag->fill([
            'flag' => static::normalizeFlag($request->flag) ?: static::flagFromName($this->seoName(), $metaTag->id),
            'title' => filled($request->meta_title) ? trim($request->meta_title) : null,
            'description' => filled($request->description) ? trim($request->description) : null,
            'canonical' => filled($request->canonical) ? $request->canonical : null,
            // 1 = index, 0 = noindex, empty = index (the default of every model page)
            'no_index' => filled($request->meta_index) ? (int) $request->meta_index : null,
            'image' => $image,
        ])->save();

        $this->setRelation('metaTag', $metaTag);
        return $metaTag;
    }

    /**
     * Flag made from a name: "چراغ جلو 206" → "چراغ-جلو-206".
     * Numbered ("-2", "-3", …) when another page of the same kind already has it.
     */
    public static function flagFromName($name, $ignoreId = null)
    {
        $base = trim(preg_replace(['~[/\\\\?#%&"\'<>]+~u', '~[\s-]+~u'], ['', '-'], (string) $name), '-');
        if($base === '')
            return null;

        $taken = function($flag) use ($ignoreId){
            return MetaTag::where('model_type', static::class)->where('flag', $flag)
                ->when($ignoreId, function($query) use ($ignoreId){
                    $query->where('id', '!=', $ignoreId);
                })->exists();
        };

        $flag = $base;
        for($i = 2; $taken($flag); $i++)
            $flag = $base.'-'.$i;
        return $flag;
    }

    /** Whether search engines may index the page (and it belongs in the sitemap). */
    public function isIndexable()
    {
        return ! ($this->metaTag && $this->metaTag->no_index !== null && (int) $this->metaTag->no_index === 0);
    }
}
