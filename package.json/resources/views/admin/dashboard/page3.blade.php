@extends('admin.layouts.admin')

@section('title', 'IMEI Aktif')

@section('content')
<div class="container-fluid">
    @if(isset($expiredCount) && $expiredCount > 0)
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Perhatian!</strong> {{ $expiredCount }} IMEI dengan status aktif telah kedaluwarsa dan diubah menjadi status unpaid.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">IMEI Aktif</h4>
        <div class="text-muted">
            <span class="badge bg-success">
                <i class="fas fa-check-circle me-1"></i>Total: {{ $registrations->count() }}
            </span>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table" id="activeTable">
                    <thead>
                        <tr>
                            <th>IMEI</th>
                            <th>Nama</th>
                            <th>WhatsApp</th>
                            <th>Screenshot</th>
                            <th>Masa Aktif</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $reg)
                        <tr>
                            <td>{{ $reg->imei_number ?? 'N/A' }}</td>
                            <td>{{ $reg->name ?? 'Tidak Diketahui' }}</td>
                            <td>
                                @if($reg->whatsapp)
                                <a href="https://wa.me/{{ $reg->whatsapp }}" target="_blank" class="text-decoration-none">
                                    {{ $reg->whatsapp }}
                                </a>
                                @else
                                    Tidak Ada
                                @endif
                            </td>
                            <td>
                                @if($reg->screenshot_path && Storage::exists('public/'.$reg->screenshot_path))
                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#screenshotModal{{ $reg->id }}">
                                    <i class="fas fa-image"></i> Lihat
                                </button>
                                @else
                                    Tidak Tersedia
                                @endif
                            </td>
                           
                            <td>
                                @php
                                    $daysLeft = $reg->expired_at ? now()->diffInDays($reg->expired_at, false) : null;
                                @endphp
                                @if($daysLeft !== null)
                                    @if($daysLeft > 0)
                                        <span class="text-success">{{ $daysLeft }} hari lagi</span>
                                    @else
                                        <span class="text-danger">Expired</span>
                                    @endif
                                @else
                                    <span class="text-muted">Tidak Diketahui</span>
                                @endif
                            </td>
                            <td>
                                @if($daysLeft !== null)
                                    @if($daysLeft > 0)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Expired</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">Tidak Diketahui</span>
                                @endif
                            </td>
                        </tr>

                        <!-- Screenshot Modal -->
                        @if($reg->screenshot_path && Storage::exists('public/'.$reg->screenshot_path))
                        <div class="modal fade" id="screenshotModal{{ $reg->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Screenshot IMEI: {{ $reg->imei_number }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="{{ asset('storage/'.$reg->screenshot_path) }}" class="img-fluid" alt="Screenshot IMEI">
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="alert alert-info">
                                    Tidak ada data IMEI aktif yang ditemukan.
                                </div>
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
$(document).ready(function() {
    $('#activeTable').DataTable({
        order: [[4, 'desc']],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json'
        },
        // Tambahan untuk mengatasi error
        columnDefs: [
            { 
                targets: '_all', 
                defaultContent: '-' 
            }
        ]
    });
});
</script>
@endpush
@endsection