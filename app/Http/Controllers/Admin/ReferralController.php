<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Referral;

class ReferralController extends Controller
{
    /**
     * Get referral settings
     */
    public function getSettings(): JsonResponse
    {
        // TODO: Implement logic to get referral settings
        return response()->json(['success' => true]);
    }

    /**
     * Update referral settings
     */
    public function updateSettings(Request $request): JsonResponse
    {
        // TODO: Implement logic to update referral settings
        return response()->json(['success' => true]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $referrals = Referral::with(['referrer', 'referred'])->paginate();
        return response()->json(['success' => true, 'data' => $referrals]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Referral $referral): JsonResponse
    {
        $referral->load(['referrer', 'referred']);
        return response()->json(['success' => true, 'data' => $referral]);
    }
}
