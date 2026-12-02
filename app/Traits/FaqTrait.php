<?php


namespace App\Traits;


use App\Models\Faq;

trait FaqTrait
{
    public function faq_schema()
    {
        return $this->morphOne(Faq::class, 'model');
    }
}
