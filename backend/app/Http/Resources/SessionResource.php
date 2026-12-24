<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $token = $request->user()->currentAccessToken();

        return [
            'id' => $this->id,
            'current' => (int) $this->personal_access_token_id === $token->getKey(),
            'device_info' => $this->device_info,
            'ip_address' => $this->ip_address,
            'created_at' => $this->created_at,
            'expires_at' => $this->expires_at,
        ];
    }
}
