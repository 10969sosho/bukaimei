@extends('client.layouts.app')

@section('title', 'Cek Status IMEI')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        
        <!-- Alert Messages -->
        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
         
        <!-- Header Section -->
        <div class="text-center mb-5" data-aos="fade-down">
            <h1 class="display-6 fw-bold mb-3">Cek Status IMEI</h1>
            <p class="lead opacity-75">Aktifkan sinyal perangkat Anda melalui website resmi kami</p>
        </div>


        <!-- Main Card -->
        <div class="card shadow-lg" data-aos="fade-up">
            <div class="card-header py-4">
                <h5 class="card-title mb-0">
                    <i class="fas fa-mobile-alt me-2"></i>
                    Masukkan Nomor IMEI
                </h5>
            </div>
            <div class="card-body p-4">
                <form id="checkImeiForm">
                    <div class="mb-4">
                        <label for="imei" class="form-label">Nomor IMEI</label>
                        <input type="text" 
                               class="form-control"
                               id="imei" 
                               name="imei" 
                               placeholder="Masukkan 15-16 digit IMEI"
                               value="{{ session('last_paid_imei') ?? session('registered_imei') ?? '' }}"
                               required 
                               minlength="15" 
                               maxlength="16"
                               pattern="[0-9]+"
                               oninput="this.value = this.value.replace(/[^0-9]/g, ''); if(this.value.length > 16) this.value = this.value.slice(0, 16);">
                        <div class="form-text mt-2">
                            <i class="fas fa-info-circle me-1"></i>
                            Masukkan nomor IMEI perangkat Anda
                        </div>
                        <div id="imeiError" class="invalid-feedback" style="display: none;">
                            Nomor IMEI harus terdiri dari 15-16 digit
                        </div>
                    </div>
                   <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill" id="submitBtn">
                        <i class="fas fa-search me-2"></i>
                        Cek Status IMEI
                    </button>
                </form>

                <div id="result" class="mt-4" style="display: none;"></div>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="row mt-5">
            <div class="col-md-4 mb-3" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center">
                    <i class="fas fa-shield-alt fa-2x mb-3"></i>
                    <h6>Aman & Terpercaya</h6>
                </div>
            </div>
            <div class="col-md-4 mb-3" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center">
                    <i class="fas fa-bolt fa-2x mb-3"></i>
                    <h6>Proses Cepat</h6>
                </div>
            </div>
            <div class="col-md-4 mb-3" data-aos="fade-up" data-aos-delay="300">
                <div class="text-center">
                    <i class="fas fa-clock fa-2x mb-3"></i>
                    <h6>24/7 Aktif</h6>
                </div>
            </div>
        </div>
        
       
            
            <!-- Logo Section -->
           
        </div>
        
         <!-- Tambahkan di bawah div class="row mt-5" pada kode Anda -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="row">
                <!-- Card 1 -->
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card h-100 shadow-sm border-0 rounded-lg">
                        <div class="text-center p-4">
                             <br>
                                
                            <img src="img/foto1.svg" alt="Dial IMEI" class="img-fluid mb-4" style="max-height: 180px;">
                            
                                 <br>
                             
                            <div class="d-flex align-items-center justify-content-center mb-3">
                               
                                
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                                    <span class="text-white fw-bold">1</span>
                                </div>
                                <h5 class="mb-0 fw-bold text-primary">Dial <span class="text-white">*#06#</span></h5>
                            </div>
                            <p class="text-white">untuk melihat nomor IMEI perangkat Anda</p>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card h-100 shadow-sm border-0 rounded-lg">
                        <div class="text-center p-4">
                            <img src="img/foto2.svg" alt="Enter IMEI" class="img-fluid mb-4" style="max-height: 180px;">
                            <div class="d-flex align-items-center justify-content-center mb-3">
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                                    <span class="text-white fw-bold">2</span>
                                </div>
                                <h5 class="mb-0 fw-bold text-primary">Enter IMEI</h5>
                            </div>
                            <p class="text-white">ke kolom isian di atas dan klik Check IMEI</p>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <!-- Card 3 -->
