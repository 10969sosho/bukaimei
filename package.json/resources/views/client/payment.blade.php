@extends('layouts.app')

//payment.blade.php

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Pembayaran Registrasi IMEI</div>

                <div class="card-body">
                    <h5>Detail Registrasi:</h5>
                    <p>IMEI: {{ $registration->imei_number }}</p>
                    <p>Nama: {{ $registration->name }}</p>
                    <p>WhatsApp: {{ $registration->whatsapp }}</p>
                    <p>Total Pembayaran: Rp {{ number_format($registration->price, 0, ',', '.') }}</p>

                    <button id="pay-button" class="btn btn-primary">Bayar Sekarang</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tambahkan Midtrans JS -->

<script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    document.getElementById('pay-button').onclick = function() {
        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                window.location.href = '{{ route("payment.finish") }}';
            },
            onPending: function(result) {
                window.location.href = '{{ route("payment.unfinish") }}';
            },
            onError: function(result) {
                window.location.href = '{{ route("payment.error") }}';
            },
            onClose: function() {
                alert('Anda menutup popup pembayaran sebelum menyelesaikan pembayaran');
            }
        });
    };
</script>
@endsection