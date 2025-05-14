# Faspay Integration Guide

This document provides guidance on setting up and testing the Faspay payment gateway integration, with a focus on ensuring payment callbacks are properly received and processed.

## Callback URL Configuration

For the payment notification system to work correctly, you must register the following callback URLs in your Faspay merchant dashboard:

```
https://bukaimei.com/payment/callback
https://bukaimei.com/payment/notif
```

Both URLs point to the same handler in our system, but Faspay may require both to be configured for different notification purposes.

## Faspay Request & Response Format

### Transaction Request Format (to Faspay)

```json
{
  "request": "Request Payment",
  "merchant_id": "36237",
  "merchant": "Registrasi IMEI",
  "bill_no": "IMEI-00000008-1745377620",
  "bill_date": "2025-04-23 10:12:08",
  "bill_expired": "2025-04-24 10:12:08",
  "bill_desc": "Registrasi IMEI 1231231231231231",
  "bill_currency": "IDR",
  "bill_gross": "300000.00",
  "bill_miscfee": "0",
  "bill_total": "300000.00",
  "cust_no": "9",
  "cust_name": "John Doe",
  "payment_channel": "402",
  "pay_type": "1",
  "terminal": "10",
  "signature": "5b5cfaca44add2e7328879f74306a610",
  "item": [
    {
      "product": "Registrasi IMEI",
      "qty": "1",
      "amount": "300000.00",
      "payment_plan": "01",
      "merchant_id": "36237",
      "tenor": "00"
    }
  ],
  "reserve1": "6281234567890",
  "reserve2": "1231231231231231"
}
```

### Payment Notification Format (from Faspay)

```json
{
  "request": "Payment Notification",
  "trx_id": "3183540500001172",
  "merchant_id": "36237",
  "merchant": "Registrasi IMEI",
  "bill_no": "IMEI-00000008-1745377620",
  "payment_reff": "null",
  "payment_date": "2025-04-23 15:46:35",
  "payment_status_code": "2",
  "payment_status_desc": "Payment Success",
  "bill_total": "300000.00",
  "payment_total": "300000.00",
  "payment_channel_uid": "402",
  "payment_channel": "BCA Virtual Account",
  "signature": "075c4983ba9883d41e1b3eab0de580dfc73d875b"
}
```

### Expected Response to Payment Notification (our system to Faspay)

```json
{
  "response": "Payment Notification",
  "trx_id": "3183540500001172",
  "merchant_id": "36237",
  "merchant": "Registrasi IMEI",
  "bill_no": "IMEI-00000008-1745377620",
  "response_code": "00",
  "response_desc": "Success",
  "response_date": "2025-04-23 16:53:10"
}
```

## Testing Payment Callbacks

There are two ways to test if your system can properly receive and process Faspay payment notifications:

### 1. Using the Test Command

Run the following Artisan command:

```bash
php artisan faspay:test-callback IMEI-00000008-1745377620
```

Replace `IMEI-00000008-1745377620` with an actual order ID from your system.

This command will:
- Find the transaction with the specified order ID
- Create a simulated Faspay payment notification
- Send it to your callback endpoint
- Check if the transaction and IMEI statuses were updated

### 2. Using the Web Test Endpoint

Visit the following URL in your browser:

```
https://your-domain.com/test-faspay-callback/IMEI-00000008-1745377620
```

Replace `your-domain.com` with your actual domain and `IMEI-00000008-1745377620` with a valid order ID.

This will display a JSON response with details about the test results.

## Debugging Callback Issues

If payment notifications are not being processed correctly, check the following:

1. **Verify Callback URL Registration**: Make sure the correct URLs are registered in your Faspay merchant dashboard.

2. **Check Logs**: Review the Laravel logs for callback-related entries:
   ```bash
   tail -f storage/logs/laravel.log | grep "Faspay callback"
   ```

3. **Server Configuration**: Ensure your server allows incoming POST requests from Faspay IP addresses.

4. **Firewall Settings**: Check if your firewall is blocking incoming requests from Faspay.

5. **SSL Configuration**: If using HTTPS, verify your SSL certificate is valid.

## Payment Status Codes

Faspay uses the following payment status codes:

- `1`: Pending
- `2`: Success/Settlement
- `3`: Failed/Canceled
- `4`: Reversed

## Common Issues

1. **Parameter Naming**: Faspay is strict with parameter names. Use `bill_miscfee` instead of `bill_misc_fee`.

2. **Transaction Not Found**: Ensure the `bill_no` sent by Faspay exactly matches your `order_id` or `faspay_bill_no`.

3. **Missing Parameters**: Faspay callbacks require specific parameters as shown in the example above.

4. **Network Issues**: Make sure your server can receive incoming connections from Faspay's servers.

5. **Signature Verification**: Faspay uses signatures to secure communications. Ensure you calculate and verify them correctly.

For further assistance, contact technical support. 