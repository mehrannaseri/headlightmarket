<?php

namespace App\ThirdParty\Shipping;

class Post
{
    public function fetch($tracking)
    {
        $data = [
            "trackingNumber" => $tracking,
        ];

        $data = json_encode($data);
        $ch = curl_init('https://posbar.ir/ShipmentTracking/GetTrackingResult');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLINFO_HEADER_OUT, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/x-www-form-urlencoded; charset=UTF-8',
                'Content-Length: ' . strlen($data))
        );
        $result = curl_exec($ch);
        dd('here', $result);
        curl_close($ch);
        $result = json_decode($result);
    }
}
