<?php

namespace App\Libraries;

use App\Models\Contact;
use App\Models\Product;
use App\Models\Social;
use Carbon\Carbon;

/**
 * schema.org structured data (JSON-LD) of the storefront pages. Prices are stored and shown in
 * tomans; schema.org wants an ISO 4217 currency, so they go out in rials (IRR).
 */
class SchemaGenerator
{
    const LOGO = 'js/images/logo-headlight.png';
    const IMAGE = 'js/images/og-headlight.jpg';

    /** The products of a listing page, in the order shown. */
    public static function list($products)
    {
        $position = method_exists($products, 'firstItem') ? (int) $products->firstItem() : 1;
        $items = [];
        foreach($products as $product){
            $url = Helper::link($product);
            if(! $url)
                continue;
            $items[] = ['@type' => 'ListItem', 'position' => $position++, 'url' => $url, 'name' => $product->name];
        }
        if(! $items)
            return '';

        return self::script(['@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => $items]);
    }

    /** The store itself: a local auto parts shop when its address is set in the panel, else the organization. */
    public static function organization()
    {
        $contact = Contact::current();
        $phone = Contact::shippingSender()['phone'];
        $data = [
            '@context' => 'https://schema.org',
            '@type' => optional($contact)->address ? 'AutoPartsStore' : 'Organization',
            '@id' => url('/').'#store',
            'name' => config('setting.brand.name'),
            'alternateName' => config('setting.brand.name_en'),
            'url' => url('/'),
            'logo' => asset(self::LOGO),
            'image' => asset(self::IMAGE),
        ];
        if(optional($contact)->address)
            $data['address'] = [
                '@type' => 'PostalAddress',
                'streetAddress' => $contact->address,
                'addressLocality' => 'سنندج',
                'addressRegion' => 'کردستان',
                'addressCountry' => 'IR',
            ];
        if($phone)
            $data['telephone'] = $phone;
        if(optional($contact)->email)
            $data['email'] = $contact->email;
        $profiles = Social::pluck('link')->filter(function($link){ return preg_match('~^https?://~i', (string) $link); })->values()->all();
        if($profiles)
            $data['sameAs'] = $profiles;

        return self::script($data);
    }

    /** The site and its search box. */
    public static function website()
    {
        return self::script([
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => url('/').'#website',
            'name' => config('setting.brand.name'),
            'url' => url('/'),
            'inLanguage' => 'fa-IR',
            'publisher' => ['@id' => url('/').'#store'],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('search').'?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ]);
    }

    /** A product with what can actually be bought: price, stock and real customer ratings only. */
    public static function product($product, $brand, $originals, $rates)
    {
        $url = Helper::link($product);
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            '@id' => $url.'#product',
            'name' => $product->name,
            'url' => $url,
            'description' => Helper::getParagraph($product),
        ];
        $images = collect($originals)->filter(function($file){ return $file && $file->url; })
            ->map(function($file){ return Helper::image($file->url); })->unique()->values()->all();
        if($images)
            $data['image'] = $images;
        if(filled($product->model))
            $data['sku'] = (string) $product->model;
        if(filled($brand))
            $data['brand'] = ['@type' => 'Brand', 'name' => $brand];
        if($offers = self::offers($product, $url))
            $data['offers'] = $offers;
        // never invent a rating: only what customers gave
        if(($rates['count'] ?? 0) > 0)
            $data['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => round((float) $rates['sum'], 1),
                'ratingCount' => (int) $rates['count'],
                'bestRating' => 5,
                'worstRating' => 1,
            ];

        return self::script($data);
    }

    /** One offer, or the price range of the combinations of a variable product; none without a price. */
    private static function offers(Product $product, $url)
    {
        if($product->isVariable()){
            $prices = $product->variants->map(function($variant) use ($product){ return $product->getVariantPrice($variant)[1]; });
            $inStock = $product->variants->sum('quantity') > 0;
        }
        else{
            $prices = collect([$product->getPrice()[1]]);
            $inStock = $product->quantity > 0;
        }
        $prices = $prices->filter(function($price){ return is_numeric($price) && $price > 0; })
            ->map(function($toman){ return (int) round($toman * 10); });
        if($prices->isEmpty())
            return null;

        $offer = [
            'priceCurrency' => 'IRR',
            'availability' => $inStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'itemCondition' => 'https://schema.org/NewCondition',
            'url' => $url,
            'seller' => ['@id' => url('/').'#store'],
            'hasMerchantReturnPolicy' => [
                '@type' => 'MerchantReturnPolicy',
                'applicableCountry' => 'IR',
                'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
                'merchantReturnDays' => 2,
                'refundType' => 'https://schema.org/FullRefund',
                'inStoreReturnsOffered' => true,
            ],
        ];
        // a running discount sets how long the price holds
        if($product->discount && $product->discount->expire_at)
            $offer['priceValidUntil'] = Carbon::parse($product->discount->expire_at)->format('Y-m-d');

        if($prices->min() === $prices->max())
            return ['@type' => 'Offer', 'price' => $prices->min()] + $offer;
        return ['@type' => 'AggregateOffer', 'lowPrice' => $prices->min(), 'highPrice' => $prices->max(), 'offerCount' => $prices->count()] + $offer;
    }

    public static function blog($blog): string
    {
        $url = Helper::link($blog);
        $published = Carbon::parse($blog->publication_at ?: $blog->created_at);
        $plain = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $blog->detail)));
        $store = ['@type' => 'Organization', '@id' => url('/').'#store', 'name' => config('setting.brand.name'), 'url' => url('/'),
            'logo' => ['@type' => 'ImageObject', 'url' => asset(self::LOGO)]];

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
            'headline' => mb_substr($blog->title, 0, 110),
            'url' => $url,
            'image' => [optional($blog->file)->url ? Helper::image($blog->file->url) : asset(self::IMAGE)],
            'datePublished' => $published->toIso8601String(),
            'dateModified' => Carbon::parse($blog->updated_at ?: $published)->toIso8601String(),
            'author' => $store,
            'publisher' => $store,
            'inLanguage' => 'fa-IR',
        ];
        if($plain !== '')
            $data['description'] = mb_substr($plain, 0, 300);

        return self::script($data);
    }

    /** The questions shown on the page (Helper::ShowFaq): [['question' => ..., 'answer' => ...], ...]. */
    public static function faq($faqs)
    {
        $questions = collect($faqs)->filter(function($faq){ return filled($faq['question'] ?? null) && filled($faq['answer'] ?? null); })
            ->map(function($faq){
                return ['@type' => 'Question', 'name' => strip_tags($faq['question']),
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']]];
            })->values()->all();
        if(! $questions)
            return '';

        return self::script(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $questions]);
    }

    public static function breadCrumb($item)
    {
        $items = [];
        $position = 1;
        foreach(Helper::breadcrumb($item) as $crumb)
            $items[] = ['@type' => 'ListItem', 'position' => $position++, 'name' => $crumb['title'], 'item' => $crumb['link']];

        return self::script(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items]);
    }

    /** JSON-LD tag; "<" is escaped so text from the panel can't close the script. */
    private static function script(array $data)
    {
        return '<script type="application/ld+json">'
            .json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG)
            .'</script>';
    }
}
