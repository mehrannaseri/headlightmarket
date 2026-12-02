<?php

namespace App\Traits;

use App\Models\HomeSectionContent;

trait SectionContentTrait
{
    public function section_contents()
    {
        return $this->morphMany(HomeSectionContent::class, 'content');
    }
}
