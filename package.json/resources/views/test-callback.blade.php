<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Faspay Callback Test</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f8f9fc;
        }
        .header {
            background-color: #4e73df;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .instructions {
            max-width: 800px;
            margin: 20px auto;
            padding: 15px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .instructions h2 {
            color: #4e73df;
            margin-top: 0;
        }
        .instructions ol {
            padding-left: 20px;
        }
        .instructions li {
            margin-bottom: 10px;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: center;
            position: fixed;
            bottom: 0;
            width: 100%;
            border-top: 1px solid #e3e6f0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Faspay Callback Testing Tool</h1>
        <p>Test payment status changes from unpaid to paid</p>
    </div>
    
    <div class="instructions">
        <h2>How to Use This Tool</h2>
        <ol>
            <li>Enter your bill number (from your transaction, usually starts with "IMEI-")</li>
            <li>Leave the Transaction ID field empty if you want a random ID, or enter a specific one</li>
            <li>Enter the amount (e.g., 300000 for Rp 300,000)</li>
            <li>Click "Simulate Payment Success" to send a fake payment notification to your system</li>
            <li>After successful simulation, your transaction status should change from "unpaid" to "paid"</li>
            <li>Click "Check IMEI Status" to verify the status has been updated</li>
        </ol>
        <p><strong>Note:</strong> This tool is for testing only. It simulates a callback from Faspay without requiring an actual payment.</p>
    </div>
    
    <!-- The JS will create its own container here -->
    
    <div class="footer">
        <p>&copy; 2023 Buka IMEI - For testing purposes only</p>
    </div>

    <script src="{{ asset('js/test-faspay-success.js') }}"></script>
</body>
</html> 