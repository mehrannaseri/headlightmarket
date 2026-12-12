{{-- Look of the boxed panel forms (category, blog, tag): box titles, the SEO box and the save bar --}}
@once
<style>
    .panel-form .box-header .box-title { font-size: 15px; font-weight: 600; }
    .panel-form .box-header .box-title i { margin-left: 6px; color: #3c8dbc; }
    /* SEO sits apart from the content: tinted, framed, with its own header */
    .seo-box.box { border: 1px solid #cfe0ee; border-top: 3px solid #00a7d0; background: #f4f8fb; box-shadow: none; }
    .seo-box > .box-header { background: #e9f2f9; border-bottom-color: #cfe0ee; }
    .seo-box > .box-header .box-title i { color: #00a7d0; }
    .seo-box > .box-header small { display: block; margin-top: 4px; color: #6b7a88; font-size: 12px; }
    .seo-box .form-control { background: #fff; }
    .panel-form__actions { position: sticky; bottom: 0; z-index: 5; display: flex; gap: 10px; align-items: center; padding: 12px 15px; border-top: 1px solid #e3e6ea; background: #fff; }
</style>
@endonce