<div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
    <div class="card h-100 shadow-sm border-0 rounded-lg">
        <div class="text-center p-4">
            <img src="img/foto3.svg" alt="Get Information" class="img-fluid mb-4" style="max-height: 180px;">
            <div class="d-flex align-items-center justify-content-center mb-3">
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                    <span class="text-white fw-bold">3</span>
                </div>
                <h5 class="mb-0 fw-bold text-primary">Unlock Your Signal</h5>
            </div>
            <p class="text-white">aktifkan sinyal anda melalui website resmi kami</p>
        </div>
    </div>
</div>

            </div>
    </div>
</div>

<!-- CSS tambahan jika diperlukan -->
<style>
    .card {
        transition: all 0.3s ease;
        overflow: hidden;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .rounded-circle {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Tombol lebih konsisten pada semua perangkat */
    .ios-friendly-btn {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        opacity: 1 !important;
        display: inline-block;
        font-weight: 500;
    }
    
    /* Countdown timer styling */
    .ios-countdown-container {
        padding: 10px;
        border-radius: 8px;
    }
    
    .ios-counter-box {
        min-width: 45px;
        text-align: center;
        background-color: #343a40 !important;
        border-radius: 4px;
    }
    
    .ios-counter-text {
        color: #fff !important;
        font-weight: bold;
        opacity: 1 !important;
        font-size: 1.5rem;
    }
    
    .ios-counter-label {
        font-size: 0.75rem;
        font-weight: 500;
        opacity: 0.9;
    }
    
    /* Fix untuk iPhone dan perangkat iOS */
    @supports (-webkit-touch-callout: none) {
        /* Khusus mengubah warna teks putih di dalam alert */
        .alert .text-white,
        .alert [class*="bg-"] .text-white,
        .alert .bg-primary .fw-bold,
        .card p.text-white, 
        .card .text-white,
        .card h5.text-primary {
            color: #212529 !important;
            opacity: 1 !important;
        }
        
        /* Khusus untuk countdown timer */
        .ios-counter-text, 
        #days, #hours, #minutes, #seconds {
            color: #fff !important;
            background-color: #343a40 !important;
            opacity: 1 !important;
        }
        
        .ios-counter-box {
            background-color: #343a40 !important;
            border: 1px solid #212529;
        }
        
        .ios-counter-label {
            color: #212529 !important;
            opacity: 1 !important;
        }
        
        /* Hapus background color yang mungkin transparan */
        .card {
            background-color: rgba(255, 255, 255, 0.9) !important;
        }
        
        /* Fix untuk kontras teks pada card alert */
        .alert-success, .alert-info, .alert-warning, .alert-danger {
            color: #212529 !important;
        }
        
        /* Pastikan tombol tetap terlihat */
        .btn {
            opacity: 1 !important;
            border-width: 1px !important;
        }
        
        /* Perbaikan ikon pada iOS */
        .fas, .fa, .far, .fab {
            display: inline-block !important;
            opacity: 1 !important;
        }
        
        /* Fix untuk alert */
        .alert {
            display: block !important;
            opacity: 1 !important;
            border-width: 2px !important;
        }
        
        /* Pastikan form juga terlihat */
        input.form-control {
            opacity: 1 !important;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }
        
        /* Fix untuk text-muted pada iOS */
        .text-muted {
            color: #6c757d !important;
            opacity: 1 !important;
        }
    }
    
    /* Memperbaiki tampilan pada layar kecil */
    @media (max-width: 576px) {
        .card {
            padding: 1rem !important;
        }
        
        .card h5 {
            font-size: 1.1rem;
        }
        
        .card p {
            font-size: 0.9rem;
        }
        
        /* Countdown lebih kecil di mobile */
        #days, #hours, #minutes, #seconds {
            font-size: 1rem !important;
        }
        
        /* Membuat alert lebih ringkas di mobile */
        .alert {
            padding: 0.75rem !important;
        }
        
        .alert-heading {
            font-size: 1.1rem !important;
        }
        
        /* Memperbaiki spasi antara elemen pada mobile */
        .mb-4 {
            margin-bottom: 1rem !important;
        }
        
        /* Membuat tombol lebih mudah ditekan di mobile */
        .btn {
            padding: 0.5rem 0.75rem;
            font-size: 0.9rem;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
        }
    }
    
    /* Memperbaiki alert pada semua perangkat */
    .alert {
        border-radius: 8px;
        border-width: 1px;
    }
    
    .alert-heading {
        font-weight: bold;
        margin-bottom: 0.5rem;
    }
    
    .alert p {
        margin-bottom: 0.5rem;
    }
    
    /* Perbaikan untuk container notifikasi */
    #result {
        margin-top: 1.5rem;
        border-radius: 8px;
        overflow: hidden;
    }
