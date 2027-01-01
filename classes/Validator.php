<?php

class Validator
{

    public static function string($value, $min = 1, $max = 500)
    {
        $value = trim($value);

        return strlen($value) >= $min && strlen($value) <= $max;
    }

    public static function number($value)
    {
        $value = trim($value);

        return is_numeric($value);
    }

    ### Date must look like YYYY-MM-DD and be a real calendar day
    public static function date($value)
    {
        $value = trim($value);
        $parts = explode('-', $value);

        if (count($parts) !== 3) {
            return false;
        }

        if (strlen($parts[0]) !== 4 || strlen($parts[1]) !== 2 || strlen($parts[2]) !== 2) {
            return false;
        }

        return checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0]);
    }

    ### Time may be HH:MM from the form, or HH:MM:SS
    public static function time($value)
    {
        $value = trim($value);
        $parts = explode(':', $value);

        if (count($parts) !== 2 && count($parts) !== 3) {
            return false;
        }

        $hours = $parts[0];
        $minutes = $parts[1];
        $seconds = $parts[2] ?? '00';

        if (strlen($hours) !== 2 || strlen($minutes) !== 2 || strlen($seconds) !== 2) {
            return false;
        }

        if (!ctype_digit($hours) || !ctype_digit($minutes) || !ctype_digit($seconds)) {
            return false;
        }

        $hours = (int) $hours;
        $minutes = (int) $minutes;
        $seconds = (int) $seconds;

        return $hours >= 0 && $hours <= 23 && $minutes >= 0 && $minutes <= 59 && $seconds >= 0 && $seconds <= 59;
    }
}
