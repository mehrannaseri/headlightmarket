<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventCollector extends Model
{
    use HasFactory;

    protected $table = 'event_collector';

    protected $guarded = ['id'];
}
