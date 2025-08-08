<?php

class IPAddressValidator
{
    public static function verificaIP($ipFormat)
    {
        preg_match('/(\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3})/', $ipFormat, $match);
        $ipExtrasa = $match[0] ?? null;

        return $ipExtrasa == $_SERVER['REMOTE_ADDR'];
    }
}
