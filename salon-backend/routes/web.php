<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/redis-connection-test', function () {
    try {
        app('redis')->connect();
        return "Redis connection successful!";
    } catch (\Exception $e) {
        return "Redis connection failed: " . $e->getMessage();
    }
});
Route::get('/cache-debug', function () {
    $key = 'featured_gallery';
    $redisValue = Cache::store('redis')->get($key);
    
    return response()->json([
        'cache_key' => $key,
        'redis_value' => $redisValue,
        'raw_redis' => app('redis')->get(config('cache.prefix') . ':' . $key)
    ]);
});
Route::get('/clear-cache', function () {
    Cache::flush();
    return "Cache is cleared";
});
Broadcast::routes(['middleware' => ['auth:sanctum']]);
