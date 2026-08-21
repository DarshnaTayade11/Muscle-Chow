<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DeliveryController extends Controller
{

   public function checkPincode(Request $request)
{
    $pincode = $request->input('pincode');

    if (!$pincode) {
        return response()->json(['success' => false, 'message' => 'Pincode is required']);
    }

    // Initialize cURL
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://track.delhivery.com/c/api/pin-codes/json/?filter_codes=" . $pincode,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "Authorization: Token 1ebdc31a2df84671f2e2fc852e11b3d80d342a88",
        ],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        return response()->json(['success' => false, 'message' => 'cURL Error: ' . $err]);
    }

    $responseData = json_decode($response, true);

    // ✅ Check if API returned delivery codes
    if (isset($responseData['delivery_codes'][0]['postal_code'])) {
        $postalCodeData = $responseData['delivery_codes'][0]['postal_code'];

        // Normalize values
        $codAvailable     = strtoupper(trim($postalCodeData['cod'] ?? 'N')) === 'Y';
        $prePaidAvailable = strtoupper(trim($postalCodeData['pre_paid'] ?? 'N')) === 'Y';

        if ($codAvailable || $prePaidAvailable) {
            return response()->json([
                'success' => true,
                'deliveryAvailable' => true,
                'message' => '✅ Delivery is available for this pincode.'
            ]);
        } else {
            return response()->json([
                'success' => true,
                'deliveryAvailable' => false,
                'message' => '❌ Delivery is not available for this pincode.'
            ]);
        }
    }

    return response()->json([
        'success' => false,
        'message' => 'Invalid pincode or service unavailable.'
    ]);
}

}
