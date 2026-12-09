<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Persian messages for the validator. app.locale and app.fallback_locale are
    | both "fa", so without this file the panel showed raw keys such as
    | "validation.required".
    |
    */

    'accepted' => ':attribute باید پذیرفته شود.',
    'accepted_if' => 'وقتی :other برابر :value است، :attribute باید پذیرفته شود.',
    'active_url' => ':attribute یک آدرس معتبر نیست.',
    'after' => ':attribute باید تاریخی بعد از :date باشد.',
    'after_or_equal' => ':attribute باید تاریخی بعد از :date یا برابر آن باشد.',
    'alpha' => ':attribute فقط می تواند حروف داشته باشد.',
    'alpha_dash' => ':attribute فقط می تواند حروف، عدد، خط تیره و زیرخط داشته باشد.',
    'alpha_num' => ':attribute فقط می تواند حروف و عدد داشته باشد.',
    'array' => ':attribute باید یک لیست باشد.',
    'before' => ':attribute باید تاریخی قبل از :date باشد.',
    'before_or_equal' => ':attribute باید تاریخی قبل از :date یا برابر آن باشد.',
    'between' => [
        'numeric' => ':attribute باید بین :min و :max باشد.',
        'file' => 'حجم :attribute باید بین :min و :max کیلوبایت باشد.',
        'string' => ':attribute باید بین :min و :max کاراکتر باشد.',
        'array' => ':attribute باید بین :min و :max مورد داشته باشد.',
    ],
    'boolean' => ':attribute باید درست یا نادرست باشد.',
    'confirmed' => 'تکرار :attribute مطابقت ندارد.',
    'current_password' => 'رمز عبور اشتباه است.',
    'date' => ':attribute یک تاریخ معتبر نیست.',
    'date_equals' => ':attribute باید برابر تاریخ :date باشد.',
    'date_format' => ':attribute با قالب :format مطابقت ندارد.',
    'declined' => ':attribute باید رد شود.',
    'declined_if' => 'وقتی :other برابر :value است، :attribute باید رد شود.',
    'different' => ':attribute و :other باید متفاوت باشند.',
    'digits' => ':attribute باید :digits رقم باشد.',
    'digits_between' => ':attribute باید بین :min و :max رقم باشد.',
    'dimensions' => 'ابعاد تصویر :attribute معتبر نیست.',
    'distinct' => ':attribute مقدار تکراری دارد.',
    'email' => ':attribute باید یک ایمیل معتبر باشد.',
    'ends_with' => ':attribute باید با یکی از این ها تمام شود: :values.',
    'enum' => ':attribute انتخاب شده معتبر نیست.',
    'exists' => ':attribute انتخاب شده معتبر نیست.',
    'file' => ':attribute باید یک فایل باشد.',
    'filled' => ':attribute نباید خالی باشد.',
    'gt' => [
        'numeric' => ':attribute باید بزرگتر از :value باشد.',
        'file' => 'حجم :attribute باید بیشتر از :value کیلوبایت باشد.',
        'string' => ':attribute باید بیشتر از :value کاراکتر باشد.',
        'array' => ':attribute باید بیشتر از :value مورد داشته باشد.',
    ],
    'gte' => [
        'numeric' => ':attribute باید بزرگتر یا مساوی :value باشد.',
        'file' => 'حجم :attribute باید حداقل :value کیلوبایت باشد.',
        'string' => ':attribute باید حداقل :value کاراکتر باشد.',
        'array' => ':attribute باید حداقل :value مورد داشته باشد.',
    ],
    'image' => ':attribute باید تصویر باشد.',
    'in' => ':attribute انتخاب شده معتبر نیست.',
    'in_array' => ':attribute در :other وجود ندارد.',
    'integer' => ':attribute باید عدد صحیح باشد.',
    'ip' => ':attribute باید یک آدرس IP معتبر باشد.',
    'ipv4' => ':attribute باید یک آدرس IPv4 معتبر باشد.',
    'ipv6' => ':attribute باید یک آدرس IPv6 معتبر باشد.',
    'json' => ':attribute باید یک JSON معتبر باشد.',
    'lt' => [
        'numeric' => ':attribute باید کمتر از :value باشد.',
        'file' => 'حجم :attribute باید کمتر از :value کیلوبایت باشد.',
        'string' => ':attribute باید کمتر از :value کاراکتر باشد.',
        'array' => ':attribute باید کمتر از :value مورد داشته باشد.',
    ],
    'lte' => [
        'numeric' => ':attribute باید کمتر یا مساوی :value باشد.',
        'file' => 'حجم :attribute نباید بیشتر از :value کیلوبایت باشد.',
        'string' => ':attribute نباید بیشتر از :value کاراکتر باشد.',
        'array' => ':attribute نباید بیشتر از :value مورد داشته باشد.',
    ],
    'mac_address' => ':attribute باید یک آدرس MAC معتبر باشد.',
    'max' => [
        'numeric' => ':attribute نباید بزرگتر از :max باشد.',
        'file' => 'حجم :attribute نباید بیشتر از :max کیلوبایت باشد.',
        'string' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
        'array' => ':attribute نباید بیشتر از :max مورد داشته باشد.',
    ],
    'mimes' => ':attribute باید فایلی از این نوع ها باشد: :values.',
    'mimetypes' => ':attribute باید فایلی از این نوع ها باشد: :values.',
    'min' => [
        'numeric' => ':attribute باید حداقل :min باشد.',
        'file' => 'حجم :attribute باید حداقل :min کیلوبایت باشد.',
        'string' => ':attribute باید حداقل :min کاراکتر باشد.',
        'array' => ':attribute باید حداقل :min مورد داشته باشد.',
    ],
    'multiple_of' => ':attribute باید مضربی از :value باشد.',
    'not_in' => ':attribute انتخاب شده معتبر نیست.',
    'not_regex' => 'قالب :attribute معتبر نیست.',
    'numeric' => ':attribute باید عدد باشد.',
    'password' => 'رمز عبور اشتباه است.',
    'present' => ':attribute باید ارسال شود.',
    'prohibited' => ':attribute مجاز نیست.',
    'prohibited_if' => 'وقتی :other برابر :value است، :attribute مجاز نیست.',
    'prohibited_unless' => ':attribute فقط وقتی مجاز است که :other یکی از :values باشد.',
    'prohibits' => ':attribute اجازه حضور :other را نمی دهد.',
    'regex' => 'قالب :attribute معتبر نیست.',
    'required' => ':attribute الزامی است.',
    'required_if' => 'وقتی :other برابر :value است، :attribute الزامی است.',
    'required_unless' => ':attribute الزامی است مگر :other یکی از :values باشد.',
    'required_with' => 'وقتی :values وارد شده، :attribute الزامی است.',
    'required_with_all' => 'وقتی :values وارد شده اند، :attribute الزامی است.',
    'required_without' => 'وقتی :values وارد نشده، :attribute الزامی است.',
    'required_without_all' => 'وقتی هیچ کدام از :values وارد نشده، :attribute الزامی است.',
    'same' => ':attribute و :other باید یکسان باشند.',
    'size' => [
        'numeric' => ':attribute باید :size باشد.',
        'file' => 'حجم :attribute باید :size کیلوبایت باشد.',
        'string' => ':attribute باید :size کاراکتر باشد.',
        'array' => ':attribute باید :size مورد داشته باشد.',
    ],
    'starts_with' => ':attribute باید با یکی از این ها شروع شود: :values.',
    'string' => ':attribute باید متن باشد.',
    'timezone' => ':attribute باید یک منطقه زمانی معتبر باشد.',
    'unique' => ':attribute قبلا ثبت شده است.',
    'uploaded' => 'بارگذاری :attribute انجام نشد.',
    'url' => 'قالب :attribute معتبر نیست.',
    'uuid' => ':attribute باید یک UUID معتبر باشد.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    */

    'custom' => [],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | Field names used across the panel and the store. A form can still pass
    | its own names to the validator.
    |
    */

    'attributes' => [
        'title' => 'عنوان',
        'name' => 'نام',
        'family' => 'نام خانوادگی',
        'mobile' => 'شماره موبایل',
        'phone' => 'تلفن',
        'email' => 'ایمیل',
        'password' => 'رمز عبور',
        'password_confirmation' => 'تکرار رمز عبور',
        'code' => 'کد',
        'address' => 'آدرس',
        'city' => 'شهر',
        'province' => 'استان',
        'postal_code' => 'کد پستی',
        'description' => 'توضیحات',
        'text' => 'متن',
        'body' => 'متن',
        'comment' => 'دیدگاه',
        'message' => 'پیام',
        'category' => 'دسته بندی',
        'categories' => 'دسته بندی',
        'product' => 'محصول',
        'price' => 'قیمت',
        'discount' => 'تخفیف',
        'expire_at' => 'تاریخ پایان',
        'quantity' => 'موجودی',
        'image' => 'تصویر',
        'images' => 'تصاویر',
        'file' => 'فایل',
        'files' => 'فایل ها',
        'link' => 'لینک',
        'url' => 'آدرس',
        'slug' => 'آدرس',
        'flag' => 'آدرس صفحه',
        'meta_title' => 'عنوان سئو',
        'meta_description' => 'توضیحات سئو',
        'tag' => 'برچسب',
        'tags' => 'برچسب ها',
        'question' => 'سوال',
        'question.*' => 'سوال',
        'answer' => 'پاسخ',
        'answer.*' => 'پاسخ',
        'tag.*' => 'برچسب',
        'category.*' => 'دسته بندی',
        'value' => 'مقدار',
        'key' => 'کلید',
        'warranty' => 'گارانتی',
        'status' => 'وضعیت',
        'position' => 'ترتیب',
        'brand' => 'برند',
        'model' => 'مدل',
    ],

];
