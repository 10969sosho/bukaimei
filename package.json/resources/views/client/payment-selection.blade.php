@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-primary text-white">Pilih Metode Pembayaran</div>

                <div class="card-body">
                    <h5 class="mb-4">Detail Registrasi IMEI</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Nomor IMEI</th>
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

                    <h5 class="mt-4 mb-3">Pilih Metode Pembayaran</h5>
                    
                    <form action="{{ route('payment.page', ['id' => $registration->id]) }}" method="get">
                        <!-- Payment Method Tabs -->
                        <ul class="nav nav-tabs mb-4" id="paymentTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="va-tab" data-bs-toggle="tab" data-bs-target="#va-content" type="button" role="tab" aria-controls="va-content" aria-selected="true">
                                    Virtual Account
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="ewallet-tab" data-bs-toggle="tab" data-bs-target="#ewallet-content" type="button" role="tab" aria-controls="ewallet-content" aria-selected="false">
                                    E-Wallet
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="retail-tab" data-bs-toggle="tab" data-bs-target="#retail-content" type="button" role="tab" aria-controls="retail-content" aria-selected="false">
                                    Retail Outlet
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="online-tab" data-bs-toggle="tab" data-bs-target="#online-content" type="button" role="tab" aria-controls="online-content" aria-selected="false">
                                    Internet Banking
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="paylater-tab" data-bs-toggle="tab" data-bs-target="#paylater-content" type="button" role="tab" aria-controls="paylater-content" aria-selected="false">
                                    Pay Later
                                </button>
                            </li>
                        </ul>
                        
                        <!-- Tab Content -->
                        <div class="tab-content" id="paymentTabContent">
                            <!-- Virtual Account Tab -->
                            <div class="tab-pane fade show active" id="va-content" role="tabpanel" aria-labelledby="va-tab">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('bca_va', '702')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/bca.png') }}" alt="BCA" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>BCA Virtual Account</h5>
                                                    <input type="radio" name="payment_channel" value="702" id="bca_va" class="payment-radio" checked>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('bni_va', '801')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/bni.png') }}" alt="BNI" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>BNI Virtual Account</h5>
                                                    <input type="radio" name="payment_channel" value="801" id="bni_va" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('bri_va', '800')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/bri.png') }}" alt="BRI" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>BRI Virtual Account</h5>
                                                    <input type="radio" name="payment_channel" value="800" id="bri_va" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('mandiri_va', '802')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/mandiri.png') }}" alt="Mandiri" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>Mandiri Virtual Account</h5>
                                                    <input type="radio" name="payment_channel" value="802" id="mandiri_va" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('permata_va', '402')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/permata.png') }}" alt="Permata" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>Permata Virtual Account</h5>
                                                    <input type="radio" name="payment_channel" value="402" id="permata_va" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('cimb_va', '825')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/cimb.png') }}" alt="CIMB" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>CIMB Virtual Account</h5>
                                                    <input type="radio" name="payment_channel" value="825" id="cimb_va" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('btn_va', '837')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/btn.png') }}" alt="BTN" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>BTN Virtual Account</h5>
                                                    <input type="radio" name="payment_channel" value="837" id="btn_va" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('bsi_va', '723')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/bsi.png') }}" alt="BSI" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>BSI Virtual Account</h5>
                                                    <input type="radio" name="payment_channel" value="723" id="bsi_va" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- E-Wallet Tab -->
                            <div class="tab-pane fade" id="ewallet-content" role="tabpanel" aria-labelledby="ewallet-tab">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('ovo', '812')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/ovo.png') }}" alt="OVO" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>OVO</h5>
                                                    <input type="radio" name="payment_channel" value="812" id="ovo" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('dana', '819')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/dana.png') }}" alt="DANA" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>DANA</h5>
                                                    <input type="radio" name="payment_channel" value="819" id="dana" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('linkaja', '302')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/linkaja.png') }}" alt="LinkAja" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>LinkAja</h5>
                                                    <input type="radio" name="payment_channel" value="302" id="linkaja" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('linkaja_app', '716')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/linkaja.png') }}" alt="LinkAja App" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>LinkAja App</h5>
                                                    <input type="radio" name="payment_channel" value="716" id="linkaja_app" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('shopeepay_qris', '711')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/shopeepay.png') }}" alt="ShopeePay QRIS" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>ShopeePay QRIS</h5>
                                                    <input type="radio" name="payment_channel" value="711" id="shopeepay_qris" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('shopeepay_app', '713')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/shopeepay.png') }}" alt="ShopeePay App" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>ShopeePay App</h5>
                                                    <input type="radio" name="payment_channel" value="713" id="shopeepay_app" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Retail Outlet Tab -->
                            <div class="tab-pane fade" id="retail-content" role="tabpanel" aria-labelledby="retail-tab">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('indomaret', '706')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/indomaret.png') }}" alt="Indomaret" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>Indomaret</h5>
                                                    <input type="radio" name="payment_channel" value="706" id="indomaret" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('alfagroup', '707')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/alfamart.png') }}" alt="Alfamart" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>Alfamart</h5>
                                                    <input type="radio" name="payment_channel" value="707" id="alfagroup" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Internet Banking Tab -->
                            <div class="tab-pane fade" id="online-content" role="tabpanel" aria-labelledby="online-tab">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('klikbca', '404')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/klikbca.png') }}" alt="KlikBCA" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>KlikBCA</h5>
                                                    <input type="radio" name="payment_channel" value="404" id="klikbca" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('bca_klikpay', '405')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/bca_klikpay.png') }}" alt="BCA KlikPay" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>BCA KlikPay</h5>
                                                    <input type="radio" name="payment_channel" value="405" id="bca_klikpay" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('bri_epay', '401')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/bri_epay.png') }}" alt="BRI ePay" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>BRI e-Pay</h5>
                                                    <input type="radio" name="payment_channel" value="401" id="bri_epay" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('octo_clicks', '700')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/octo_clicks.png') }}" alt="OctoClicks" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>OctoClicks</h5>
                                                    <input type="radio" name="payment_channel" value="700" id="octo_clicks" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('danamon_online', '701')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/danamon.png') }}" alt="Danamon Online" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>Danamon Online</h5>
                                                    <input type="radio" name="payment_channel" value="701" id="danamon_online" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Pay Later Tab -->
                            <div class="tab-pane fade" id="paylater-content" role="tabpanel" aria-labelledby="paylater-tab">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('kredivo', '709')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/kredivo.png') }}" alt="Kredivo" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>Kredivo</h5>
                                                    <input type="radio" name="payment_channel" value="709" id="kredivo" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('akulaku', '807')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/akulaku.png') }}" alt="Akulaku" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>Akulaku</h5>
                                                    <input type="radio" name="payment_channel" value="807" id="akulaku" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <div class="payment-card" onclick="selectPayment('indodana', '820')">
                                            <div class="card h-100">
                                                <div class="card-body text-center">
                                                    <img src="{{ asset('img/payment/indodana.png') }}" alt="Indodana" class="img-fluid payment-logo mb-2" style="max-height: 50px;">
                                                    <h5>Indodana</h5>
                                                    <input type="radio" name="payment_channel" value="820" id="indodana" class="payment-radio">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="{{ route('home') }}" class="btn btn-secondary">Kembali ke Beranda</a>
                            <button type="submit" class="btn btn-primary">Lanjutkan Pembayaran</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .payment-radio {
        width: 20px;
        height: 20px;
        margin-top: 10px;
    }
    
    .payment-logo {
        max-height: 40px;
        margin-top: 10px;
    }
    
    .payment-card {
        cursor: pointer;
    }
    
    .payment-card .card {
        transition: all 0.3s ease;
    }
    
    .payment-card .card:hover {
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        transform: translateY(-5px);
    }
    
    .payment-card.selected .card {
        border: 2px solid #007bff;
        background-color: #f8f9fa;
    }
    
    .nav-tabs .nav-link {
        color: #495057;
    }
    
    .nav-tabs .nav-link.active {
        color: #007bff;
        font-weight: bold;
    }
