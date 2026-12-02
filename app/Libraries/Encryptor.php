<?php

namespace App\Libraries;


class Encryptor
{
    private $string;



    /**
     * @param $string
     */
    public function __construct($string)
    {

        $this->string = $string;
    }



    private $hashLength = 2;
    public function encrypt()
    {
        $string = strval($this->string);
        $return = '';
        $algo = self::GetAlgo();
        $hashing = str_split($string, 1);
        foreach ($hashing as $part)
        {
            $return .= $algo[$part];
        }
        return $return;
    }



    public function decrypt()
    {
        $return = '';
        $algo = self::GetAlgo();
        $val = "";
        $hop = 1;
        $unhash = str_split($this->string, $this->hashLength);
        foreach ($unhash as $value){
            $find = array_search($value, $algo);
            //if($find){
            $return .= $find;
            //}
        }
        if(strlen($this->string) == (strlen($return) * $this->hashLength)){
            return $return;
        }
        else{
            return "null";
        }
    }

    public function decryptArr():array
    {
        $return = [];
        $algo = self::GetAlgo();
        $val = "";
        $hop = 1;
        foreach ($this->string as $string){
            $unhash = str_split($string, $this->hashLength);
            $decrypt = '';
            foreach ($unhash as $value){
                $find = array_search($value, $algo);
                if($find){
                    $decrypt .= $find;
                }
            }
            $return[] = (int)$decrypt;
        }

        return $return;

    }

    private function GetAlgo() :array
    {
        return [
            "1"=>substr(hash("SHA512",($this->hashLength * 9)),10,$this->hashLength),
            "2"=>substr(hash("SHA512",($this->hashLength + 10)),0,$this->hashLength),
            "3"=>substr(hash("SHA512",($this->hashLength / 2)),105,$this->hashLength),
            "4"=>substr(hash("SHA512",($this->hashLength * 6)),50,$this->hashLength),
            "5"=>substr(hash("SHA256",($this->hashLength * 7)),35,$this->hashLength),
            "6"=>substr(hash("SHA1",($this->hashLength + 4)),0,$this->hashLength),
            "7"=>substr(hash("SHA512",($this->hashLength * 3)),0,$this->hashLength),
            "8"=>substr(hash("SHA512",($this->hashLength * 8)),110,$this->hashLength),
            "9"=>substr(hash("SHA256",($this->hashLength * 5)),22,$this->hashLength),
            "0"=>substr(hash("SHA512",($this->hashLength * $this->hashLength)),44,$this->hashLength),
        ];
    }
}
