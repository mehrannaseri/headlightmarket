<?php

namespace App\Models;

use App\Traits\CommentTrait;
use App\Traits\FaqTrait;
use App\Traits\MetaTagTrait;
use App\Traits\SectionContentTrait;
use App\Traits\TagTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Blog extends Model
{
    use TagTrait, FaqTrait;
    use MetaTagTrait;
    use CommentTrait;
    use SectionContentTrait;
    use SoftDeletes;
    protected $guarded = [];

    public function file()
    {
        return $this->belongsTo(File::class, 'image');
    }

    public function writer()
    {
        return $this->belongsTo(Admin::class, 'writer_id');
    }

    public static function add($request)
    {
        return self::create([
            'view' => 0,
            'writer_id' => Auth::id(),
            'title' => $request->title,
            'image' => $request->images,
            'summary' => $request->summary,
            'detail' => $request->detail
        ]);
    }

    public function edit($request)
    {
        return $this->update([
            'title' => $request->title,
            'image' => $request->images,
            'summary' => $request->summary,
            'detail' => $request->detail
        ]);
    }

    public static function getList()
    {
        return self::with('active_comments', 'file', 'metaTag', 'faq_schema')
            ->where('publication_at', '<=', \Morilog\Jalali\Jalalian::now()->format('Y-m-d  H:i:s'))
            ->orWhere('publication_at', NULL)->orderByDesc('publication_at');
    }
}
