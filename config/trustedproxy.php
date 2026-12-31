<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Trusted Proxies
    |--------------------------------------------------------------------------
    |
    | Behind a proxy every visitor seems to come from the proxy's address, which
    | breaks the rate limits and the view counts. List the proxy here so its
    | X-Forwarded-For header is believed. Never list a proxy that is not there:
    | visitors could then make up their own address.
    |
    */

    'proxies' => env('TRUSTED_PROXIES') ?: null,

];