</style>
        
        
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('checkImeiForm').addEventListener('submit', async function(e) {
   e.preventDefault();
   
   const submitBtn = document.getElementById('submitBtn');
   const imei = document.getElementById('imei').value;
   const resultDiv = document.getElementById('result');
   const imeiError = document.getElementById('imeiError');
   
   // Validate IMEI length
   if (imei.length < 15 || imei.length > 16) {
       imeiError.style.display = 'block';
       document.getElementById('imei').classList.add('is-invalid');
       return;
   } else {
       imeiError.style.display = 'none';
       document.getElementById('imei').classList.remove('is-invalid');
   }
   
   // Reset error state
   resultDiv.innerHTML = '';
   resultDiv.style.display = 'none';
   
   submitBtn.disabled = true;
   submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memeriksa...';
   
   try {
       const response = await fetch('{{ route("check.imei") }}', {
           method: 'POST',
           headers: {
               'Content-Type': 'application/json',
               'X-CSRF-TOKEN': '{{ csrf_token() }}'
           },
           body: JSON.stringify({ imei: imei })
       });
       
       const data = await response.json();
       
       // Create a countdown HTML for active IMEIs
       let countdownHTML = `
           <div class="mt-3 ios-countdown-container">
               <p class="mb-2">Masa aktif tersisa:</p>
               <div class="d-flex justify-content-center">
                   <div class="px-2 text-center">
                       <div class="bg-dark rounded px-2 py-1 mb-1 ios-counter-box">
                           <span class="h4 text-white ios-counter-text" id="days">00</span>
                       </div>
                       <span class="small ios-counter-label">Hari</span>
                   </div>
                   <div class="px-2 text-center">
                       <div class="bg-dark rounded px-2 py-1 mb-1 ios-counter-box">
                           <span class="h4 text-white ios-counter-text" id="hours">00</span>
                       </div>
                       <span class="small ios-counter-label">Jam</span>
                   </div>
                   <div class="px-2 text-center">
                       <div class="bg-dark rounded px-2 py-1 mb-1 ios-counter-box">
                           <span class="h4 text-white ios-counter-text" id="minutes">00</span>
                       </div>
                       <span class="small ios-counter-label">Menit</span>
                   </div>
                   <div class="px-2 text-center">
                       <div class="bg-dark rounded px-2 py-1 mb-1 ios-counter-box">
                           <span class="h4 text-white ios-counter-text" id="seconds">00</span>
                       </div>
                       <span class="small ios-counter-label">Detik</span>
                   </div>
               </div>
           </div>
       `;
       
       if (data.error) {
           // Show error message
           resultDiv.innerHTML = `
               <div class="alert alert-danger">
                   <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Terjadi Kesalahan</h5>
                   <p>Mohon maaf, terjadi kesalahan saat memproses permintaan Anda.</p>
                   <hr>
                   <div class="d-flex justify-content-between align-items-center">
                       <small>Silakan coba beberapa saat lagi</small>
                       <button onclick="document.getElementById('checkImeiForm').dispatchEvent(new Event('submit'))" class="btn btn-sm btn-outline-danger ios-friendly-btn">
                           <i class="fas fa-sync-alt me-1"></i> Coba Lagi
                       </button>
                   </div>
               </div>
           `;
       } else if (data.exists === false) {
           // IMEI not found, offer registration
           resultDiv.innerHTML = `
               <div class="alert alert-warning">
                   <h5 class="alert-heading"><i class="fas fa-exclamation-circle me-2"></i>IMEI Belum Terdaftar</h5>
                   <p>IMEI ${imei} belum terdaftar di sistem kami.</p>
                   <hr>
                   <div class="d-grid gap-2">
                       <a href="{{ url('/register') }}/${imei}" class="btn btn-primary ios-friendly-btn">
                           <i class="fas fa-user-plus me-2"></i>Daftarkan IMEI
                       </a>
                   </div>
               </div>
           `;
       } else if (data.status === 'unpaid') {
           // Unpaid IMEI, offer payment
           resultDiv.innerHTML = `
               <div class="alert alert-info">
                   <h5 class="alert-heading"><i class="fas fa-info-circle me-2"></i>Pembayaran Belum Dilakukan</h5>
                   <p>IMEI Anda sudah terdaftar, tetapi pembayaran belum selesai.</p>
                   <hr>
                   <div class="d-grid gap-2">
                       <a href="{{ url('/payment/process') }}/${data.imei_id}" class="btn btn-primary ios-friendly-btn">
                           <i class="fas fa-credit-card me-2"></i>Lanjutkan Pembayaran
                       </a>
                   </div>
               </div>
           `;
       } else if (data.status === 'processing') {
           // IMEI is being processed
           resultDiv.innerHTML = `
               <div class="alert alert-info">
                   <h5 class="alert-heading"><i class="fas fa-cog fa-spin me-2"></i>Sedang Diproses</h5>
                   <p>IMEI Anda sedang dalam proses aktivasi. Mohon tunggu beberapa saat.</p>
                   <hr>
                   <div class="d-flex justify-content-between align-items-center">
                       <small><i class="fas fa-clock me-1"></i> Silakan cek kembali nanti</small>
                       <button onclick="document.getElementById('checkImeiForm').dispatchEvent(new Event('submit'))" class="btn btn-sm btn-outline-info ios-friendly-btn">
                           <i class="fas fa-sync-alt me-1"></i> Refresh
                       </button>
                   </div>
               </div>
           `;
       } else if (data.status === 'paid') {
           // Paid status but not yet active
           resultDiv.innerHTML = `
               <div class="alert alert-success">
                   <h5 class="alert-heading"><i class="fas fa-check-circle me-2"></i>Transaksi Berhasil</h5>
                   <p>Kami sudah memproses IMEI Anda. Silakan cek status secara berkala.</p>
                   <hr>
                   <div class="d-flex justify-content-between align-items-center">
                       <small><i class="fas fa-clock me-1"></i> Estimasi proses: 1-5 jam kerja</small>
                       <button onclick="document.getElementById('checkImeiForm').dispatchEvent(new Event('submit'))" class="btn btn-sm btn-outline-success ios-friendly-btn">
                           <i class="fas fa-sync-alt me-1"></i> Cek Status
                       </button>
                   </div>
               </div>
           `;
       } else if (data.status === 'active' && data.expired_at) {
           // Active IMEI with countdown
           const expiredDate = new Date(data.expired_at);
           const now = new Date();
           
           // Only show countdown if still active
           if (expiredDate > now) {
               resultDiv.innerHTML = `
                   <div class="alert alert-success">
                       <h5 class="alert-heading"><i class="fas fa-check-circle me-2"></i>IMEI Aktif</h5>
                       <p>IMEI Anda telah terdaftar dan aktif di sistem kami.</p>
                       ${countdownHTML}
                   </div>
               `;
               
               // Start countdown
               startCountdown(expiredDate);
           } else {
               resultDiv.innerHTML = `
                   <div class="alert alert-warning">
                       <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>IMEI Kedaluwarsa</h5>
                       <p>Masa aktif IMEI Anda telah berakhir. Silakan perpanjang masa aktif.</p>
                       <hr>
                       <div class="d-grid gap-2">
                           <a href="{{ url('/register') }}/${imei}" class="btn btn-primary ios-friendly-btn">
                               <i class="fas fa-sync me-2"></i>Perpanjang Masa Aktif
                           </a>
                       </div>
                   </div>
               `;
           }
       } else {
           // Default message if status doesn't match any above condition
           resultDiv.innerHTML = `
               <div class="alert alert-secondary">
                   <h5 class="alert-heading"><i class="fas fa-question-circle me-2"></i>Status IMEI: ${data.status || 'Unknown'}</h5>
                   <p>Status IMEI Anda saat ini adalah: ${data.status}. Silakan hubungi customer service untuk informasi lebih lanjut.</p>
                   <hr>
                   <div class="text-center">
                       <small class="text-muted">Jika Anda merasa ini adalah kesalahan, silakan coba refresh.</small>
                   </div>
               </div>
           `;
       }
       
       resultDiv.style.display = 'block';
       
   } catch (error) {
       console.error('Error:', error);
       resultDiv.innerHTML = `
           <div class="alert alert-danger">
               <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Terjadi Kesalahan</h5>
               <p>Mohon maaf, terjadi kesalahan saat memproses permintaan Anda.</p>
               <hr>
               <div class="d-flex justify-content-between align-items-center">
                   <small>Silakan coba beberapa saat lagi</small>
                   <button onclick="document.getElementById('checkImeiForm').dispatchEvent(new Event('submit'))" class="btn btn-sm btn-outline-danger ios-friendly-btn">
                       <i class="fas fa-sync-alt me-1"></i> Coba Lagi
                   </button>
               </div>
           </div>
       `;
       resultDiv.style.display = 'block';
   } finally {
       submitBtn.disabled = false;
       submitBtn.innerHTML = '<i class="fas fa-search me-2"></i>Cek Status IMEI';
   }
});

