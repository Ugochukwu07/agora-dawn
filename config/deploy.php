<?php

return [

    /*
    |--------------------------------------------------------------------
    | Deploy Hook Token
    |--------------------------------------------------------------------
    |
    | Shared secret the CI pipeline sends in the X-Deploy-Token header
    | when triggering post-deploy artisan tasks. Must match the
    | DEPLOY_TOKEN secret configured in the GitHub repository.
    |
    */

    'token' => env('DEPLOY_TOKEN'),

];
