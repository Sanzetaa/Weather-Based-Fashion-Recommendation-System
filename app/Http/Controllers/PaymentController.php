<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function esewaPay(Order $order)
    {
        // Check if order belongs to user
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // eSewa v2 Parameters
        // Using whole numbers (integers) as strings is often more stable in eSewa Sandbox
        $total_amount = number_format($order->total, 2, '.', '');
        $amount = $total_amount;
        $tax_amount = "0";
        $product_service_charge = "0";
        $product_delivery_charge = "0";
        
        $transaction_uuid = 'ORD-' . $order->id . '-' . time();
        $product_code = 'EPAYTEST';
        $secret_key = '8gBm/:&EnhH.1/q';
        
        $success_url = route('payment.esewa.success');
        $failure_url = route('payment.esewa.failure');

        $signed_field_names = "total_amount,transaction_uuid,product_code";
        
        // Generate Signature: ensure EXACT match with form values
        // Format: total_amount=100,transaction_uuid=ORD-1,product_code=EPAYTEST
        $signature_string = "total_amount={$total_amount},transaction_uuid={$transaction_uuid},product_code={$product_code}";
        $signature = base64_encode(hash_hmac('sha256', $signature_string, $secret_key, true));

        // Detailed logging before redirect
        \Log::info('eSewa v2 Payment Initiated', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'total_amount' => $total_amount,
            'transaction_uuid' => $transaction_uuid,
            'signature_string' => $signature_string,
            'signature' => $signature,
            'success_url' => $success_url
        ]);

        return view('payment.esewa-form', compact(
            'amount', 'tax_amount', 'total_amount', 'transaction_uuid', 
            'product_code', 'product_service_charge', 'product_delivery_charge',
            'success_url', 'failure_url', 'signed_field_names', 'signature'
        ));
    }

    public function esewaSuccess(Request $request)
    {
        // eSewa v2 sends a 'data' parameter (base64 encoded JSON)
        $data = $request->query('data');

        \Log::info('eSewa v2 Success Callback Received', ['data' => $data]);

        if ($data) {
            $decodedData = json_decode(base64_decode($data), true);
            \Log::info('eSewa v2 Decoded Data', ['decoded' => $decodedData]);
            
            if ($decodedData && isset($decodedData['status']) && $decodedData['status'] === 'COMPLETE') {
                $transaction_uuid = $decodedData['transaction_uuid'];
                $parts = explode('-', $transaction_uuid);
                // format: ORD-ID-TIME
                $orderId = $parts[1];
                
                $order = Order::find($orderId);
                if ($order) {
                    $order->update(['status' => 'paid']);
                    return view('payment.esewa-success', compact('order'))->with('refId', $decodedData['transaction_code']);
                }
            }
        }
        
        return redirect()->route('home')->with('error', 'Payment verification failed or was cancelled.');
    }

    public function esewaFailure(Request $request)
    {
        $data = $request->query('data');
        if ($data) {
            $decodedData = json_decode(base64_decode($data), true);
            if ($decodedData) {
                $transaction_uuid = $decodedData['transaction_uuid'] ?? null;
                if ($transaction_uuid) {
                    $parts = explode('-', $transaction_uuid);
                    // format: ORD-ID-TIME
                    $orderId = $parts[1];
                    
                    $order = Order::find($orderId);
                    if ($order) {
                        $order->update(['status' => 'failed']);
                    }
                }
            }
        }
        return view('payment.esewa-failure');
    }
}
