<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\BuyerCommentController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventCollectorController;
use App\Http\Controllers\panel\AttributeController;
use App\Http\Controllers\panel\FileController;
use App\Http\Controllers\panel\HomeSectionController;
use App\Http\Controllers\panel\NewProductController;
use App\Http\Controllers\panel\SeoController;
use App\Http\Controllers\panel\SupportController;
use App\Http\Controllers\panel\TagController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProvinceController;
use App\Http\Controllers\TrackingOrderController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

//Imgfly::routes();

// built here rather than a static file so the sitemap line carries the site's own address
Route::get('robots.txt', function(){
    $lines = ['User-agent: *'];
    foreach(['/panel', '/cart', '/payment', '/client'] as $path)
        $lines[] = 'Disallow: '.$path;
    $lines[] = '';
    $lines[] = 'Sitemap: '.url('sitemap.xml');
    return response(implode("\n", $lines)."\n", 200)->header('Content-Type', 'text/plain; charset=UTF-8');
});

Route::get('/404', function(){
    return response()->view('errors.404', [], 404);
})->name('404');

Route::get('/s/{slug}', [BuyerCommentController::class, 'index']);
Route::post('/s/{slug}', [BuyerCommentController::class, 'store']);

Route::group(['prefix' => 'tracking'], function(){
    Route::get('/', [TrackingOrderController::class, 'index']);
    Route::post('/', [TrackingOrderController::class, 'show']);
});

Route::post('/statistic/event/collector', [EventCollectorController::class, 'store']);

Route::get('about', 'AboutController@aboutUs');

Route::get('search', 'HomeController@search')->name('search');
Route::get('finder', [\App\Http\Controllers\FinderController::class, 'index'])->name('finder');
Route::get('offers', 'HomeController@offers')->name('offers');
Route::get('shop', [\App\Http\Controllers\ShopController::class, 'index'])->name('shop');

Route::get('/', 'HomeController@index')->name('home');
Route::post('/subscribe', 'HomeController@subscribe');
Route::get('products/{title}', [CategoryController::class, 'index']);
Route::post('products/filter/{id}', [CategoryController::class, 'filter']);
Route::get('product/{id}/torobpay-offer', [ProductController::class, 'torobpayOffer'])->whereNumber('id')->middleware('throttle:60,1')->name('product.torobpay-offer');
Route::get('product/{title}', [ProductController::class, 'index']);
Route::post('product/rate/save', [ProductController::class,'rating']);
Route::get('tag/{title}', 'TagController@products');

Route::get('blog/', 'BlogController@index');
Route::get('blog/{title}', 'BlogController@show');
Route::get('blog/tag/{title}', 'TagController@blogs');

Route::post('comment/', 'CommentController@store');

Route::post('buy/online', 'OrderController@store');

Route::post('buy/online', 'OrderController@store');

Route::get('login', 'AuthController@loginForm')->name('login');
Route::post('login', 'AuthController@login')->middleware('throttle:2,1');
Route::post('validate-otp', 'AuthController@otp');

Route::group(['prefix' => 'client', 'middleware' => 'auth:customer'], function(){
    Route::get('/', 'CustomerController@index');
    Route::get('/orders/{id}', 'CustomerController@show');
    Route::get('/logout', 'AuthController@logout');

    Route::group(['prefix' => 'address'], function(){
        Route::post('add/', 'AddressController@store');
    });

});

Route::group(['prefix' => 'cart'], function(){
    Route::get('/', [CartController::class, 'index']);
    Route::post('/', [CartController::class, 'store']);
    Route::patch('/', [CartController::class, 'update']);
    Route::delete('/{id}', [CartController::class, 'delete']);
});

Route::group(['prefix' => 'payment'/*, 'middleware' => 'auth:customer'*/], function(){
    Route::get('/', [PaymentController::class, 'index']);
    Route::post('/', [PaymentController::class, 'request'])->name('payment');
    Route::get('/success/{id}', [PaymentController::class, 'successPay']);
});

Route::any('payment/callback/{gateway}/{id}', [PaymentController::class, 'verify'])->name('callback');

Route::get('cities/{id}', [ProvinceController::class, 'cities']);


