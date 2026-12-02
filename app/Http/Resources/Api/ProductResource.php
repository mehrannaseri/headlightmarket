<?php

namespace App\Http\Resources\Api;

use App\Libraries\Helper;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request)
    {
        [$price, $offer, $discount] = $this->resource->getPrice();

        $imageLinks = [];
        if ($this->file && $this->file->data) {
            $imageLinks[] = Helper::image($this->file->data->url);
        }
        foreach ($this->files as $file) {
            if ($file->data) {
                $url = Helper::image($file->data->url);
                if (!in_array($url, $imageLinks)) {
                    $imageLinks[] = $url;
                }
            }
        }

        $categoryName = $this->categories->isNotEmpty()
            ? $this->categories->first()->name
            : null;

        $specifics = $this->specifics ?? [];

        return [
            'page_unique'      => (string) $this->id,
            'page_url'         => Helper::link($this->resource),
            'product_group_id' => null,
            'title'            => $this->name,
            'subtitle'         => $this->model,
            'current_price'    => (int) ($discount > 0 ? $offer : $price),
            'old_price'        => $discount > 0 ? (int) $price : null,
            'availability'     => $this->quantity > 0 && (bool) $this->status,
            'category_name'    => $categoryName,
            'image_links'      => $imageLinks,
            'short_desc'       => $this->detail ? mb_substr(strip_tags($this->detail), 0, 500) : null,
            'spec'             => empty($specifics) ? (object) [] : $specifics,
            'guarantee'        => '5 روز ضمانت سلامت و اصالت کالا',
            'date_added'       => $this->created_at->setTimezone('Asia/Tehran')->toIso8601String(),
            'date_updated'     => $this->updated_at->setTimezone('Asia/Tehran')->toIso8601String(),
        ];
    }
}
