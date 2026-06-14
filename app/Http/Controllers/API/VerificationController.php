<?php
// app/Http/Controllers/API/VerificationController.php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\UserVerification;
use App\Http\Resources\VerificationResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class VerificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    // تقديم طلب توثيق
    public function store(Request $request)
    {
        $user = $request->user();

        $existing = UserVerification::where('user_id', $user->id)->first();

        if ($existing && $existing->verification_status == 'pending') {
            return response()->json(['message' => 'لديك طلب توثيق قيد المراجعة بالفعل'], 400);
        }

        if ($existing && $existing->verification_status == 'verified') {
            return response()->json(['message' => 'حسابك موثق بالفعل'], 400);
        }

        $validator = Validator::make($request->all(), [
            'id_card_number' => 'required|string|min:9|max:20',
            'id_card_image_front' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'id_card_image_back' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $frontImage = $request->file('id_card_image_front')->store('verifications', 'public');
        $backImage = $request->file('id_card_image_back')->store('verifications', 'public');

        if ($existing && $existing->verification_status == 'rejected') {
            if ($existing->id_card_image_front) Storage::disk('public')->delete($existing->id_card_image_front);
            if ($existing->id_card_image_back) Storage::disk('public')->delete($existing->id_card_image_back);
            $existing->delete();
        }

        $verification = UserVerification::create([
            'user_id' => $user->id,
            'id_card_number' => $request->id_card_number,
            'id_card_image_front' => $frontImage,
            'id_card_image_back' => $backImage,
            'verification_status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'verification' => new VerificationResource($verification),
            'message' => 'تم إرسال طلب التوثيق بنجاح، سيتم مراجعته قريباً'
        ], 201);
    }

    // عرض حالة طلب التوثيق
    public function status(Request $request)
    {
        $verification = UserVerification::where('user_id', $request->user()->id)->first();

        if (!$verification) {
            return response()->json([
                'success' => true,
                'has_request' => false,
                'message' => 'لم تقدم طلب توثيق بعد'
            ]);
        }

        return response()->json([
            'success' => true,
            'has_request' => true,
            'verification' => new VerificationResource($verification)
        ]);
    }
}