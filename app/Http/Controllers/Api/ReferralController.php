<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReferralService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReferralController extends Controller
{
    use ResolvesHousehold;

    /**
     * Referral history and link for the household. Wraps ReferralService::historyFor().
     */
    public function index(Request $request, ReferralService $referralService): JsonResponse
    {
        $household = $this->household($request);
        $data = $referralService->historyFor($household);

        return response()->json([
            'referral' => [
                'code' => $data['referral_code'],
                'link' => $data['referral_link'],
                'page_name' => $data['referral_page_name'],
                'credited_months' => $data['credited_months'],
                'max_months' => $data['max_months'],
                'sent' => collect($data['sent'])->map(fn ($entry) => [
                    'type' => $entry['type'],
                    'status' => $entry['status'],
                    'date' => $entry['date']->toIso8601String(),
                ])->values(),
                'received' => $data['received'] ? [
                    'type' => $data['received']['type'],
                    'status' => $data['received']['status'],
                    'date' => $data['received']['date']->toIso8601String(),
                ] : null,
            ],
        ]);
    }

    /**
     * Save the optional referral page display name.
     */
    public function updatePageName(Request $request): JsonResponse
    {
        $household = $this->household($request);

        $data = $request->validate([
            'page_name' => ['nullable', 'string', 'max:150'],
        ]);

        $household->update([
            'referral_page_name' => $data['page_name'] ?: null,
        ]);

        return response()->json([
            'page_name' => $household->referral_page_name,
        ]);
    }
}
