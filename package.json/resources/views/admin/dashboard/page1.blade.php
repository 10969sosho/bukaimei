@extends('admin.layouts.admin')

@section('title', 'Pendaftaran Baru')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Pendaftaran Baru</h4>
        <div class="text-muted">
            <span class="badge bg-secondary me-2">
                <i class="fas fa-info-circle me-1"></i>Total: {{ $registrations->count() }}
            </span>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table" id="registrationsTable">
                    <thead>
                        <tr>
                            <th>IMEI</th>
                            <th>Nama</th>
                            <th>WhatsApp</th>
                            <th>Status</th>
                            <th>Screenshot</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($registrations as $reg)
                        <tr>
                            <td>{{ $reg->imei_number }}</td>
                            <td>{{ $reg->name }}</td>
                            <td>
                            <a href="https://wa.me/{{ $reg->whatsapp }}" target="_blank" class="text-decoration-none">
                                    {{ $reg->whatsapp }}
                                </a>
                            </td>
                            <td>
                                @if($reg->status === 'unpaid')
                                    <span class="badge bg-danger">Belum Dibayar</span>
                                @else
                                    <span class="badge bg-warning">Sudah Dibayar</span>
                                @endif
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#screenshotModal{{ $reg->id }}">
                                    <i class="fas fa-image"></i> Lihat
                                </button>
                            </td>
                            <td>{{ $reg->created_at->format('d M Y H:i') }}</td>
                            <td>
                                @if($reg->status === 'paid')
                                    <form action="{{ route('admin.imei.update-status') }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="imei_id" value="{{ $reg->id }}">
                                        <input type="hidden" name="status" value="processing">
                                        <button type="submit" class="btn btn-sm btn-primary" onclick="return confirm('Proses IMEI ini?')">
                                            <i class="fas fa-cogs me-1"></i> Proses
                                        </button>
                                    </form>
                                @elseif($reg->status === 'unpaid')
                                    <form action="{{ route('admin.imei.mark-as-paid') }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="imei_id" value="{{ $reg->id }}">
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Tandai IMEI ini sebagai sudah dibayar?')">
                                            <i class="fas fa-check-circle me-1"></i> Tandai Sudah Dibayar
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>

                        <!-- Screenshot Modal -->
                        <div class="modal fade" id="screenshotModal{{ $reg->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Screenshot IMEI: {{ $reg->imei_number }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="{{ asset('storage/'.$reg->screenshot_path) }}" class="img-fluid">
                                    </div>
                                </div>
                            </div>
                        </div>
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
    $('#registrationsTable').DataTable({
        order: [[5, 'desc']],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json'
        }
    });
});
</script>
@endpush
@endsection