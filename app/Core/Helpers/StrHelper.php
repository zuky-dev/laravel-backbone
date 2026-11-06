<?php

namespace App\Core\Helpers;

use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use DateTimeInterface;

class StrHelper
{
    public static function htmlParseValue($value): string
    {
        if (is_bool($value)) {
            if ($value) {
                return '<i class="bi bi-check-square-fill text-success"></i>';
            } else {
                return '<i class="bi bi-x-square-fill text-danger"></i>';
            }
        }

        $time = $value;
        if (
            $time instanceof DateTimeInterface ||
            (is_string($time) && self::checkStringIsTime($time))
        ) {
            return $time->format('d.m.Y h:i:s');
        }

        if (is_object($value) || is_array($value)) {
            return '<span><pre>' . json_encode($value, JSON_PRETTY_PRINT) . '</pre></span>';
        }

        if (is_null($value)) {
            return '<i class="bi bi-x-square-fill"></i>';
        }

        return strval($value);
    }

    private static function checkStringIsTime(&$check): bool
    {
        try {
            $check = Carbon::parse($check);
            return true;
        } catch (InvalidFormatException $e) {
            $check = null;
            return false;
        }
    }
}
