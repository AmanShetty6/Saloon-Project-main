<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ServiceController extends Controller
{
    public function getFeaturedServices()
    {
        // Cache for 60 minutes (adjust as needed)
        $cacheKey = 'featured_services';
        $fromCache = Cache::has($cacheKey);
        Log::info('Fetching featured services', ['from_cache' => $fromCache]);
        $cacheTime = 60;

        $services = Cache::remember($cacheKey, $cacheTime, function () {
            return Service::where('featured', true)
                ->select('id', 'title', 'description', 'price', 'image')
                ->get();
        });
        
        return response()->json([
            'success' => true,
            'data' => $services
        ], 200);
    }
    public function index(Request $request)
    {
        Log::info('Fetching services without cache');

        $query = Service::query();

        // Search filter
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'LIKE', "%{$request->search}%")
                    ->orWhere('description', 'LIKE', "%{$request->search}%");
            });
        }

        // Price filter
        if ($request->filled('price')) {
            if ($request->price == '0-50') {
                $query->where('price', '<=', 50);
            } elseif ($request->price == '50-100') {
                $query->whereBetween('price', [50, 100]);
            } elseif ($request->price == '100+') {
                $query->where('price', '>', 100);
            }
        }

        // Duration filter
        if ($request->filled('duration')) {
            if ($request->duration == 'short') {
                $query->where('duration', '<', 60);
            } elseif ($request->duration == 'medium') {
                $query->whereBetween('duration', [60, 120]);
            } elseif ($request->duration == 'long') {
                $query->where('duration', '>', 120);
            }
        }

        $services = $query->paginate(6);

        return response()->json($services);
    }

    private function buildServiceCacheKey(Request $request)
    {
        $search = $request->input('search', '');
        $price = $request->input('price', '');
        $duration = $request->input('duration', '');
        $page = $request->input('page', 1);

        return "services_index:search={$search}:price={$price}:duration={$duration}:page={$page}";
    }

    public function show($id)
    {
        $service = Service::find($id);

        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }

        return response()->json($service);
    }
    public function getAllServices()
    {
        $services = Service::all();

        if (!$services) {
            return response()->json(['message' => 'Services not found'], 404);
        }

        return response()->json($services);
    }



}
