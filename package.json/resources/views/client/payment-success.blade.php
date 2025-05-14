@extends('client.layouts.app')

@section('title', 'Pembayaran Berhasil')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8 text-center">
        <div class="card shadow-lg">
            <div class="card-body p-5">
                <div class="mb-4">
                    <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
                </div>
                <h2 class="mb-3">Pembayaran Berhasil!</h2>
                <p class="mb-4">Terima kasih telah melakukan pembayaran. Tim kami akan segera memproses registrasi IMEI Anda.</p>
                <p class="mb-2">Anda akan dialihkan ke halaman utama dalam <span id="countdown">5</span> detik...</p>
                <div class="progress mb-4">
                    <div id="progress-bar" class="progress-bar bg-success" role="progressbar" style="width: 0%"></div>
                </div>
                <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-redirect to home page after countdown
    document.addEventListener('DOMContentLoaded', function() {
        let secondsLeft = 5;
        const countdownEl = document.getElementById('countdown');
        const progressBar = document.getElementById('progress-bar');
        
        const interval = setInterval(function() {
            secondsLeft--;
            countdownEl.textContent = secondsLeft;
            progressBar.style.width = ((5 - secondsLeft) / 5 * 100) + '%';
            
            if (secondsLeft <= 0) {
                clearInterval(interval);
                window.location.href = '{{ route("home") }}';
            }
        }, 1000);
    });

    // Store IMEI in session storage for later retrieval on home page
    @if(session('last_paid_imei'))
    localStorage.setItem('last_paid_imei', '{{ session("last_paid_imei") }}');
    @endif
</script>
@endpush 