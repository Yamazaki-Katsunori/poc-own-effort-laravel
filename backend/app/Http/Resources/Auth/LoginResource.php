<?php

namespace App\Http\Resources\Auth;

use App\Data\Auth\LoginResponseData;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin LoginResponseData
 *
 * @property-read LoginResponseData $resource
 */
class LoginResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'user' => new AuthUserResource($this->resource->user),
            'token' => $this->resource->token,
        ];
    }
}
