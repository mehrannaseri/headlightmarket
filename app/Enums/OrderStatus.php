<?php

namespace App\Enums;

use ReflectionClass;

enum OrderStatus :int
{
    case AWAIT_PAYMENT = 0;
    case PENDING = 1;
    case ACCEPTED = 2;
    case SHIPPING = 3;
    case COMPLETED = 4;

    case CANCELED = -1;

    public static function followUpStatuses(): array
    {
        return ['pending' => self::PENDING, 'accepted' => self::ACCEPTED, 'shipping' => self::SHIPPING];
    }

    static function getKeys(){
        $class = new ReflectionClass(get_called_class());
        return array_keys($class->getConstants());
    }

    public static function getValues() :array
    {
        $reflectionClass = new \ReflectionClass(self::class);
        return array_values($reflectionClass->getConstants());
    }



    public static function forHuman(OrderStatus $status) :string
    {
        return match($status) {
            self::AWAIT_PAYMENT => 'در انتظار پرداخت',
            self::PENDING => 'در انتظار تایید',
            self::ACCEPTED => 'تایید شده و در حال جمع آوری',
            self::SHIPPING => 'تحویل مرسوله به پست',
            self::COMPLETED => 'تحویل داده شد',
            self::CANCELED => 'لغو شده',
        };
    }

    public static function labelClass(OrderStatus $status) :string
    {
        return match($status) {
            self::AWAIT_PAYMENT, self::PENDING => 'warning',
            self::ACCEPTED => 'info',
            self::SHIPPING, self::COMPLETED => 'success',
            self::CANCELED => 'danger',
        };
    }



    public static function percent(OrderStatus $status) :int
    {
        return match($status) {
            self::AWAIT_PAYMENT, self::PENDING => 25,
            self::ACCEPTED => 50,
            self::SHIPPING => 75,
            self::COMPLETED => 100,
            self::CANCELED => 0,
        };
    }

}
