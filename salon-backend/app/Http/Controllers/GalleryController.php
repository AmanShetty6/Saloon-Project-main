<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class GalleryController extends Controller
{
    public function getFeaturedGallery()
    {
        $cacheKey = 'featured_gallery';
        $cacheDuration = 60; 
        $fromCache = Cache::has($cacheKey);
        Log::info('Fetching Gallery data', ['from_cache' => $fromCache]);
    
        $featuredGallery = Cache::remember($cacheKey, $cacheDuration, function () {
            return Gallery::where('featured', true)
                ->get(['title', 'image']);
        });
    
        return response()->json([
            'status' => true,
            'data' => $featuredGallery,
        ]);
    }
    public function index()
    {
        return response()->json(Gallery::all());
    }
}
