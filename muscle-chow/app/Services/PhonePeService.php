<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PhonePeService
{
    protected $merchantId;
    protected $saltKey;
    protected $saltIndex;
    protected $baseUrl;
    protected $redirectUrl;

    public function __construct()
    {
        $this->merchantId   = env('PHONEPE_MERCHANT_ID');
        $this->saltKey      = env('PHONEPE_SALT_KEY');
        $this->saltIndex    = env('PHONEPE_SALT_INDEX');
        $this->baseUrl      = env('PHONEPE_BASE_URL');
        $this->redirectUrl  = env('PHONEPE_REDIRECT_URL');
    }

    public function initiatePayment($orderId, $amount)
    {
        $payload = [
            "merchantId" => $this->merchantId,
            "merchantTransactionId" => $orderId,
            "merchantUserId" => $orderId,
            "amount" => $amount * 100, // paise
            "redirectUrl" => route('payment.callback'),
            "redirectMode" => "POST",
            "callbackUrl" => route('payment.callback'),
            "paymentInstrument" => [
                "type" => "PAY_PAGE"
            ]
        ];

        // Step 1: Encode
        $encodedPayload = base64_encode(json_encode($payload));

        // Step 2: Create X-VERIFY header
        $stringToHash = $encodedPayload . "/pg/v1/pay" .  $this->saltKey;
        $sha256 = hash("sha256", $stringToHash);
        $xVerify = $sha256 . "###" . $this->saltIndex;

        // Step 3: Call API
        $response = Http::withHeaders([
            "Content-Type" => "application/json",
            "X-VERIFY"     => $xVerify,
            "accept"       => "application/json",
        ])->post($this->baseUrl . "/pg/v1/pay", [
            "request" => $encodedPayload
        ]);

        $res = $response->json();

        if (isset($res['code']) && $res['code'] === 'PAYMENT_INITIATED') {
            return [
                "success" => true,
                "redirectUrl" => $res['data']['instrumentResponse']['redirectInfo']['url']
            ];
        }

        return [
            "success" => false,
            "message" => $res['message'] ?? "Unknown error",
            "raw" => $res
        ];
    }

public function verifyCallback($data)
{
    // Always use merchantTransactionId if available, else fallback to transactionId
    $orderId = $data['merchantTransactionId'] ?? $data['transactionId'] ?? null;

    if (!$orderId) {
        return [
            'order_id' => null,
            'status'   => 'failed',
            'raw'      => $data,
        ];
    }

    // 🔹 Step 1: Call PhonePe Status API
    $path = "/pg/v1/status/{$this->merchantId}/{$orderId}";
    $stringToHash = $path . $this->saltKey;
    $sha256 = hash("sha256", $stringToHash);
    $xVerify = $sha256 . "###" . $this->saltIndex;

    $response = Http::withHeaders([
        "Content-Type"  => "application/json",
        "X-VERIFY"      => $xVerify,
        "X-MERCHANT-ID" => $this->merchantId
    ])->get($this->baseUrl . $path);

    $res = $response->json();

    if (($res['success'] ?? false) && ($res['code'] ?? null) === 'PAYMENT_SUCCESS') {
        return [
            'order_id'  => $orderId,
            'status'    => 'success',
            'reference' => $res['data']['providerReferenceId'] ?? null,
            'amount'    => $data['amount'] ?? null,
            'raw'       => $res
        ];
    }

    return [
        'order_id' => $orderId,
        'status'   => 'failed',
        'raw'      => $res,
        'amount'   => $data['amount'] ?? null,
    ];
}




}
