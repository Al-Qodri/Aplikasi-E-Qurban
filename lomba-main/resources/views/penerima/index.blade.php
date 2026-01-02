@extends('layouts.app')

@section('title', 'Daftar Penerima')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">
            <i class="bi bi-people-fill text-success"></i> Daftar Penerima Kupon Kurban
        </h3>
        <div>
            <button type="button" class="btn btn-info me-2" onclick="selectAll()">
                <i class="bi bi-check-all"></i> Pilih Semua
            </button>
            <button type="button" class="btn btn-warning me-2" onclick="printSelected()">
                <i class="bi bi-printer"></i> Print Terpilih
            </button>
            <a href="{{ route('penerima.create') }}" class="btn btn-success">
                <i class="bi bi-person-plus"></i> Tambah Data
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form id="printForm" action="{{ route('print.multiple.qr') }}" method="POST" target="_blank">
        @csrf
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th width="50">
                            <input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)">
                        </th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th>Status</th>
                        <th>QR Code</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $p)
                        <tr>
                            <td>
                                <input type="checkbox" name="selected_ids[]" value="{{ $p->id }}" class="row-checkbox">
                            </td>
                            <td class="text-start">{{ $p->nama }}</td>
                            <td class="text-start">{{ $p->alamat }}</td>
                            <td>{{ $p->no_hp }}</td>
                            <td>
                                @if ($p->status == 'belum_ambil')
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-hourglass-split"></i> Belum
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Sudah
                                    </span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $path = 'storage/qrcodes/' . $p->kode_unik . '.svg';
                                @endphp
                                @if (file_exists(public_path($path)))
                                    <img src="{{ asset($path) }}" width="60" class="rounded border">
                                @else
                                    <div style="width: 60px; height: 60px; display: inline-block;">
                                        {!! QrCode::size(60)->generate(url('/verify/' . $p->kode_unik)) !!}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <!-- Tombol kirim WA -->
                                    <a href="{{ route('send.whatsapp.document', $p->id) }}" class="btn btn-success">
                                        <i class="bi bi-whatsapp"></i> WA
                                    </a>
                                    
                                    <!-- Tombol Print Single -->
                                    <a href="{{ route('print.qr', $p->id) }}" target="_blank" class="btn btn-info">
                                        <i class="bi bi-printer"></i> Print
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </form>

    <script>
        function toggleSelectAll(source) {
            const checkboxes = document.querySelectorAll('.row-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = source.checked;
            });
        }
        
        function selectAll() {
            const checkboxes = document.querySelectorAll('.row-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = true;
            });
            document.getElementById('selectAll').checked = true;
        }
        
        function printSelected() {
            const selectedCount = document.querySelectorAll('.row-checkbox:checked').length;
            if (selectedCount === 0) {
                alert('Pilih minimal satu penerima untuk dicetak.');
                return;
            }
            
            if (confirm(`Cetak ${selectedCount} QR code(s)?`)) {
                document.getElementById('printForm').submit();
            }
        }
        
        // Update select all checkbox state
        document.querySelectorAll('.row-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const allChecked = document.querySelectorAll('.row-checkbox:checked').length === document.querySelectorAll('.row-checkbox').length;
                document.getElementById('selectAll').checked = allChecked;
            });
        });
    </script>
@endsection