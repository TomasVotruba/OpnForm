<?php

beforeEach(function (): void {
    $this->apiKey = 'test-appsumo-api-key';
    config(['services.appsumo.api_key' => $this->apiKey]);
});

function signPayload(string $payload, string $key): string
{
    return hash_hmac('sha256', $payload, $key);
}

describe('AppSumo webhook signature validation', function (): void {
    it('accepts a valid signature', function (): void {
        $payload = json_encode([
            'test' => true,
            'event' => 'activate',
        ]);

        $signature = signPayload($payload, $this->apiKey);

        $this->postJson(route('appsumo.webhook'), json_decode($payload, true), [
            'x-appsumo-signature' => $signature,
        ])->assertSuccessful();
    });

    it('rejects a missing signature', function (): void {
        $this->postJson(route('appsumo.webhook'), [
            'test' => true,
            'event' => 'activate',
        ])->assertUnauthorized();
    });

    it('rejects an empty signature', function (): void {
        $this->postJson(route('appsumo.webhook'), [
            'test' => true,
            'event' => 'activate',
        ], [
            'x-appsumo-signature' => '',
        ])->assertUnauthorized();
    });

    it('rejects a wrong signature', function (): void {
        $this->postJson(route('appsumo.webhook'), [
            'test' => true,
            'event' => 'activate',
        ], [
            'x-appsumo-signature' => 'definitely-not-a-valid-hmac',
        ])->assertUnauthorized();
    });

    it('rejects a signature computed with the wrong key', function (): void {
        $payload = json_encode([
            'test' => true,
            'event' => 'activate',
        ]);

        $badSignature = signPayload($payload, 'wrong-secret-key');

        $this->postJson(route('appsumo.webhook'), json_decode($payload, true), [
            'x-appsumo-signature' => $badSignature,
        ])->assertUnauthorized();
    });
});
