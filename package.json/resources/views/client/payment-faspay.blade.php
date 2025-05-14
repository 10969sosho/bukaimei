@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">Pembayaran Virtual Account Faspay</div>

                <div class="card-body">
                    @if(isset($errorMessage))
                        <div class="alert alert-warning">
                            <strong>Perhatian!</strong> {{ $errorMessage }}
                        </div>
                    @endif
                    
                    @if($registration->status == 'paid' || $transaction->status == 'paid')
                        <div class="alert alert-success">
                            <strong>Status Pembayaran:</strong> Pembayaran Berhasil
                            <p class="mt-2">Terimakasih, pembayaran Anda telah kami terima. IMEI Anda akan segera diproses.</p>
                            <div class="mt-3 text-center">
                                <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
                            </div>
                        </div>
                        
                        <script>
                            // Redirect to home after 5 seconds
                            setTimeout(function() {
                                window.location.href = "{{ route('home') }}";
                            }, 5000);
                        </script>
                    @else
                        <div class="alert alert-info">
                            <strong>Status Pembayaran:</strong> Menunggu Pembayaran
                        </div>

                        <h5 class="mb-4">Detail Registrasi IMEI</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th>Nomor IMEI</th>
                                <td>{{ $registration->imei_number }}</td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td>{{ $registration->name }}</td>
                            </tr>
                            <tr>
                                <th>WhatsApp</th>
                                <td>{{ $registration->whatsapp }}</td>
                            </tr>
                            <tr>
                                <th>Total Biaya</th>
                                <td>Rp {{ number_format($registration->price, 0, ',', '.') }}</td>
                            </tr>
                        </table>

                        <h5 class="mt-4 mb-3">Informasi Pembayaran</h5>
                        
                        @if((isset($transaction->payment_data) && $transaction->payment_data) || isset($responseData))
                            @php
                                $paymentData = isset($responseData) ? $responseData : json_decode($transaction->payment_data, true);
                            @endphp
                            
                            <div class="card mb-4">
                                <div class="card-body text-center">
                                    @if(isset($paymentData['payment_channel']) && $paymentData['payment_channel'] == '402')
                                        <h3>BCA Virtual Account</h3>
                                    @elseif(isset($paymentData['payment_channel']) && $paymentData['payment_channel'] == '801')
                                        <h3>BNI Virtual Account</h3>
                                    @elseif(isset($paymentData['payment_channel']) && $paymentData['payment_channel'] == '802')
                                        <h3>BRI Virtual Account</h3>
                                    @elseif(isset($paymentData['payment_channel']) && $paymentData['payment_channel'] == '800')
                                        <h3>Mandiri Virtual Account</h3>
                                    @elseif(isset($paymentData['payment_channel']) && $paymentData['payment_channel'] == '804')
                                        <h3>Permata Virtual Account</h3>
                                    @else
                                        <h3>Virtual Account</h3>
                                    @endif
                                    
                                    @if(isset($paymentData['bill_link']))
                                        <div class="mb-3">
                                            <a href="{{ $paymentData['bill_link'] }}" target="_blank" class="btn btn-primary">
                                                Lihat Detail Pembayaran
                                            </a>
                                        </div>
                                    @endif
                                    
                                    <h4 class="mt-3 mb-3">Nomor Virtual Account</h4>
                                    <div class="bg-light p-3 rounded mb-3">
                                        <h3 class="text-primary">{{ $paymentData['bill_no'] ?? $transaction->order_id }}</h3>
                                        @if(isset($paymentData['va_number']))
                                            <p>(VA Number: {{ $paymentData['va_number'] }})</p>
                                        @endif
                                    </div>
                                    
                                    <h4 class="mt-3 mb-3">Total Bayar</h4>
                                    <div class="bg-light p-3 rounded mb-3">
                                        <h3 class="text-primary">Rp {{ number_format($registration->price, 0, ',', '.') }}</h3>
                                    </div>
                                    
                                    @if(isset($paymentData['expired_date']) || isset($paymentData['bill_expired']))
                                        <p class="text-danger">Bayar sebelum: {{ 
                                            \Carbon\Carbon::parse($paymentData['expired_date'] ?? $paymentData['bill_expired'])->format('d M Y H:i') 
                                        }}</p>
                                    @else
                                        <p class="text-danger">Bayar sebelum: {{ \Carbon\Carbon::now()->addDay()->format('d M Y H:i') }}</p>
                                    @endif

                                    <div class="mt-4">
                                        <div class="alert alert-success">
                                            Pembayaran melalui virtual account Faspay akan diproses secara otomatis oleh sistem.
                                            @if(isset($errorMessage))
                                                <div class="mt-2 small text-danger">
                                                    <strong>Catatan:</strong> Data yang ditampilkan adalah data simulasi untuk pengujian.
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <h5>Terjadi kesalahan dalam memuat informasi pembayaran</h5>
                                <p>Silakan coba salah satu opsi berikut:</p>
                                <ul>
                                    <li>Refresh halaman ini</li>
                                    <li>Coba kembali beberapa saat lagi</li>
                                    <li>Hubungi administrator jika masalah berlanjut</li>
                                </ul>
                                <div class="mt-3">
                                    <a href="{{ route('payment.select', ['id' => $registration->id]) }}" class="btn btn-primary">
                                        <i class="fas fa-sync me-2"></i>Coba Lagi
                                    </a>
                                </div>
                            </div>
                        @endif

                        <div class="card mt-4">
                            <div class="card-header">Cara Pembayaran</div>
                            <div class="card-body">
                                <h6>Melalui ATM</h6>
                                <ol class="pl-3">
                                    <li>Masukkan kartu ATM dan PIN Anda</li>
                                    <li>Pilih menu "Transaksi Lainnya" &gt; "Transfer" &gt; "Virtual Account"</li>
                                    <li>Masukkan nomor Virtual Account yang tertera di atas</li>
                                    <li>Konfirmasi detail pembayaran</li>
                                    <li>Pembayaran selesai</li>
                                </ol>

                                <h6 class="mt-3">Melalui Mobile Banking</h6>
                                <ol class="pl-3">
                                    <li>Login ke aplikasi mobile banking</li>
                                    <li>Pilih menu "Transfer" &gt; "Virtual Account"</li>
                                    <li>Masukkan nomor Virtual Account yang tertera di atas</li>
                                    <li>Konfirmasi detail pembayaran</li>
                                    <li>Masukkan PIN atau password</li>
                                    <li>Pembayaran selesai</li>
                                </ol>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('home') }}" class="btn btn-secondary">Kembali ke Beranda</a>
                            <a href="{{ route('payment.select', ['id' => $registration->id]) }}" class="btn btn-primary">
                                <i class="fas fa-sync me-2"></i>Refresh
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Only auto refresh if payment is not completed
    @if($registration->status != 'paid' && $transaction->status != 'paid')
    // Auto refresh page every 30 seconds to check for payment updates
    setTimeout(function() {
        window.location.reload();
    }, 30000);
    @endif
</script>
@endsection 