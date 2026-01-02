@extends('layouts.app')

@section('content')
<div class="container">
    <h3><i class="bi bi-qr-code-scan"></i> Validasi Kupon Kurban</h3>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
            <i class="bi bi-x-circle-fill"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-warning alert-dismissible fade show mt-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <h5>📸 Scan Langsung</h5>
            <div id="reader" style="width:100%; max-width:400px; border:2px solid #ddd; border-radius:10px;"></div>
        </div>

        <div class="col-md-6">
            <h5>📤 Upload Gambar QR</h5>
            <form action="{{ route('penerima.scan.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="qr_image" accept="image/*" class="form-control mb-3" required>
                <button class="btn btn-primary w-100">
                    <i class="bi bi-upload"></i> Upload & Validasi
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Library QR Scanner -->
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const html5QrCode = new Html5Qrcode("reader");
    html5QrCode.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: 250 },
        decodedText => {
            // arahkan ke link verify/{kode}
            window.location.href = decodedText;
        },
        errorMessage => {
            // biarkan kosong untuk menghindari spam log
        }
    );

    // auto-hide alert setelah 4 detik
    setTimeout(() => {
        const alertList = document.querySelectorAll('.alert');
        alertList.forEach(el => el.classList.remove('show'));
    }, 4000);
});
</script>
@endsection
