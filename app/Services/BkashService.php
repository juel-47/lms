<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BkashService
{
    protected $baseUrl;
    protected $sandbox;
    protected $appKey;
    protected $appSecret;
    protected $username;
    protected $password;

    public function __construct()
    {
        $this->sandbox = config('bkash.sandbox');
        $this->appKey = config('bkash.app_key');
        $this->appSecret = config('bkash.app_secret');
        $this->username = config('bkash.username');
        $this->password = config('bkash.password');

        $this->baseUrl = $this->sandbox 
            ? 'https://tokenized.sandbox.bka.sh/v1.2.0-beta/tokenized/checkout' 
            : 'https://tokenized.pay.bka.sh/v1.2.0-beta/tokenized/checkout';
    }

    public function getToken()
    {
        $request = Http::withHeaders([
            'Content-Type' => 'application/json',
            'password' => $this->password,
            'username' => $this->username
        ]);

        if (config('bkash.sandbox')) {
            $request->withoutVerifying();
        }

        $response = $request->post($this->baseUrl . '/token/grant', [
            'app_key' => $this->appKey,
            'app_secret' => $this->appSecret
        ]);

        if ($response->successful() && $response->json('id_token')) {
            return $response->json('id_token');
        }

        Log::error('bKash Token Grant Failed', [
            'status' => $response->status(),
            'response' => $response->json(),
            'url' => $this->baseUrl . '/token/grant'
        ]);
        return null;
    }

    public function createPayment($amount, $invoiceNumber, $callbackUrl)
    {
        $token = $this->getToken();
        if (!$token) return null;

        $request = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Authorization' => $token,
            'X-APP-Key' => $this->appKey
        ]);

        if (config('bkash.sandbox')) {
            $request->withoutVerifying();
        }

        $response = $request->post($this->baseUrl . '/create', [
            'mode' => '0011',
            'payerReference' => '01XXXXXXXXX', // Standard sandbox reference
            'callbackURL' => $callbackUrl,
            'amount' => (string) $amount,
            'currency' => 'BDT',
            'intent' => 'sale',
            'merchantInvoiceNumber' => $invoiceNumber,
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('bKash Create Payment Failed', [
            'status' => $response->status(),
            'response' => $response->json(),
            'payload' => [
                'mode' => '0011',
                'payerReference' => '01XXXXXXXXX',
                'amount' => (string) $amount,
                'merchantInvoiceNumber' => $invoiceNumber
            ]
        ]);
        return null;
    }

    public function executePayment($paymentId)
    {
        $token = $this->getToken();
        if (!$token) return null;

        $request = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Authorization' => $token,
            'X-APP-Key' => $this->appKey
        ]);

        if (config('bkash.sandbox')) {
            $request->withoutVerifying();
        }

        $response = $request->post($this->baseUrl . '/execute', [
            'paymentID' => $paymentId
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('bKash Execute Payment Failed', [
            'status' => $response->status(),
            'response' => $response->json()
        ]);
        return null;
    }

    public function queryPayment($paymentId)
    {
        $token = $this->getToken();
        if (!$token) return null;

        $request = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Authorization' => $token,
            'X-APP-Key' => $this->appKey
        ]);

        if (config('bkash.sandbox')) {
            $request->withoutVerifying();
        }

        $response = $request->post($this->baseUrl . '/payment/status', [
            'paymentID' => $paymentId
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('bKash Query Payment Failed', [
            'status' => $response->status(),
            'response' => $response->json()
        ]);
        return null;
    }
}
