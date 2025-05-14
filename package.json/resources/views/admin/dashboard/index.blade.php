@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Dashboard Overview</h4>
        <div class="text-muted">
            <i class="fas fa-calendar-alt me-1"></i> {{ now()->format('d M Y') }}
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row">
        <!-- Total Registrasi -->
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Registrasi</h6>
                            <h3 class="mb-0">{{ $statistics['total_registrations'] }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="fas fa-users fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menunggu Pembayaran -->
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Belum Dibayar</h6>
                            <h3 class="mb-0">{{ $statistics['pending_payment'] }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sedang Diproses -->
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Sedang Diproses</h6>
                            <h3 class="mb-0">{{ $statistics['processing'] }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="fas fa-cogs fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- IMEI Aktif -->
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">IMEI Aktif</h6>
                            <h3 class="mb-0">{{ $statistics['active'] }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Registrasi Terbaru -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Registrasi Terbaru</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table" id="recentRegistrations">
                    <thead>
                        <tr>
                            <th>IMEI</th>
                            <th>Nama</th>
                            <th>WhatsApp</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentRegistrations ?? [] as $registration)
                        <tr>
                            <td>{{ $registration->imei_number }}</td>
                            <td>{{ $registration->name }}</td>
                            <td>{{ $registration->whatsapp }}</td>
                            <td>
                                <span class="badge bg-{{ $registration->status_color }}">
                                    {{ $registration->status_label }}
                                </span>
                            </td>
                            <td>{{ $registration->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#recentRegistrations').DataTable({
        order: [[4, 'desc']],
        pageLength: 10,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json'
        }
    });
});
</script>
@endpush
@endsection