<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

class DeliveryService
{
    protected $apiToken = "1ebdc31a2df84671f2e2fc852e11b3d80d342a88"; 
    protected $endpoint = "https://track.delhivery.com/api/cmu/create.json";

    public function sendOrder(Order $order)
    {
        $responseData = null;

        foreach ($order->items as $item) {
            $product = $item->product; // relation
            $size    = $item->size;    // relation

            $shipment = [
                'shipments' => [[
                    'name'         => $order->shipping_data['first_name'].' '.$order->shipping_data['last_name'],
                    'add'          => $order->shipping_data['address1'] ?? '',
                    'pin'          => $order->shipping_data['postal'] ?? '',
                    'city'         => $order->shipping_data['city'] ?? '',
                    'phone'        => $order->shipping_data['phone'] ?? '',
                    'order'        => $order->order_number,
                   'payment_mode' => 'Prepaid',
                        'cod_amount' => '0',
                    'quantity'     => $item->quantity,
                      'shipping_mode' => 'Surface',
                    'products_desc'=> $product->name,
                    'order_date'   => now()->format('Y-m-d'),
                    'total_amount' => $item->total,
                    'shipment_length'=>15.0,
                    'shipment_width'=>15.0,
                    'shipment_height'=>12.0,
                    'weight'       => 2000,
                ]],
                  "pickup_location" => [
                "name"     => "ASTARA STOCK ROOM",
                "add"      => "HIG-157, 5TH ROAD, KPHB PHASE-1, KUKATPALLY, HYDERABAD, 500085",
                "city"     => "Hyderabad",
                "pin_code" => "500085",
                "country"  => "IN",
                "phone"    => "7386892999",
            ]
            ];

            $jsonData   = json_encode($shipment);
            $postFields = 'format=json&data=' . urlencode($jsonData);

            $response = Http::withHeaders([
                'Content-Type'  => 'application/x-www-form-urlencoded',
                'Authorization' => 'Token ' . $this->apiToken,
            ])->withBody($postFields, 'application/x-www-form-urlencoded')
              ->post($this->endpoint);

            $responseData = $response->body();
        }

        return $responseData;
    }
}
