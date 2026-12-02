<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PersianNumberMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        //٠۹۳٧۳٦٣۶٥۷٩
        $persinaDigits1 = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $persinaDigits2 = array_reverse(['٩', '٨', '٧', '٦', '٥', '٤', '٣', '٢', '١', '٠']);
        $allPersianDigits = array_merge($persinaDigits1, $persinaDigits2);
        $replaces = [...range(0, 9), ...range(0, 9)];
        $mobile = str_replace($allPersianDigits, $replaces , $request->mobile);
        $request->merge([
            'mobile' => $mobile
        ]);

        return $next($request);
    }
}
