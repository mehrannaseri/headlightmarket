<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeSection extends Model
{

    protected $guarded  = ['id'];

    public const POSITIONS = [1,2,3,4,5,6];

    public function contents()
    {
        return $this->hasMany(HomeSectionContent::class)->orderByDesc('content_id');
    }
}
