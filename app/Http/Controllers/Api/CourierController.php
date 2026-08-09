<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Http\Resources\CourierResource;
use App\Models\Courier;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CourierController extends Controller
{
    /**
     * Display a listing of the couriers with pagination, search, level filtering, and sorting.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Courier::query();

        // 1. Search by name (?search=budi+agung) - Case-insensitive multi-word match
        if ($request->filled('search')) {
            $searchTerm = trim($request->query('search'));
            $words = array_filter(explode(' ', $searchTerm));

            $query->where(function ($q) use ($words) {
                foreach ($words as $word) {
                    $lowerWord = mb_strtolower($word);
                    $q->whereRaw('LOWER(full_name) LIKE ?', ['%' . $lowerWord . '%']);
                }
            });
        }

        // 2. Filter by level (?level=2,3 or ?level[]=2&level[]=3)
        if ($request->has('level') && $request->query('level') !== null && $request->query('level') !== '') {
            $rawLevel = $request->query('level');
            
            if (is_array($rawLevel)) {
                $levels = array_map('intval', $rawLevel);
            } else {
                $levels = array_map('intval', explode(',', (string) $rawLevel));
            }
            
            $levels = array_filter($levels, fn($lvl) => $lvl >= 1 && $lvl <= 5);

            if (!empty($levels)) {
                $query->whereIn('level', $levels);
            }
        }

        // 3. Sorting
        // Default sort: full_name ASC
        // Override sort option: created_at / registered_date
        $sortBy = strtolower((string) ($request->query('sort_by') ?? $request->query('sort') ?? 'full_name'));
        $sortDir = strtolower((string) ($request->query('sort_dir') ?? $request->query('order') ?? 'asc'));
        
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'asc';
        }

        if (in_array($sortBy, ['created_at', 'registered_date', 'date'])) {
            $query->orderBy('created_at', $sortDir);
        } else {
            $query->orderBy('full_name', $sortDir);
        }

        // 4. Pagination
        $perPage = (int) $request->query('per_page', 10);
        if ($perPage <= 0 || $perPage > 100) {
            $perPage = 10;
        }

        $couriers = $query->paginate($perPage)->appends($request->query());

        return CourierResource::collection($couriers);
    }

    /**
     * Store a newly created courier in storage.
     */
    public function store(StoreCourierRequest $request): JsonResponse
    {
        $validated = $request->validated();
        
        // Provide defaults for required non-nullable fields if not passed
        $validated['license_plate'] = $validated['license_plate'] ?? 'B 1234 ABC';
        $validated['rating'] = $validated['rating'] ?? 0.00;
        $validated['task_status'] = $validated['task_status'] ?? 'available';
        $validated['courier_status'] = $validated['courier_status'] ?? 'active';
        $validated['is_active'] = $validated['is_active'] ?? true;

        $courier = Courier::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Courier successfully created.',
            'data' => new CourierResource($courier),
        ], 201);
    }

    /**
     * Display the specified courier.
     */
    public function show(Courier $courier): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Courier details retrieved successfully.',
            'data' => new CourierResource($courier),
        ], 200);
    }

    /**
     * Update the specified courier in storage.
     */
    public function update(UpdateCourierRequest $request, Courier $courier): JsonResponse
    {
        $validated = $request->validated();
        $courier->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Courier successfully updated.',
            'data' => new CourierResource($courier->fresh()),
        ], 200);
    }

    /**
     * Remove the specified courier from storage.
     */
    public function destroy(Courier $courier): JsonResponse
    {
        $courier->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Courier successfully deleted.',
        ], 200);
    }
}
