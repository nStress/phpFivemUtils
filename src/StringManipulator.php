<?php

class StringManipulator
{
    public static function removeString($stringToFind, $inputString)
    {
        $escapedStringToFind = preg_quote($stringToFind, '/');
        $pattern = '/(?:' . $escapedStringToFind . ')/i';
        $outputString = preg_replace($pattern, '', $inputString);

        return $outputString;
    }

    public static function reverseString($inputString)
    {
        return strrev($inputString);
    }

    public static function capitalizeString($inputString)
    {
        return ucwords(strtolower($inputString));
    }

    public static function countOccurrences($needle, $haystack)
    {
        return substr_count($haystack, $needle);
    }
}
