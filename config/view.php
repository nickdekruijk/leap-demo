<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Compiled View Path
    |--------------------------------------------------------------------------
    |
    | Compiled per release in bootstrap/cache, not in the shared storage of a
    | zero-downtime deploy. There a new release compiling into
    | storage/framework/views overwrites the views the old release still
    | serves, before it is activated. Laravel merges this file with its own
    | view config, so only this key is set.
    |
    */

    'compiled' => env(
        'VIEW_COMPILED_PATH',
        base_path('bootstrap/cache/views')
    ),

];
