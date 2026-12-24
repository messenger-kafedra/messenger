<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Session\GetSessionsAction;
use App\Actions\Session\RevokeOtherSessionsAction;
use App\Actions\Session\RevokeSessionAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\SessionResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Laravel\Sanctum\PersonalAccessToken;

class SessionController extends Controller
{
    private function checkAccess(Request $request): void
    {
        abort_unless($request->user()->status === 'active', 403);
        abort_unless($request->user()->currentAccessToken() instanceof PersonalAccessToken, 401);
    }

    public function index(Request $request, GetSessionsAction $action): JsonResponse
    {
        $this->checkAccess($request);
        $sessions = $action->execute($request->user());

        return response()->json(['sessions' => SessionResource::collection($sessions)]);
    }

    public function destroy(Request $request, string $session, RevokeSessionAction $action): Response
    {
        $this->checkAccess($request);
        $action->execute($request->user(), $session);

        return response()->noContent();
    }

    public function destroyOthers(Request $request, RevokeOtherSessionsAction $action): Response
    {
        $this->checkAccess($request);
        $action->execute($request->user());

        return response()->noContent();
    }
}
