<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class AppleAuthorization
{
    public function exchange(?string $code, string $subject, string $audience): ?string
    {
        if (! $code || ! $this->clientSecret() || $audience !== $this->clientId()) {
            return null;
        }

        try {
            $response = Http::asForm()->timeout(8)->post('https://appleid.apple.com/auth/token', [
                'client_id' => $this->clientId(),
                'client_secret' => $this->clientSecret(),
                'code' => $code,
                'grant_type' => 'authorization_code',
            ]);
        } catch (ConnectionException) {
            return null;
        }

        $token = $response->json('refresh_token');
        $claims = explode('.', (string) $response->json('id_token'))[1] ?? '';
        $identity = json_decode(base64_decode(strtr($claims, '-_', '+/')), true);

        // The identity returned by Apple's exchange must match the separately verified sign-in token.
        return $response->successful() && is_string($token) && $token !== ''
            && ($identity['sub'] ?? null) === $subject && ($identity['aud'] ?? null) === $audience ? $token : null;
    }

    public function revoke(?string $token): bool
    {
        if (! $token || ! $this->clientSecret()) {
            return false;
        }

        try {
            return Http::asForm()->timeout(8)->post('https://appleid.apple.com/auth/revoke', [
                'client_id' => $this->clientId(),
                'client_secret' => $this->clientSecret(),
                'token' => $token,
                'token_type_hint' => 'refresh_token',
            ])->successful();
        } catch (ConnectionException) {
            return false;
        }
    }

    private function clientId(): string
    {
        return (string) config('services.apple.sign_in_client_id');
    }

    private function clientSecret(): string
    {
        return (string) config('services.apple.sign_in_client_secret');
    }
}
