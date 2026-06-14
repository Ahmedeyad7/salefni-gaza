<?php
// app/Http/Controllers/API/ProfileController.php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    // عرض الملف الشخصي
    public function show(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => new UserResource($request->user())
        ]);
    }

    // تحديث الملف الشخصي
    public function update(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:users,phone,' . $user->id,
            'email' => 'nullable|email|unique:users,email,' . $user->id,
            'location_area' => 'required|in:شمال غزة,غزة,الوسطى,خان يونس,رفح',
            'neighborhood' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only(['name', 'phone', 'email', 'location_area', 'neighborhood']);

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'user' => new UserResource($user),
            'message' => 'تم تحديث الملف الشخصي بنجاح'
        ]);
    }

    // تغيير كلمة المرور
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'كلمة المرور الحالية غير صحيحة'], 422);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تغيير كلمة المرور بنجاح'
        ]);
    }

    // عرض نشاطات المستخدم
    public function activity(Request $request)
    {
        $user = $request->user();

        $activities = [];

        $latestItems = $user->items()->latest()->take(5)->get();
        foreach ($latestItems as $item) {
            $activities[] = [
                'type' => 'item',
                'title' => 'أضفت سلعة جديدة',
                'description' => $item->name,
                'time' => $item->created_at,
                'link' => route('api.items.show', $item->id)
            ];
        }

        $latestOffers = $user->offersMade()->latest()->take(5)->get();
        foreach ($latestOffers as $offer) {
            $activities[] = [
                'type' => 'offer',
                'title' => 'قدمت عرضاً',
                'description' => 'على سلعة: ' . ($offer->item->name ?? 'غير معروف'),
                'time' => $offer->created_at,
                'link' => route('api.items.show', $offer->item_id)
            ];
        }

        usort($activities, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });

        return response()->json([
            'success' => true,
            'activities' => array_slice($activities, 0, 20)
        ]);
    }
}