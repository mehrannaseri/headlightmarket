<?php

namespace App\Providers;

use App\Http\Middleware\RedirectMiddleware;
use App\ThirdParty\Sms\MeliPayamak;
use App\ThirdParty\Sms\SmsSender;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{

    public $singletons = [

        // Services
        SmsSender::class => MeliPayamak::class
    ];

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        if($this->app->environment() !== 'local') {
            $this->app->bind('path.public', function() {
                return realpath(base_path('../'));
            });
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Vehicle finder and the hero's car-model count: active brands (with active models) and the categories marked "in_finder"
        // that have products (an empty one would only lead to an empty list).
        \Illuminate\Support\Facades\View::composer(['part.home.finder', 'part.home.hero', 'part.home.brands'], function ($view) {
            $request = request();
            if (!$request->attributes->has('vehicle_finder')) {
                $brands = \App\Models\CarBrand::active()
                    ->with(['models' => function ($query) { $query->where('status', 1); }])->get()
                    ->filter(function ($brand) { return $brand->models->isNotEmpty(); })->values();
                $request->attributes->set('vehicle_finder', [
                    'finderBrands' => $brands,
                    'finderCategories' => \App\Models\Category::with('metaTag')->hasProducts()->where('in_finder', 1)->orderBy('coding')->get(),
                    'finderPopular' => $brands->flatMap(function ($brand) { return $brand->models->where('is_popular', 1); })->values(),
                ]);
            }
            $view->with($request->attributes->get('vehicle_finder'));
        });

        \Illuminate\Support\Facades\View::composer('panel.part.pending-buyer-comments', function ($view) {
            $admin = auth('admin')->user();
            $canSee = $admin && (int) $admin->full_access !== 3;
            $count = 0;
            if ($canSee) {
                $request = request();
                if (!$request->attributes->has('panel_pending_buyer_comment_count')) {
                    $request->attributes->set('panel_pending_buyer_comment_count',
                        \App\Models\BuyerComment::where('status', 2)->count());
                }
                $count = $request->attributes->get('panel_pending_buyer_comment_count');
            }
            $view->with('canSeeBuyerCommentReminders', $canSee)->with('pendingBuyerCommentCount', $count);
        });

        \Illuminate\Support\Facades\View::composer('panel.part.pending-orders', function ($view) {
            $admin = auth('admin')->user();
            $counts = [];
            if ($admin && $admin->hasFullAccess() && $admin->full_access !== 3) {
                $request = request();
                if (!$request->attributes->has('panel_follow_up_order_counts')) {
                    $statuses = array_map(function ($status) { return $status->value; }, \App\Enums\OrderStatus::followUpStatuses());
                    $request->attributes->set('panel_follow_up_order_counts',
                        \Illuminate\Support\Facades\DB::table('orders')->whereIn('status', $statuses)
                            ->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status')->all());
                }
                $counts = $request->attributes->get('panel_follow_up_order_counts');
            }
            $view->with('canSeeOrderReminders', $admin && $admin->hasFullAccess() && $admin->full_access !== 3)
                ->with('followUpOrderCounts', $counts)
                ->with('pendingOrderCount', $counts[\App\Enums\OrderStatus::PENDING->value] ?? 0);
        });

        date_default_timezone_set('Asia/Tehran');
        Schema::defaultStringLength(191);

        if($this->app->environment('production')) {
            URL::forceScheme('https');
            $this->app['request']->server->set('HTTPS','on');
        }
    }
}
