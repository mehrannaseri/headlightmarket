<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeSectionContent extends Model
{
//    use HasFactory;

    protected $guarded = ['id'];

    public function content()
    {
        return $this->morphTo()->orderBy('id', 'desc');
    }


    public function section()
    {
        return $this->belongsTo(HomeSection::class);
    }
}
