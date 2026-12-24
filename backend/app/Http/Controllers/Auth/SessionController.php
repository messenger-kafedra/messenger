<?php

namespace App\Http\Controllers\Auth;

use App\Models\UserSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Laravel\Sanctum\PersonalAccessToken;

class SessionController
{
    private function currentId(Request $request): int
    {
        abort_unless($request->user()->status === 'active', 403);
        $token = $request->user()->currentAccessToken();
        abort_unless($token instanceof PersonalAccessToken, 401);

        return $token->getKey();
    }

    public function index(Request $request): JsonResponse
    {
        $current = $this->currentId($request);
        $tokens = $request->user()->tokens()
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()));

        if ($minutes = config('sanctum.expiration')) {
            $tokens->where('created_at', '>', now()->subMinutes((int) $minutes));
        }

        $sessions = $request->user()->sessions()
            ->whereIn('personal_access_token_id', $tokens->select('id'))
            ->latest()
            ->get()
            ->map(fn (UserSession $session) => [
                'id' => $session->id,
                'current' => (int) $session->personal_access_token_id === $current,
                'device_info' => $session->device_info,
                'ip_address' => $session->ip_address,
                'created_at' => $session->created_at,
                'expires_at' => $session->expires_at,
            ]);

        return response()->json(['sessions' => $sessions]);
    }

    public function destroy(Request $request, string $session): Response
    {
        $current = $this->currentId($request);
        $record = $request->user()->sessions()->findOrFail($session);
        $tokenId = (int) $record->personal_access_token_id;
        abort_if($tokenId === $current, 409, 'Для текущего устройства используйте выход из аккаунта.');

        $request->user()->tokens()->whereKey($tokenId)->delete();

        return response()->noContent();
    }

    public function destroyOthers(Request $request): Response
    {
        $current = $this->currentId($request);
        $ids = $request->user()->sessions()->select('personal_access_token_id');

        $request->user()->tokens()->whereIn('id', $ids)->where('id', '!=', $current)->delete();

        return response()->noContent();
    }
}