Route::group(['prefix' => 'panel','namespace' => 'panel'], function(){
    Route::get('/', function(){
        return view('panel.login');
    });

    Route::group(['prefix' => 'new-products', 'middleware' =>  'auth:admin'], function(){
        Route::get('/', [NewProductController::class, 'index']);
        Route::post('/', [NewProductController::class, 'store']);
        Route::post('/{id}', [NewProductController::class, 'update']);
    });


    Route::post('/login', 'AuthController@login');
    Route::get('/dashboard', 'AuthController@index')->middleware('auth:admin');
    Route::group(['prefix' => 'files', 'middleware' => 'auth:admin'], function(){
        Route::get('/', [FileController::class, 'index']);
        Route::post('/save', 'FileController@store');
        Route::post('/size', 'FileController@addSize');
        Route::get('/optimize', 'FileController@Optimize');
        Route::get('/library', [FileController::class, 'library']);
        Route::post('/upload', [FileController::class, 'upload']);
        Route::delete('/{id}', [FileController::class, 'delete']);
    });
    Route::group(['prefix' => 'categories', 'middleware' => 'auth:admin'], function(){
        Route::get('/', 'CategoryController@index');
        Route::get('/add', 'CategoryController@create');
        Route::get('/edit/{id}', 'CategoryController@edit');
        Route::get('/remove/{id}', 'CategoryController@destroy');
        Route::get('/active/{id}', 'CategoryController@active');
        Route::post('/save', 'CategoryController@store');
        Route::post('/update/{id}', 'CategoryController@update');
        Route::get('/attribute/{category}', 'CategoryController@attribute');
        Route::post('/attribute', 'CategoryController@addAttribute');
        Route::get('/attribute/remove/{category}/{id}', 'CategoryController@removeAttribute');

        Route::post('/menu', 'CategoryController@AddMenu');
        Route::post('/selected', 'CategoryController@Select');
        Route::post('/finder', 'CategoryController@Finder');
        Route::post('/online-pay', 'CategoryController@OnlinePay');
    });

    Route::group(['prefix' => 'orders', 'middleware' => 'auth:admin'], function(){
        Route::get('/', [\App\Http\Controllers\panel\OrderController::class, 'index']);
        Route::get('/detail/{id}', [\App\Http\Controllers\panel\OrderController::class, 'show']);
        Route::get('/satisfaction/{id}', [\App\Http\Controllers\panel\OrderController::class, 'satisfaction']);
        Route::get('/{id}/{status}', [\App\Http\Controllers\panel\OrderController::class, 'update']);
        Route::get('/print-all', [\App\Http\Controllers\panel\OrderController::class, 'readyForPrint']);
    });


    Route::group(['prefix' => 'products', 'middleware' => 'auth:admin'], function(){
        Route::get('/', 'ProductController@index');
        Route::post('/addImage', 'ProductController@addImage');
        Route::get('/add', 'ProductController@create');
        Route::post('/save', 'ProductController@store');
        Route::get('/attribute/{id}', 'ProductController@addAttribute');
        Route::post('/attribute', 'ProductController@saveAttribute');
        Route::get('/attribute/remove/{product_id}/{id}', 'ProductController@removeAttribute');
        Route::post('/price', 'ProductController@addPrice');
        Route::post('/{id}/offer', 'ProductController@toggleOffer');
        Route::get('/edit/{id}', 'ProductController@edit');
        Route::post('/update/{id}', 'ProductController@update');
        Route::get('/images/{id}', 'ProductController@getImages');
        Route::get('/image/remove/{id}', 'ProductController@removeImages');
        Route::get('/remove/{id}', 'ProductController@destroy');
        Route::get('/active/{id}', 'ProductController@active');
        Route::get('/description/{id}', 'ProductController@description');
        Route::post('/description/{id}', 'ProductController@AddDescription');
        Route::post('/sort', 'ProductController@updateSort');
        Route::get('/warranty/{id}', 'ProductController@getWarranty');
        Route::post('/warranty/{id}', 'ProductController@saveWarranty');
    });
    Route::group(['prefix' => 'title', 'middleware' => 'auth:admin'], function(){
        Route::get('/', 'TitleController@index');
        Route::post('/save', 'TitleController@store');
        Route::post('/update', 'TitleController@update');
    });
    Route::group(['prefix' => 'specification', 'middleware' => 'auth:admin'], function(){
        Route::get('/{id}', 'SpecificationController@index');
        Route::post('/save', 'SpecificationController@store');
        Route::get('/remove/{id}', 'SpecificationController@destroy');
    });
    Route::group(['prefix' => 'attributes', 'middleware' => 'auth:admin'], function(){
        Route::get('/', [AttributeController::class, 'index']);
        Route::post('/add', 'AttributeController@create');
        Route::post('/save', 'AttributeController@store');
        Route::post('/update/{id}', 'AttributeController@update');
        Route::get('/remove/{id}', 'AttributeController@destroy');
    });
    Route::group(['prefix' => 'vehicles', 'middleware' => 'auth:admin'], function(){
        Route::get('/', 'VehicleController@index');
        Route::post('/brands', 'VehicleController@storeBrand');
        Route::post('/brands/{id}', 'VehicleController@updateBrand');
        Route::post('/brands/{id}/remove', 'VehicleController@destroyBrand');
        Route::get('/brands/{id}/models', 'VehicleController@models');
        Route::post('/brands/{id}/models', 'VehicleController@storeModel');
        Route::post('/models/{id}', 'VehicleController@updateModel');
        Route::post('/models/{id}/remove', 'VehicleController@destroyModel');
    });
    Route::group(['prefix' => 'banners', 'middleware' => 'auth:admin'], function(){
        Route::get('/', 'BannerController@index');
        Route::get('/add', 'BannerController@create');
        Route::post('/save', 'BannerController@store');
        Route::post('/visibility/{id}', 'BannerController@updateVisibility');
        Route::get('/remove/{id}', 'BannerController@destroy');
    });

    Route::group(['prefix' => 'tags', 'middleware' => 'auth:admin'], function(){
        Route::post('/save', 'TagController@store');
        Route::get('/{model}/{id}', 'TagController@index');
        Route::post('/add', 'TagController@addTag');
        Route::get('/', 'TagController@list');
        Route::get('/new', 'TagController@Addnew');
        Route::post('/new', 'TagController@saveNew');
        Route::get('/edit/page/{id}', 'TagController@edit');
        Route::post('/update/page/{id}', 'TagController@update');
        Route::get('/remove/page/{id}', 'TagController@remove');
        Route::get('/active/page/{id}', 'TagController@active');
        Route::get('/delete/page/{id}', [TagController::class, 'delete']);
        Route::post('/menu', [TagController::class, 'AddMenu']);
    });

    Route::group(['prefix' => 'values', 'middleware' => 'auth:admin'], function(){
        Route::get('/add/{id}', [AttributeController::class, 'get_value']);
        Route::post('/save/{attribute}', [AttributeController::class, 'add_value']);
        Route::get('/remove/{id}', 'AttributeController@destroyValue');
        Route::post('/update/{id}', [AttributeController::class, 'updateValue']);
    });

    Route::group(['prefix' => 'support', 'middleware' => 'auth:admin'], function(){
        Route::get('/', 'SupportController@index');
        Route::get('/add', 'SupportController@create');
        Route::post('/save', 'SupportController@store');
        Route::get('/edit/{id}', 'SupportController@edit');
        Route::post('/update/{id}', 'SupportController@update');
        Route::get('/inactive/{id}', 'SupportController@inactive');
        Route::get('/active/{id}', 'SupportController@active');

        Route::get('/contact', 'SupportController@contact');
        Route::post('/contact/save', 'SupportController@SaveContact');

        Route::get('/social', 'SupportController@SocialNetworks');
        Route::post('/social/save', [SupportController::class, 'AddSocialNetwork']);
        Route::get('/social/remove/{id}', 'SupportController@RemoveSocialNetwork');

        Route::get('/floating', 'SupportController@floating');
        Route::post('/floating', 'SupportController@storeFloating');
        Route::post('/floating/{id}', 'SupportController@updateFloating');
        Route::post('/floating/{id}/remove', 'SupportController@destroyFloating');
    });

    Route::group(['prefix' => 'trust-badges', 'middleware' => 'auth:admin'], function(){
        Route::get('/', 'TrustBadgeController@index');
        Route::post('/', 'TrustBadgeController@store');
        Route::post('/{id}', 'TrustBadgeController@update');
        Route::post('/{id}/remove', 'TrustBadgeController@destroy');
    });

    Route::group(['prefix' => 'blog', 'middleware' => 'auth:admin'], function(){
        Route::get('/', 'BlogController@index');
        Route::get('/add', 'BlogController@create');
        Route::post('/save', 'BlogController@store');
        Route::get('/edit/{id}', 'BlogController@edit');
        Route::post('/update/{id}', 'BlogController@update');
        Route::get('/remove/{id}', 'BlogController@destroy');
        Route::get('/active/{id}', 'BlogController@active');
        Route::post('/publication', 'BlogController@publication');
    });

    Route::group(['prefix' => 'setting', 'middleware' => 'auth:admin'], function(){
        Route::get('/', 'SeoController@pages');
        Route::get('/page/{key}', 'SeoController@editPage');
        Route::post('/page/{key}', 'SeoController@savePage');
        Route::get('/sitemap', 'SeoController@sitemap');
        Route::post('/sitemap', 'SeoController@addSitemap');
    });

    Route::group(['prefix' => 'seo', 'middleware' => 'auth:admin'], function(){
        Route::get('/{type}/{id}', 'SeoController@text');
        Route::post('/text/{id}', 'SeoController@AddSeoText');
    });

    Route::group(['prefix' => 'schema', 'middleware' => 'auth:admin'], function(){
        Route::get('/{type}/{id}', 'SchemaController@index');
        Route::post('/save', 'SchemaController@store');
    });

    Route::group(['prefix' => 'redirects', 'middleware' => 'auth:admin'], function(){
        Route::get('/', 'RedirectController@index');
        Route::get('/add', 'RedirectController@create');
        Route::post('/save', 'RedirectController@store');
        Route::get('/edit/{id}', 'RedirectController@edit');
        Route::post('/update/{id}', 'RedirectController@update');
        Route::get('/remove/{id}', 'RedirectController@destroy');
    });

    Route::group(['prefix' => 'buyer-comments', 'middleware' => 'auth:admin'], function(){
        Route::get('/', 'BuyerCommentController@index')->name('panel.buyer-comments.index');
        Route::patch('/{buyerComment}', 'BuyerCommentController@update')
            ->middleware(\App\Http\Middleware\VerifyCsrfToken::class)->name('panel.buyer-comments.update');
    });

    Route::group(['prefix' => 'comments', 'middleware' => 'auth:admin'], function(){
        Route::get('/', 'CommentController@index');
        Route::post('/reply', 'CommentController@store');
        Route::get('/active/{comment}', 'CommentController@active');
        Route::get('/deactive/{comment}', 'CommentController@deactive');
    });

    Route::group(['prefix' => 'home-sections', 'middleware' => 'auth:admin'], function(){
        Route::get('/', [HomeSectionController::class, 'index'])->name('home-section-list');
        Route::get('/add', [HomeSectionController::class, 'create'])->name('add-home-section');
        Route::post('/add', [HomeSectionController::class, 'store'])->name('save-home-section');
        Route::get('/edit/{id}', [HomeSectionController::class, 'show']);
        Route::post('/edit/{id}', [HomeSectionController::class, 'update'])->name('update-home-section');
        Route::get('/remove/{id}', [HomeSectionController::class, 'delete']);
    });

    Route::prefix('users')
         ->middleware('auth:admin')->group(function(){
            Route::get('', [\App\Http\Controllers\panel\UserController::class, 'index']);
            Route::get('/add', [\App\Http\Controllers\panel\UserController::class, 'create'])->name('add-user');
            Route::post('/add', [\App\Http\Controllers\panel\UserController::class, 'store']);
        });

    Route::group(['prefix' => 'sales', 'middleware' => 'auth:admin'], function(){
        Route::get('/',  [\App\Http\Controllers\panel\SalesController::class, 'index']);
        Route::get('/add', [\App\Http\Controllers\panel\SalesController::class, 'create'])->name('add-sale');
        Route::post('/add', [\App\Http\Controllers\panel\SalesController::class, 'store']);
    });
});

// addresses no route knows: the 404 page inside the web middleware (session, customer login)
Route::fallback(function(){
    return response()->view('errors.404', [], 404);
});
