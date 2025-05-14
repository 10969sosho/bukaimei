@extends('client.layouts.app')

@section('title', 'Registrasi IMEI')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7 col-md-9">
        <!-- Header Section -->
        <div class="text-center mb-5" data-aos="fade-down">
            <h1 class="display-6 fw-bold mb-3">Registrasi IMEI</h1>
            <p class="lead opacity-75">Lengkapi data untuk mendaftarkan IMEI perangkat Anda</p>
        </div>

        <!-- Registration Card -->
        <div class="card shadow-lg" data-aos="fade-up">
            <div class="card-header py-4">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Form Registrasi
                </h5>
            </div>
            <div class="card-body p-4">
                <form id="registrationForm" action="{{ route('register.submit') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- IMEI Field (readonly karena dari halaman sebelumnya) -->
                    <div class="mb-4">
                        <label class="form-label">Nomor IMEI</label>
                        <input type="text" 
                               class="form-control @error('imei_number') is-invalid @enderror"
                               name="imei_number"
                               value="{{ $imei }}"
                               readonly>
                        @error('imei_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="mb-4">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror"
                               name="name"
                               value="{{ old('name') }}"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nomor WhatsApp -->
                    <div class="mb-4">
                        <label class="form-label">Nomor WhatsApp</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent">+62</span>
                            <input type="text" 
                                   class="form-control @error('whatsapp') is-invalid @enderror"
                                   name="whatsapp"
                                   value="{{ old('whatsapp') }}"
                                   placeholder="8xxxxxxxxxx"
                                   required>
                        </div>
                        @error('whatsapp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Masukkan nomor tanpa angka 0 di depan
                        </div>
                    </div>

                    <!-- Upload Screenshot -->
                    <div class="mb-4">
                        <label class="form-label">Upload Screenshot</label>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="custom-file-upload">
                                    <input type="file" 
                                           class="form-control @error('screenshot') is-invalid @enderror"
                                           name="screenshot"
                                           accept="image/jpeg,image/png"
                                           required>
                                </div>
                                @error('screenshot')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Format: JPG/PNG, maksimal 5MB
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <a href="{{ asset('img/gambar.jpeg') }}" data-lightbox="screenshot-example" title="Contoh Screenshot">
                                        <img src="{{ asset('img/gambar.jpeg') }}" alt="Contoh Screenshot" class="img-thumbnail" style="max-height: 120px;">
                                    </a>
                                    <div class="form-text text-center mt-1">
                                        <small>Contoh Gambar Screenshot</small>
                                        <br>
                                        <small>Klik untuk memperbesar</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <style>
                    @supports (-webkit-touch-callout: none) {
                        .form-control {
                            background: rgba(255, 255, 255, 0.9);
                            color: #333 !important;
                        }
                        .form-control::placeholder {
                            color: rgba(0, 0, 0, 0.5);
                        }
                    }
                    </style>
                    <!-- Harga -->
                    <div class="mb-4">
                        <label class="form-label">Biaya Registrasi</label>
                        <div class="form-control bg-light">
                            @if(isset($price) && $price > 0)
                                <span class="text-dark fw-bold">
                                    Rp {{ number_format($price, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="text-danger">
                                    Harga belum diatur. Silakan hubungi admin.
                                </span>
                            @endif
                        </div>
                    </div>
                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary w-100 py-3" id="submitBtn">
                        <i class="fas fa-check-circle me-2"></i>
                        Lanjutkan ke Pembayaran
                    </button>
                </form>
            </div>
        </div>

        <!-- Info Section -->
        <div class="alert alert-info mt-4" data-aos="fade-up" data-aos-delay="200">
            <h6 class="alert-heading mb-3">
                <i class="fas fa-info-circle me-2"></i>
                Informasi Penting
            </h6>
            <p class="mb-2">Setelah melakukan pembayaran:</p>
            <ul class="mb-0">
                <li>Proses verifikasi membutuhkan waktu 1-2 hari kerja</li>
                <li>Anda dapat mengecek status IMEI secara berkala</li>
                <li>Masa aktif IMEI adalah 3 bulan setelah disetujui</li>
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Handler untuk preview gambar
document.querySelector('input[type="file"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        if (file.size > 5 * 1024 * 1024) { // 5MB
            alert('Ukuran file terlalu besar. Maksimal 5MB.');
            this.value = '';
            return;
        }
    }
});

// Handler untuk format nomor WhatsApp
document.querySelector('input[name="whatsapp"]').addEventListener('input', function(e) {
    this.value = this.value.replace(/\D/g, '');
});
</script>
@endpush