@extends('admin.layouts.admin')

@section('title', 'Pengaturan')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 mb-0">
            <i class="fas fa-cog text-primary me-2"></i>
            Pengaturan Sistem
        </h2>
    </div>

    <!-- Price Settings Card -->
    <div class="card">
        <div class="card-header bg-white py-3">
            <h5 class="card-title mb-0">
                <i class="fas fa-money-bill text-success me-2"></i>
                Pengaturan Harga Registrasi
            </h5>
        </div>
        <div class="card-body">
            <!-- Current Price Display -->
            <div class="alert alert-info mb-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-info-circle me-2"></i>
                    <div>
                        <strong>Harga Saat Ini:</strong>
                        <span class="ms-2 h5 mb-0">
                            Rp {{ number_format($currentPrice->price ?? 0, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Price Update Form -->
            <form action="{{ route('admin.settings.update-price') }}" method="POST" id="priceUpdateForm">
                @csrf
                <div class="row align-items-end">
                    <div class="col-md-6">
                        <label class="form-label">Harga Baru</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" 
                                   name="price" 
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', $currentPrice->price ?? '') }}"
                                   min="0"
                                   step="1000"
                                   required>
                        </div>
                        @error('price')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Masukkan harga dalam format angka tanpa titik atau koma
                        </div>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary" id="updatePriceBtn">
                            <i class="fas fa-save me-2"></i>
                            Perbarui Harga
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Price History Card -->
    <div class="card mt-4">
        <div class="card-header bg-white py-3">
            <h5 class="card-title mb-0">
                <i class="fas fa-history text-secondary me-2"></i>
                Riwayat Perubahan Harga
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal Perubahan</th>
                            <th>Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($priceHistory ?? [] as $price)
                        <tr>
                            <td>{{ $price->created_at->format('d M Y H:i') }}</td>
                            <td>Rp {{ number_format($price->price, 0, ',', '.') }}</td>
                            <td>
                                @if($price->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                Belum ada riwayat perubahan harga
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Form submission handler dengan konfirmasi
document.getElementById('priceUpdateForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const priceInput = this.querySelector('input[name="price"]');
    const price = parseFloat(priceInput.value);
    
    if (confirm(`Apakah Anda yakin ingin mengubah harga menjadi Rp ${price.toLocaleString('id-ID')}?`)) {
        const submitBtn = document.getElementById('updatePriceBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memperbarui...';
        this.submit();
    }
});

// Format input harga
document.querySelector('input[name="price"]').addEventListener('input', function(e) {
    // Hapus karakter selain angka
    this.value = this.value.replace(/\D/g, '');
});
</script>
@endpush
@endsection