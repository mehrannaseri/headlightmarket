<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'mobile', 'password', 'mobile_verified_at'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function online_buys()
    {
        return $this->hasMany(OnlineBuy::class);
    }

    public static function add($request)
    {
        return self::create([
            'name' => $request->name,
            'mobile' => $request->mobile,
            'password' => $request->has('password') ? Hash::make($request->password) : Hash::make($request->mobile),
        ]);
    }

    public static function getByMobile($mobile)
    {
        return self::where('mobile', $mobile)->first();
    }



    public function active_cart()
    {
        return $this->hasOne(Cart::class)->where('status', 1);
    }
}
