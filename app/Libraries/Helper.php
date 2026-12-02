<?php


namespace App\Libraries;


use App\Models\Blog;
use App\Models\Category;
use App\Models\Contact;
use App\Models\MetaTag;
use App\Models\Product;
use App\Models\Social;
use App\Models\Support;
use App\Models\Tag;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class Helper
{
    public static function sellingPrice($price)
    {
        if (!is_numeric($price) || $price <= 0) return $price;
        $ratio = config('setting.product_settlement_ratio', 0.824);
        if (!is_numeric($ratio) || !is_finite((float)$ratio) || $ratio <= 0 || $ratio > 1) {
            throw new \RuntimeException('ضریب محاسبه قیمت محصول معتبر نیست.');
        }
        $shipping = max(0, (int)config('setting.shipping_cost', 200000));
        return (int)ceil(((int)$price + $shipping) / (float)$ratio) - $shipping;
    }

    public static function sellingPrices($price, $offer): array
    {
        $price = self::sellingPrice($price);
        $offer = self::sellingPrice($offer);
        $discount = is_numeric($price) && is_numeric($offer) ? max(0, $price - $offer) : 0;
        return [$price, $offer, $discount];
    }

    public static function link($model, $is_blog = 0)
    {
        $meta_tags = optional($model)->metaTag;
        if(! $meta_tags)
            return null;
        $flag = null;
        if($meta_tags){
            $flag = $meta_tags->flag;
        }
        if($model instanceof Category){
            if($flag == null)
                $flag = str_replace(' ', '-', $model->title);
            $url = 'products/'.$flag;
        }
        elseif($model instanceof Blog){
            if($flag == null)
                $flag = str_replace(' ', '-', $model->title);
            $url = 'blog/'.$flag;
        }
        elseif($model instanceof Product){
            if($flag == null)
                 $flag = str_replace(' ', '-', $model->name);
            $url = 'product/'.$flag;
        }
        elseif($model instanceof Tag){
            if($flag == null)
                $flag = str_replace(' ', '-', $model->title);
            $url = 'tag/'.$flag;
            if($is_blog === 1)
                $url = 'blog/tag/'.$flag;
        }

        return URL::asset($url);
    }
    public static function morphLink($model)
    {
        if($model){
            $model = $model->model_type::find($model->model_id);

            return self::link($model);
        }
        return '#';

    }

    public static function getPrice($product)
    {
        if($product->quantity == 0){
            return '<span class="price">-</span>';
        }
        list($price, $offer, $discount) = $product->getPrice();
        $result = '<span class="price">
                        <b class="">';
        if($price && $discount <= 0){
            if($price AND $price !== NULL)
                $result .= number_format($price).' تومان</b>';
            else
                $result .= @$price->detail.'</b>';
        }
        if(! $price){
            $result .= 'تماس بگیرید</b>';
        }

        if($discount > 0){
            $result .= '<span class="offered"> '.number_format($price).' تومان</span>
                    </span><span class="price"> '.number_format($offer).' تومان</span>
                    </span>';
        }



        return $result.'</span>';
    }

    public static function image($url, $width = 0, $height = 0)
    {
        if($width == 0 AND $height == 0){
            return asset('img/'.$url);
//            return Storage::disk('s3')->url('img/'.$url);
        }
        else{
            return asset('img/resize/'.$width.'-'.$height.'/'.$url);
//              return Storage::disk('s3')->url('img/resize/'.$width.'-'.$height.'/'.$url);
        }

//        return asset(Storage::url($url));
    }

    public static function video($url)
    {

        return asset('video/'.$url);


//        return asset(Storage::url($url));
    }

    public static function contact()
    {
        $contact = unserialize(cache()->get('contact'));
        if(! $contact){
            $contact = Contact::forSite('moboplus');
            cache()->set('contact', serialize($contact));
        }
        $result = cache()->get('result_contact');
        if(! $result or $result == ''){
            if($contact AND $contact->tel != null){
                $result .= '<i class="fas fa-phone-square"></i><span>';
                $tels = json_decode($contact->tel, TRUE);
                $i = 1;
                $result .= $tels[0];
//            foreach ($tels as $tel){
//                $result .= $tel.($i < sizeof($tels) ? ' - ' : '');
//                $i++;
//            }
                $result .= '</span>&nbsp;&nbsp;';
            }
        if($contact AND $contact->address != null)
            $result .= '<li class="adres"><i class="fas fa-map-marker-alt"></i>'.$contact->address.'</li>';
            if($contact AND $contact->email != null)
                $result .='<i class="fas fa-envelope-square"></i><span>
                <a href="mailto:'.$contact->email.'">'.str_replace('@', '[at]', str_replace('.', '[dot]', $contact->email)).'</a>
            </span>';
//        if($contact AND $contact->up_time != null)
//            $result .= '<li class="time">'.$contact->up_time.'</li>';

            cache()->set('result_contact', $result);
        }
        return $result;
    }

    public static function coding($category, $child = null)
    {
        if(! $category){
            $cat = Category::where('parent_id', null)->orderByDesc('id')->first();
            if(! $cat)
                return '10';

            if(! is_null($child) and $cat->id == $child->id){
                return $child->coding;
            }

            return intval(@$cat->coding)+1;
        }
        $last_child = $category->child()->pluck('coding')->max();

        if(! is_null($child)){
            $leftSubCoding = substr($last_child, 0, strlen($category->coding));
            $leftChildSubCoding = substr($child->coding, 0, strlen($category->coding));

            $rightSubCoding = substr($last_child, strlen($category->coding));
            $rightChildSubCoding = substr($child->coding, strlen($child->coding));

            if($leftSubCoding == $leftChildSubCoding and $rightSubCoding > $rightChildSubCoding and $rightChildSubCoding != ''){
                return $child->coding;
            }

            if($leftSubCoding != $leftChildSubCoding){
                if($leftSubCoding == $category->coding){
                    return $last_child + 1;

                }
                else{
                    return $category->coding.'10';
                }


            }
            else{
                return $last_child+1;
            }

        }
        else{
            if(! is_null($last_child)){
                return $last_child+1;
            }
            else
                return $category->coding.'10';
        }
    }

    public static function supporters()
    {
        $supporters = unserialize(cache()->get('fix_supporters'));
        if(!$supporters){
            $support = Support::first();
        }
        else{
            $support = $supporters->first();
        }

        $result = '';
//        if(sizeof($support) > 0){
            $result .= 'واحد فروش : ';
            $i = 0;
            $result .= $support->name.' : <a onclick="eventCollector(`call-btn-up`, '.$support->mobile.')" href="javascript:void(0)">'.$support->mobile.'</a> ';//.($i < sizeof($support) - 1 ? ',' : '');
//        }
        return $result;
    }

    public static function socials()
    {
        $socials = unserialize(cache()->get('socials'));
        if(! $socials){
            $socials = Social::all();
            cache()->set('socials', serialize($socials));
        }
        $result = '';
        foreach($socials as $social){
            $result .= '<li class="margin_left_10"><a href="'.$social->link.'" rel="nofollow external noopener noreferrer" target="_blank"><img alt="شبکه های اجتماعی '.config('setting.brand.name').'" src="'.self::image($social->icon).'"></a></li>';
        }
        return $result;
    }

    public static function priceDetail($product)
    {
        if($product->quantity == 0){
            return '<span class="custom_label">قیمت : </span><span class="price_detail"> -- </span>';
        }
        $result = '';
        list($price, $offer, $discount) = $product->getPrice();

        if($price == 0)
            $price= 'تماس بگیرید';

        if(is_null($product->variable_attribute)){
            $result .= '<span class="custom_label">قیمت : </span><span class="price_detail '.($discount != 0 ? 'offered' : '').'">';
            $result .= is_numeric($price) ? number_format($price).' تومان' : $price;
            $result .= '</span>';
            if($discount > 0){
                $result .= '<span class="off">';
                $result .= number_format($offer). ' تومان';
                $result .= '</span>';
            }
        }
        else{
            $result = '<div class="radio-list">';
            $checked = false;
            foreach($product->variable_prices as $variable){
                list($price, $offer, $discount) = $product->getVariablePrice($variable);
                $available = $variable->quantity > 0;
                // the first variant that is in stock is pre-selected
                $select = ! $checked && $available;
                $checked = $checked || $select;
                $result .= '<label class="radio-product-detail">
                              <input class="radio-input" id="variant-'.$variable->value_id.'" onchange="checkQuantity('.$variable->value_id.','.$variable->quantity.')" value="'.$variable->value_id.'" data-quantity="'.$variable->quantity.'" type="radio" name="prices" '.($select ? 'checked' : '').' '.($available ? '' : 'disabled').'>
                              <span class="radio-checkmark-box">
                                <span class="radio-checkmark"></span>
                              </span>
                              '.e(optional($variable->variable)->value).' : <span class="'.($discount != 0 ? 'offered' : '').'">'.(is_numeric($price) ? number_format($price).' تومان' : e($price)).'</span>
                              ';
                if($discount > 0){
                    $result .= '<span class="off">';
                    $result .= number_format($offer). ' تومان';
                    $result .= '</span>';
                }
                if(! $available){
                    $result .= '<small class="variant-soldout">ناموجود</small>';
                }
                $result .= '</label>';
            }
            $result .= '</div>';
        }

        return $result;

    }

    public static function breadcrumb($item)
    {
        return (new BreadCrumb())->generate($item);
    }

    public static function popup_supporter()
    {
        $supporters = unserialize(cache()->get('fix_supporters'));
        if(! $supporters){
            $supporters = Support::list(5);
            cache()->set('fix_supporters', serialize($supporters));
        }
        $result = '';
        if(sizeof($supporters) > 0){
            $i = 0;
            foreach ($supporters as $support){
                $result .= '<span class="col-xs-12 col-sm-6 col-lg-12 item">'.$support->name.'  <a onclick="eventCollector(`call-btn-down`, '.$support->mobile.')" href="javascript:void(0)" class="pull-left">'.$support->mobile.'</a></span>';
                $i++;
            }
        }
        return $result;
    }

    public static function fix_supporter()
    {
        $supporters = unserialize(cache()->get('fix_supporters'));
        if(!$supporters){
            $supporters = Support::list(5);
            cache()->set('fix_supporters', serialize($supporters));
        }

        $result = '';
        $tel = '';
        if(sizeof($supporters) > 0){
            $i = 0;
            foreach ($supporters as $support){
                $result .= '<span >'.$support->name.' : <a onclick="eventCollector(`call-btn-down`,'.$support->mobile.')" href="javascript:void(0)" >'.$support->mobile.'</a></span>';
                $i++;
            }
            $tel = $supporters[sizeof($supporters)-1]->mobile;
        }
        return array($result, $tel);
    }

    public static function faq($model)
    {
        if($model->faq_schema){
            $result = '<script type="application/ld+json">';
            $result .= $model->faq_schema->data;
            $result .= '</script>';
            return $result;
        }
    }

    public static function ShowFaq($model)
    {
        $faqs = [];
        if($model->faq_schema){
            $schema = json_decode($model->faq_schema, TRUE);
            $schema = json_decode($schema['data'], TRUE);
            $schema = $schema['mainEntity'];
            if($schema){
                foreach($schema as $schem){
                    array_push($faqs, ['question' => $schem['name'], 'answer' => $schem['acceptedAnswer']['text']]);
                }
            }
        }
        return $faqs;
    }



    public static function getParagraph($product)
    {

        if(isset($product->metatag) and ! is_null($product->metatag->description)){
            $description = $product->metatag->description;
        }
        else{

            $description = sprintf(
                "قیمت و خرید %s با ضمانت اصالت کالا و ارسال به سراسر ایران در کمترین زمان در فروشگاه اینترنتی %s؛ مشاهده مشخصات و خودروهای سازگار با %s",
                $product->name, config('setting.brand.name'), $product->name
            );
        }

        return $description;
    }
}
