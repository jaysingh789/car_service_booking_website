<?php

use App\Models\Admin;
use App\Models\GeneralSetting;



function generalSetting($columName)
{
    $setting = GeneralSetting::first()->value($columName);
    return $setting ?? null;
}



function timeAgo($datetime)
{
    // Convert the date to a timestamp
    $timestamp = strtotime($datetime);

    // If strtotime fails, return empty or an error
    if (!$timestamp) {
        return 'Invalid date';
    }

    $time_difference = time() - $timestamp;

    // If the difference is less than 1 second
    if ($time_difference < 1) {
        return 'Just now';
    }

    $condition = array(
        12 * 30 * 24 * 60 * 60 => 'year',
        30 * 24 * 60 * 60 => 'month',
        24 * 60 * 60 => 'day',
        60 * 60 => 'hour',
        60 => 'minute',
        1 => 'second'
    );

    foreach ($condition as $secs => $str) {
        $d = $time_difference / $secs;
        $plural = '';

        // Add correct plural endings
        if ($str == 'month') {
            $plural = 's';
        }
        if ($str == 'day') {
            $plural = 's';
        }
        if ($str == 'hour') {
            $plural = 's';
        }
        if ($str == 'minute') {
            $plural = 's';
        }
        if ($str == 'second') {
            $plural = 's';
        }

        if ($d >= 1) {
            $t = round($d);
            return $t . ' ' . $str . ($t > 1 ? $plural : '') . ' ago';
        }
    }
}


function generateUniqueHash($salt)
{
    $timestamp = round(microtime(true) * 1000); // Current timestamp in milliseconds
    return md5($timestamp . $salt);
}




function formatPhoneNumber($phone)
{
    // Remove all spaces and other non-digit characters
    $cleanedPhone = preg_replace('/\D/', '', $phone);

    // Split the cleaned number into chunks of 2 digits
    $chunks = str_split($cleanedPhone, 2);

    // Join the chunks with spaces
    return implode(" ", $chunks);
}



   function admin(){
    $admin = Admin::where('is_super_admin', 1)->first();
    return $admin;
   }



?>