<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait ClearsCache
{
    public static function bootClearsCache()
    {
        static::saved(function ($model) {
            $model->clearCachedKeys();
        });

        static::deleted(function ($model) {
            $model->clearCachedKeys();
        });
    }

    protected function clearCachedKeys()
    {
        if (property_exists($this, 'cacheKeysToClear')) {
            foreach ($this->cacheKeysToClear as $key) {
                Cache::forget($key);
            }
        }
    }
}
