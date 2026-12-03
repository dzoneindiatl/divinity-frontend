<?php

namespace App\Service;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PayPalService
{
    private $client;
    private $baseUrl;
    private $clientId;
    private $clientSecret;

    public function __construct()
    {
        $mode = env('PAYPAL_MODE');
        $this->clientId = env('PAYPAL_SANDBOX_CLIENT_ID');
        $this->clientSecret = env('PAYPAL_SANDBOX_CLIENT_SECRET');
        
        $this->baseUrl = $mode === 'live' 
            ? env('PAYPAL_LIVE_BASE_URL')
            : env('PAYPAL_SANDBOX_BASE_URL');

        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'timeout' => 30,
        ]);
    }

    /**
     * Get access token with caching
     */
    private function getAccessToken()
    {
        return Cache::remember('paypal_access_token', 3600, function () {
            try {
                $response = $this->client->post('/v1/oauth2/token', [
                    'auth' => [$this->clientId, $this->clientSecret],
                    'form_params' => [
                        'grant_type' => 'client_credentials'
                    ],
                    'headers' => [
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/x-www-form-urlencoded',
                    ]
                ]);

                $data = json_decode($response->getBody(), true);
                return $data['access_token'];
            } catch (GuzzleException $e) {
                Log::error('PayPal OAuth Error: ' . $e->getMessage());
                throw new \Exception('Failed to authenticate with PayPal');
            }
        });
    }

    /**
     * Create PayPal order
     */
    public function createOrder($amount,$customJson = null)
    {
        $token = $this->getAccessToken();
        $currency = getUserCurrency('currency');
        if(@$currency=="INR"){
            $currency = 'USD';
        }

        $payload = [
            'intent' => 'CAPTURE',
            'purchase_units' => [
                [
                    'reference_id' =>date('YmdHis'),
                    'description' => 'Order placed',
                    'custom_id' => "$customJson",
                    'soft_descriptor' => substr(config('app.name'), 0, 22),
                    'amount' => [
                        // 'currency_code' => config('paypal.currency'),
                        'currency_code' => $currency ?? 'USD',
                        'value' => number_format($amount, 2, '.', ''),
                    ],                    
                ]
            ],
            'application_context' => [
                'return_url' => env('APP_URL').'front/payment-success',
                'cancel_url' => env('APP_URL').'front/payment-cancel',                
            ]
        ];

        try {
            $response = $this->client->post('/v2/checkout/orders', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => $payload
            ]);

            return json_decode($response->getBody(), true);
        } catch (GuzzleException $e) {
            Log::error('PayPal Create Order Error: ' . $e->getMessage());
            if ($e->hasResponse()) {
                Log::error('Response: ' . $e->getResponse()->getBody());
            }
            if(strpos($e->getMessage(), 'CURRENCY_NOT_SUPPORTED') !== false){
                return ['error' => true, 'message' => 'The currency ' . $currency . ' is not supported by PayPal. Please choose a different payment method.'];
            }
            //throw new \Exception('Failed to create PayPal order');
            return ['error' => true, 'message' => $e->getMessage()];
        }
    }

    /**
     * Capture payment for order
     */
    public function captureOrder($orderId)
    {
        $token = $this->getAccessToken();       

        try {
            $response = $this->client->post("/v2/checkout/orders/{$orderId}/capture", [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);

            return json_decode($response->getBody(), true);
        } catch (GuzzleException $e) {
            Log::error('PayPal Capture Order Error: ' . $e->getMessage());
            if ($e->hasResponse()) {
                Log::error('Response: ' . $e->getResponse()->getBody());
            }
            //throw new \Exception('Failed to capture PayPal order');
            return ['error' => true, 'message' => 'Failed to capture PayPal order'];
        }
    }

    /**
     * Get order details
     */
    public function getOrder($orderId)
    {
        $token = $this->getAccessToken();

        try {
            $response = $this->client->get("/v2/checkout/orders/{$orderId}", [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);

            return json_decode($response->getBody(), true);
        } catch (GuzzleException $e) {
            Log::error('PayPal Get Order Error: ' . $e->getMessage());
            //throw new \Exception('Failed to retrieve PayPal order');
            return ['error' => true, 'message' =>'Failed to retrieve PayPal order'];
        }
    }

    /**
     * Refund a captured payment
     */
    public function refundPayment($captureId, $amount = null, $note = null)
    {
        $token = $this->getAccessToken();

        $payload = [];
        if ($amount) {
            $payload['amount'] = [
                'value' => number_format($amount, 2, '.', ''),
                'currency_code' => config('paypal.currency')
            ];
        }
        if ($note) {
            $payload['note_to_payer'] = $note;
        }

        try {
            $response = $this->client->post("/v2/payments/captures/{$captureId}/refund", [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => $payload
            ]);

            return json_decode($response->getBody(), true);
        } catch (GuzzleException $e) {
            Log::error('PayPal Refund Error: ' . $e->getMessage());
            if ($e->hasResponse()) {
                Log::error('Response: ' . $e->getResponse()->getBody());
            }
            //throw new \Exception('Failed to refund payment');
            return ['error' => true, 'message' => 'Failed to refund payment'];
        }
    }

    /**
     * Get approval URL from order response
     */
    public function getApprovalLink($orderResponse)
    {
        if(!empty($orderResponse['links'])) {
            foreach ($orderResponse['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    return $link['href'];
                }
            }
        }
        return null;
    }
}