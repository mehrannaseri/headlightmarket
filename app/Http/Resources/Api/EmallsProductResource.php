<?php

namespace App\Http\Resources\Api;

use App\Libraries\Helper;
use Illuminate\Http\Resources\Json\JsonResource;

class EmallsProductResource extends JsonResource
{
    public function toArray($request)
    {
        [$price, $offer, $discount] = $this->resource->getPrice();

        // first (main) image
        $image = null;
        if ($this->file && $this->file->data) {
            $image = Helper::image($this->file->data->url);
        }
        if (!$image && $this->files->first() && $this->files->first()->data) {
            $image = Helper::image($this->files->first()->data->url);
        }

        $categoryName = $this->categories->isNotEmpty()
            ? $this->categories->first()->name
            : null;

        // color: look for a "رنگ"/"color" attribute value
        $specifics = $this->specifics ?? [];
        $color = null;
        foreach ($specifics as $name => $value) {
            $normalized = mb_strtolower(trim((string) $name));
            if ($normalized === 'رنگ' || $normalized === 'color' || str_contains($normalized, 'رنگ')) {
                $color = (string) $value;
                break;
            }
        }

        $currentPrice = (int) ($discount > 0 ? $offer : $price);

        return [
            'title'        => $this->name,
            'id'           => (string) $this->id,
            'price'        => $currentPrice,
            'old_price'    => $discount > 0 ? (int) $price : null,
            'category'     => $categoryName,
            'image'        => $image,
            'color'        => $color ?: null,
            'guarantee'    => '5 روز ضمانت سلامت و اصالت کالا',
            'is_available' => $this->quantity > 0 && (bool) $this->status,
            'url'          => Helper::link($this->resource),
        ];
    }
}