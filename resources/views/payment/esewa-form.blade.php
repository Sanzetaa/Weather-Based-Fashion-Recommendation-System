<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connecting to eSewa | Weather Fashion</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8fafc; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .loader-container { text-align: center; background: white; padding: 3rem; border-radius: 1rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05); max-width: 400px; width: 90%; }
        .spinner { border: 4px solid #f3f3f3; border-top: 4px solid #10b981; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 0 auto 1.5rem; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        h2 { color: #1e293b; margin-bottom: 0.5rem; font-size: 1.25rem; }
        p { color: #64748b; font-size: 0.9rem; margin-bottom: 2rem; }
        .btn-manual { background-color: #10b981; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; transition: background 0.2s; }
        .btn-manual:hover { background-color: #059669; }
    </style>
</head>
<body>
    <div class="loader-container">
        <div class="spinner"></div>
        <h2>Securely connecting to eSewa</h2>
        <p>Please do not refresh the page or close this window.</p>
        
        <form id="esewa-form" action="https://rc-epay.esewa.com.np/api/epay/main/v2/form" method="POST">
            <input type="hidden" name="amount" value="{{ $amount }}">
            <input type="hidden" name="tax_amount" value="{{ $tax_amount }}">
            <input type="hidden" name="total_amount" value="{{ $total_amount }}">
            <input type="hidden" name="transaction_uuid" value="{{ $transaction_uuid }}">
            <input type="hidden" name="product_code" value="{{ $product_code }}">
            <input type="hidden" name="product_service_charge" value="{{ $product_service_charge }}">
            <input type="hidden" name="product_delivery_charge" value="{{ $product_delivery_charge }}">
            <input type="hidden" name="success_url" value="{{ $success_url }}">
            <input type="hidden" name="failure_url" value="{{ $failure_url }}">
            <input type="hidden" name="signed_field_names" value="{{ $signed_field_names }}">
            <input type="hidden" name="signature" value="{{ $signature }}">
            
            <noscript>
                <p>JavaScript is disabled. Please click the button below to continue.</p>
                <button type="submit" class="btn-manual">Continue to eSewa</button>
            </noscript>
            
            <button type="submit" id="manual-btn" class="btn-manual" style="display: none;">Click here if not redirected</button>
        </form>
    </div>

    <script>
        window.onload = function() {
            console.log("eSewa redirection initiated...");
            
            // Log parameters for debugging (visible in browser console)
            const formData = new FormData(document.getElementById('esewa-form'));
            const params = {};
            formData.forEach((value, key) => { params[key] = value; });
            console.log("eSewa Parameters:", params);

            // Delay the auto-submit by 1.5 seconds to ensure clean browser state
            setTimeout(function() {
                console.log("Submitting form now...");
                document.getElementById('esewa-form').submit();
            }, 1500);

            // Show manual button fallback after 4 seconds
            setTimeout(function() {
                document.getElementById('manual-btn').style.display = 'inline-block';
            }, 4000);
        };
    </script>
</body>
</html>
