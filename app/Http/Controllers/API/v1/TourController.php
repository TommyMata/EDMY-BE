<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class TourController extends Controller
{
    /**
     * Obtener todos los tours
     */
    public function index(): JsonResponse
    {
        try {
            $tours = Tour::paginate(15);
            return response()->json([
                'success' => true,
                'data' => $tours,
                'message' => 'Tours obtenidos exitosamente'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear un nuevo tour
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'destination' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'duration_days' => 'required|integer|min:1',
                'max_capacity' => 'required|integer|min:1',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after:start_date',
                'itinerary' => 'nullable|array',
                'included_services' => 'nullable|array',
                'image_url' => 'nullable|string',
                'is_active' => 'boolean'
            ]);

            // Convertir arrays a JSON si es necesario
            if (isset($validated['itinerary']) && is_array($validated['itinerary'])) {
                $validated['itinerary'] = json_encode($validated['itinerary']);
            }
            if (isset($validated['included_services']) && is_array($validated['included_services'])) {
                $validated['included_services'] = json_encode($validated['included_services']);
            }

            $tour = Tour::create($validated);

            return response()->json([
                'success' => true,
                'data' => $tour,
                'message' => 'Tour creado exitosamente'
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener un tour específico
     */
    public function show(Tour $tour): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'data' => $tour,
                'message' => 'Tour obtenido exitosamente'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar un tour
     */
    public function update(Request $request, Tour $tour): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'string|max:255',
                'description' => 'string',
                'destination' => 'string|max:255',
                'price' => 'numeric|min:0',
                'duration_days' => 'integer|min:1',
                'max_capacity' => 'integer|min:1',
                'start_date' => 'date',
                'end_date' => 'date',
                'itinerary' => 'nullable|array',
                'included_services' => 'nullable|array',
                'image_url' => 'nullable|string',
                'is_active' => 'boolean'
            ]);

            // Convertir arrays a JSON si es necesario
            if (isset($validated['itinerary']) && is_array($validated['itinerary'])) {
                $validated['itinerary'] = json_encode($validated['itinerary']);
            }
            if (isset($validated['included_services']) && is_array($validated['included_services'])) {
                $validated['included_services'] = json_encode($validated['included_services']);
            }

            $tour->update($validated);

            return response()->json([
                'success' => true,
                'data' => $tour,
                'message' => 'Tour actualizado exitosamente'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar un tour
     */
    public function destroy(Tour $tour): JsonResponse
    {
        try {
            $tour->delete();

            return response()->json([
                'success' => true,
                'message' => 'Tour eliminado exitosamente'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
