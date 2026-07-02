<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CouponController extends Controller
{
    public function validate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string',
            'order_amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $coupon = Coupon::where('code', strtoupper($request->code))->first();

        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid coupon code.',
            ], 404);
        }

        if (!$coupon->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'This coupon is not valid or has expired.',
            ], 400);
        }

        $discount = $coupon->calculateDiscount($request->order_amount);

        if ($discount <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'This coupon does not meet the minimum order amount requirement.',
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Coupon is valid!',
            'data' => [
                'coupon' => $coupon,
                'discount' => $discount,
                'final_amount' => $request->order_amount - $discount,
            ],
        ], 200);
    }
}