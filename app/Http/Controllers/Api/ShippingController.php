<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShippingController extends Controller
{
    public function index()
    {
        $methods = ShippingMethod::orderBy('name')->get();

        return response()->json([
            'success' => true,
            'message' => 'Shipping methods retrieved successfully.',
            'data' => $methods,
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'estimated_days' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $methodData = $validator->validated();
        $methodData['is_active'] = $request->boolean('is_active', true);

        $method = ShippingMethod::create($methodData);

        return response()->json([
            'success' => true,
            'message' => 'Shipping method created successfully.',
            'data' => $method,
        ], 201);
    }

    public function show($id)
    {
        $method = ShippingMethod::find($id);

        if (!$method) {
            return response()->json([
                'success' => false,
                'message' => 'Shipping method not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Shipping method retrieved successfully.',
            'data' => $method,
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $method = ShippingMethod::find($id);

        if (!$method) {
            return response()->json([
                'success' => false,
                'message' => 'Shipping method not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'estimated_days' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $updateData = $validator->validated();

        if ($request->has('is_active')) {
            $updateData['is_active'] = $request->boolean('is_active');
        }

        $method->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Shipping method updated successfully.',
            'data' => $method,
        ], 200);
    }

    public function destroy($id)
    {
        $method = ShippingMethod::find($id);

        if (!$method) {
            return response()->json([
                'success' => false,
                'message' => 'Shipping method not found',
            ], 404);
        }

        $method->delete();

        return response()->json([
            'success' => true,
            'message' => 'Shipping method deleted successfully.',
            'data' => null,
        ], 200);
    }
}