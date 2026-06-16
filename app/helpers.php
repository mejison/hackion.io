<?php

if (!function_exists('db_config')) {
    function db_config($key, $value = null)
    {
        $popup = \App\Models\Popup::where('name', $key)->first();
        if ($popup) {
            if ($value !== null) {
                $popup->value = $value;
                $popup->save();
                return;
            }

            return $popup->value;
        }
        return;
    }
}
