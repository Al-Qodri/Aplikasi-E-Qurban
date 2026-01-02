<!DOCTYPE html>
<html>
<head>
    <title>Print Multiple QR Codes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            .page-break {
                page-break-after: always;
            }
            body {
                margin: 5mm;
                padding: 0;
                font-family: "Arial", sans-serif;
                background: white !important;
                color: black !important;
                font-size: 9px;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .qr-card {
                border: 1px solid #000 !important;
                background: white !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }
            .print-container {
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
            }
        }
        
        body {
            background: #f8f9fa;
            padding: 20px;
        }
        
        .print-container {
            max-width: 210mm; /* A4 width */
            margin: 0 auto;
            background: white;
            padding: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #2c5aa0;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        /* Grid layout untuk A4 paper */
        .qr-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 15px;
        }
        
        /* Untuk landscape atau paper lebih besar */
        @media (min-width: 297mm) {
            .qr-grid {
                grid-template-columns: repeat(5, 1fr);
            }
        }
        
        .qr-card {
            border: 2px solid #2c5aa0;
            border-radius: 5px;
            padding: 8px;
            text-align: center;
            background: #f8f9fa;
            break-inside: avoid;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .qr-image-container {
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 5px;
        }
        
        .qr-image {
            width: 80px;
            height: 80px;
            border: 1px solid #ddd;
            padding: 3px;
            background: white;
            object-fit: contain;
        }
        
        .qr-info {
            font-size: 8px;
            line-height: 1.2;
        }
        
        .qr-name {
            font-weight: bold;
            margin-bottom: 2px;
            font-size: 9px;
        }
        
        .qr-code {
            font-family: 'Courier New', monospace;
            font-size: 7px;
            color: #2c5aa0;
            margin: 2px 0;
            word-break: break-all;
        }
        
        .qr-address {
            color: #666;
            font-size: 7px;
        }
        
        .footer {
            text-align: center;
            margin-top: 15px;
            padding-top: 8px;
            border-top: 1px solid #ccc;
            font-size: 8px;
            color: #666;
        }
        
        .config-panel {
            background: #e9ecef;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        
        .layout-option {
            cursor: pointer;
            padding: 8px;
            border: 2px solid transparent;
            border-radius: 4px;
            text-align: center;
            font-size: 12px;
        }
        
        .layout-option.active {
            border-color: #2c5aa0;
            background: #d4edda;
        }
        
        .stats {
            background: #d1ecf1;
            padding: 8px;
            border-radius: 4px;
            margin-bottom: 10px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="print-container">
        <!-- Panel Konfigurasi -->
        <div class="no-print config-panel">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5><i class="bi bi-printer"></i> Print Multiple QR Codes</h5>
                    <div class="stats">
                        <i class="bi bi-qr-code"></i> Total: <strong>{{ count($qrData) }} QR Codes</strong> | 
                        <i class="bi bi-file-earmark"></i> Estimasi: <strong>{{ ceil(count($qrData) / 12) }} halaman</strong>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('penerima.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button onclick="window.print()" class="btn btn-success btn-sm">
                        <i class="bi bi-printer"></i> Cetak Semua
                    </button>
                    <button onclick="printWithDelay()" class="btn btn-primary btn-sm">
                        <i class="bi bi-lightning"></i> Auto Print
                    </button>
                </div>
            </div>
            
            <div class="row mt-2">
                <div class="col-md-12">
                    <label class="form-label"><strong>Layout Options:</strong></label>
                    <div class="d-flex gap-2">
                        <div class="layout-option active" onclick="changeLayout(4)">
                            <i class="bi bi-grid-3x3-gap"></i><br>
                            <small>4/halaman</small>
                        </div>
                        <div class="layout-option" onclick="changeLayout(5)">
                            <i class="bi bi-grid-3x3"></i><br>
                            <small>5/halaman</small>
                        </div>
                        <div class="layout-option" onclick="changeLayout(6)">
                            <i class="bi bi-grid-2x2"></i><br>
                            <small>6/halaman</small>
                        </div>
                        <div class="layout-option" onclick="changeLayout(8)">
                            <i class="bi bi-grid-1x2"></i><br>
                            <small>8/halaman</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Header -->
        <div class="header">
            <h4 class="text-primary mb-1">KARTU PENERIMA KURBAN</h4>
            <p class="text-muted mb-0">Tahun {{ now()->format('Y') }} | Total {{ count($qrData) }} Penerima</p>
            <p class="text-muted small">Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
        </div>

        <!-- Grid QR Codes -->
        <div class="qr-grid" id="qrGrid">
            @foreach($qrData as $data)
            <div class="qr-card">
                <div class="qr-image-container">
                    <img src="{{ $data['qrBase64'] }}" class="qr-image" alt="QR Code {{ $data['penerima']->nama }}"
                         onerror="this.src='data:image/svg+xml;base64,{{ base64_encode(QrCode::format('svg')->size(80)->generate(url('verify/' . $data['penerima']->kode_unik))) }}'">
                </div>
                <div class="qr-info">
                    <div class="qr-name">{{ Str::limit($data['penerima']->nama, 18) }}</div>
                    <div class="qr-code">{{ $data['penerima']->kode_unik }}</div>
                    <div class="qr-address">{{ Str::limit($data['penerima']->alamat, 30) }}</div>
                    @if($data['penerima']->no_hp)
                    <div class="text-muted">{{ $data['penerima']->no_hp }}</div>
                    @endif
                </div>
            </div>
            
            <!-- Page break setiap 12 cards (3 baris x 4 kolom) -->
            @if(($loop->iteration % 12 == 0) && (!$loop->last))
            <div class="page-break"></div>
            <div class="header">
                <h4 class="text-primary mb-1">KARTU PENERIMA KURBAN (Lanjutan)</h4>
                <p class="text-muted small">Halaman {{ ceil($loop->iteration / 12) + 1 }}</p>
            </div>
            @endif
            @endforeach
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>DOKUMEN RESMI PANITIA KURBAN {{ now()->format('Y') }}</strong></p>
            <p>Setiap QR code berlaku untuk satu kali penukaran • Program gratis tanpa biaya</p>
            <p>Halaman 1 of {{ ceil(count($qrData) / 12) }} • Dicetak otomatis oleh sistem</p>
        </div>
    </div>

    <script>
        // Change layout grid
        function changeLayout(columns) {
            // Update active button
            document.querySelectorAll('.layout-option').forEach(opt => {
                opt.classList.remove('active');
            });
            event.currentTarget.classList.add('active');
            
            // Update grid columns
            const grid = document.getElementById('qrGrid');
            grid.style.gridTemplateColumns = `repeat(${columns}, 1fr)`;
            
            // Update gap berdasarkan jumlah kolom
            grid.style.gap = columns > 6 ? '5px' : '8px';
        }
        
        // Auto print
        function printWithDelay() {
            setTimeout(() => {
                window.print();
            }, 1000);
        }
        
        // Force print styles
        window.addEventListener('beforeprint', () => {
            // Ensure all cards have proper print styling
            document.querySelectorAll('.qr-card').forEach(card => {
                card.style.border = '1px solid #000';
                card.style.background = 'white';
                card.style.webkitPrintColorAdjust = 'exact';
                card.style.printColorAdjust = 'exact';
            });
        });
        
        // Handle image errors
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.qr-image').forEach(img => {
                img.addEventListener('error', function() {
                    console.log('Image load error, attempting regeneration...');
                    // Bisa tambahkan logic untuk regenerate image di sini
                });
            });
        });
        
        // Auto print option (optional)
        @if(request()->has('autoprint'))
        window.addEventListener('load', function() {
            setTimeout(() => {
                window.print();
            }, 1500);
        });
        @endif
    </script>
</body>
</html>