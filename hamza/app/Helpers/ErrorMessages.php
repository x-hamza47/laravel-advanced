<?php

use Illuminate\Support\Facades\Config;

if(!function_exists('unauthorize_error')){
    
    function unauthorize_error() : string
    {
        $messages = Config::get('errors.unauthorized_messages');

        return $messages[array_rand($messages)];
    }
}
