<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;

class RedirectMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $urls = Redirect::all();
        if(sizeof($urls) > 0){
            foreach($urls as $url){
                $lastChar = substr($url->old, -1);
                if($lastChar == '/')
                    $url->old = substr($url->old, 0, -1);

                if($url->old == url()->current()){
                    if($url->status_code == 410){
                        http_response_code(410);
                        header($_SERVER["SERVER_PROTOCOL"]." 410 Gone");
                        exit();
                    }
                    elseif($url->status_code == 404){
                        http_response_code(410);
                        header($_SERVER["SERVER_PROTOCOL"]." 404");
                        return \redirect()->to('/404');
                    }
                    else{
                        return \redirect($url->new, ($url->status_code != NULL ? $url->status_code : 301));
                    }

                }
            }
        }

        return $next($request);
    }
}
