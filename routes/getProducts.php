<?php

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;

Route::get('/helloworld', function() {
    return 'QWER';
});
// return new JsonResponse(data: ['message' => 'Hello, World!']);
