<?php

namespace App\Libraries;

use Carbon\Carbon;
use Spatie\SchemaOrg\ItemAvailability;
use Spatie\SchemaOrg\RefundTypeEnumeration;
use Spatie\SchemaOrg\Schema;

class SchemaGenerator
{
    public static function list($products)
    {
        $schema_list = [];
        $i = 1;
        $products->each(function($product) use (&$i, &$schema_list){
            array_push($schema_list, Schema::listItem()->position($i)->name($product->name)->url(\App\Libraries\Helper::link($product))->description($product->detail));
            $i++;
        });

        return Schema::itemList()
            ->itemListElement(json_encode($schema_list, JSON_UNESCAPED_UNICODE))
            ->toScript();
    }


    public static function organization()
    {
        return Schema::organization()
            ->name(config('setting.brand.name'))
            ->logo(asset('js/images/logo-headlight.png'))
            ->url(url('/'))
            ->toScript();
    }

    public static function product($product, $brand, $originals, $rates)
    {
        return Schema::product()
            ->name($product->name)
            ->image(\App\Libraries\Helper::image(@$originals[0]->url))
            ->description(Helper::getParagraph($product))
            ->brand(
                Schema::brand()->name($brand)
            )
            ->offers(
                Schema::offer()
                    ->url(Helper::link($product))
                    ->price((is_numeric($product->getPrice()[1]) ? $product->getPrice()[1] : 0))
                    ->priceCurrency('TOM')
                    ->priceValidUntil(Carbon::now()->format('Y-m-d'))
                    ->availability([ItemAvailability::InStock])
                    ->hasMerchantReturnPolicy(
                        Schema::merchantReturnPolicy()
                              ->merchantReturnDays(2)
                              ->refundType([RefundTypeEnumeration::FullRefund])
                              ->inStoreReturnsOffered(true)
                    )
            )
            ->aggregateRating(
                Schema::aggregateRating()
                    ->ratingValue($rates['sum'] > 0 ? $rates['sum'] : 1)
                    ->reviewCount($rates['count'] > 0 ? $rates['count'] : 1)
                    ->bestRating(5)
                    ->worstRating(0)
            )
//            ->review(
//                Schema::review()
//                    ->reviewRating(Schema::rating()->ratingValue($rates['sum'])->bestRating(5)->worstRating(1))
//                    ->author(Schema::person()->name(sizeof($product->active_comments) >0 ? optional($product->active_comments)[0]->name : ''))
//            )
            ->toScript();
    }


    public static function blog($blog): string
    {
        return Schema::blogPosting()
            ->mainEntityOfPage(
                Schema::webPage()->setProperty('@id', Helper::link($blog))
            )
            ->headline($blog->title)
            ->author(
                Schema::person()->name('مدیر سایت')
            )
            ->datePublished(Carbon::createFromDate($blog->publication_at)->format('Y-m-d'))
            ->dateModified($blog->updated_at->format('Y-m-d'))
            ->toScript();
    }



    public static function breadCrumb($item)
    {
        $breadCrumb = Helper::breadcrumb($item);

        $breadData = [];
        $i = 1;
        foreach ($breadCrumb as $crumb){
            array_push($breadData,
                Schema::ListItem()
                ->position($i)
                ->name($crumb['title'])
                      ->item(
                    Schema::Thing()->setProperty('@id', $crumb['link'])
                ),
            );

            $i++;
        }

        return Schema::BreadcrumbList()->itemListElement($breadData)->toScript();
    }
}
