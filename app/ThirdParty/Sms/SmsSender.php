<?php

namespace App\ThirdParty\Sms;

interface SmsSender
{
    public function send(string $to, array $pattern);
}
