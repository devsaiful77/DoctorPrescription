<?php

use Illuminate\Support\Str;

function bn_money_format($number)
{
    $bn_digits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
    $en_digits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    $formatted = number_format($number, 2); // example: 1,000.00
    return str_replace($en_digits, $bn_digits, $formatted);
}

if (!function_exists('settings')) {
    function settings()
    {
        return app('settings');
    }
}

if (!function_exists('loan_settings')) {
    function loanSettings()
    {
        return app('loan_settings');
    }
}


if (!function_exists('toBengaliNumber')) {
    function toBengaliNumber($number)
    {
        $en_digits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $bn_digits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

        return str_replace($en_digits, $bn_digits, strval($number));
    }
}
