<?php
namespace Tests\Feature;

use App\Libraries\Helper;
use App\Models\Product;
use App\Models\Price;
use App\Models\ProductVariant;
use App\Models\Discount;
use Tests\TestCase;

class SellingPriceTest extends TestCase
{
    public function test_formula_is_shared_by_product_and_variant_and_preserves_discounts()
    {
        config(['setting.product_settlement_ratio' => 0.824, 'setting.shipping_cost' => 200000]);
        $this->assertSame(6102185, Helper::sellingPrice(4993000));
        $product = new class extends Product {
            public function load($relations) { return $this; }
        };
        $price = new Price(['value' => 4993000]);
        $product->setRelation('price', $price)->setRelation('discount', null);
        $this->assertSame([6102185, 6102185, 0], $product->getPrice());
        $variant = (new ProductVariant())->setRelation('price', $price);
        $this->assertSame($product->getPrice(), $product->getVariantPrice($variant));
        $product->setRelation('discount', new Discount(['value' => 10]));
        [$regular, $offer, $discount] = $product->getPrice();
        $this->assertSame(Helper::sellingPrice(4493700), $offer);
        $this->assertSame($regular - $offer, $discount);
        $this->assertSame('تماس بگیرید', Helper::sellingPrice('تماس بگیرید'));
        $this->assertSame(0, Helper::sellingPrice(0));
    }
}