</style>
@endsection

@section('scripts')
<script>
    function selectPayment(id, value) {
        // Remove selected class from all cards
        document.querySelectorAll('.payment-card').forEach(card => {
            card.classList.remove('selected');
        });
        
        // Add selected class to clicked card
        const clickedCard = document.querySelector(`.payment-card [id="${id}"]`).closest('.payment-card');
        clickedCard.classList.add('selected');
        
        // Check the radio button
        document.getElementById(id).checked = true;
    }
    
    // Tab change handler - select first option in each tab
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize with first bank option selected
        selectPayment('bca_va', '702');
        
        // Handle tab switching
        const vaTab = document.getElementById('va-tab');
        const ewalletTab = document.getElementById('ewallet-tab');
        const retailTab = document.getElementById('retail-tab');
        const onlineTab = document.getElementById('online-tab');
        const paylaterTab = document.getElementById('paylater-tab');
        
        vaTab.addEventListener('click', function() {
            setTimeout(() => selectPayment('bca_va', '702'), 100);
        });
        
        ewalletTab.addEventListener('click', function() {
            setTimeout(() => selectPayment('ovo', '812'), 100);
        });
        
        retailTab.addEventListener('click', function() {
            setTimeout(() => selectPayment('indomaret', '706'), 100);
        });
        
        onlineTab.addEventListener('click', function() {
            setTimeout(() => selectPayment('klikbca', '404'), 100);
        });
        
        paylaterTab.addEventListener('click', function() {
            setTimeout(() => selectPayment('kredivo', '709'), 100);
        });
    });
</script>
@endsection 