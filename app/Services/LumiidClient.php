<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class LumiidClient
{
    public function isConfigured(): bool
    {
        return filled(config('services.lumiid.app_id'))
            && filled(config('services.lumiid.secret_key'));
    }

    public function verifyBvn(string $bvn): Response
    {
        return $this->post('/ng/bvn-basic/', ['id_number' => $bvn]);
    }

    public function verifyNin(string $nin): Response
    {
        return $this->post('/ng/nin-basic/', ['nin' => $nin]);
    }

    private function post(string $path, array $payload): Response
    {
        return Http::acceptJson()
            ->withToken((string) config('services.lumiid.secret_key'))
            ->withHeaders(['X-App-ID' => (string) config('services.lumiid.app_id')])
            ->timeout(30)
            ->post(rtrim((string) config('services.lumiid.base_url'), '/').$path, $payload);
    }
}