function startCountdown(expiredDate) {
   function updateCountdown() {
       const now = new Date().getTime();
       const timeLeft = expiredDate - now;
       
       if (timeLeft <= 0) {
           document.getElementById('days').innerText = '00';
           document.getElementById('hours').innerText = '00';
           document.getElementById('minutes').innerText = '00';
           document.getElementById('seconds').innerText = '00';
           return;
       }
       
       const days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
       const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
       const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
       const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);
       
       document.getElementById('days').innerText = days < 10 ? '0' + days : days;
       document.getElementById('hours').innerText = hours < 10 ? '0' + hours : hours;
       document.getElementById('minutes').innerText = minutes < 10 ? '0' + minutes : minutes;
       document.getElementById('seconds').innerText = seconds < 10 ? '0' + seconds : seconds;
   }
   
   // Update immediately and then every second
   updateCountdown();
   setInterval(updateCountdown, 1000);
}

document.addEventListener('DOMContentLoaded', function() {
    const imeiInput = document.getElementById('imei');
    
    // Additional validation to ensure only numbers are entered and max length
    imeiInput.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 16) {
            this.value = this.value.slice(0, 16);
        }
        
        // Show validation error if length is not between 15-16 digits
        if (this.value.length > 0 && (this.value.length < 15 || this.value.length > 16)) {
            document.getElementById('imeiError').style.display = 'block';
            this.classList.add('is-invalid');
        } else {
            document.getElementById('imeiError').style.display = 'none';
            this.classList.remove('is-invalid');
        }
    });
    
    // Prevent non-numeric key presses
    imeiInput.addEventListener('keypress', function(e) {
        if (!/[0-9]/.test(e.key)) {
            e.preventDefault();
        }
        
        // Prevent entering more than 16 digits
        if (this.value.length >= 16 && e.key !== 'Backspace' && e.key !== 'Delete') {
            e.preventDefault();
        }
    });
    
    // Auto trigger check if IMEI from last_paid_imei session or other session
    if (imeiInput.value.length >= 15) {
        // Add a small delay to ensure the page is fully loaded
        setTimeout(() => {
            document.getElementById('checkImeiForm').dispatchEvent(new Event('submit'));
        }, 500);
    }
});
</script>
@endpush