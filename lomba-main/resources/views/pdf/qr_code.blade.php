<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kupon Kurban - {{ $nama }}</title>
    <style>
        body { 
            font-family: 'Arial', sans-serif; 
            margin: 0;
            padding: 25px;
            line-height: 1.4;
            color: #333;
        }
        .header { 
            text-align: center; 
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #2c5aa0;
        }
        .organization {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        .title {
            color: #2c5aa0;
            margin: 10px 0;
            font-size: 26px;
            font-weight: bold;
        }
        .subtitle {
            color: #d4af37;
            margin: 5px 0;
            font-size: 18px;
            font-weight: bold;
        }
        .qr-container { 
            text-align: center; 
            margin: 30px 0;
            padding: 25px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .qr-image {
            width: 220px;
            height: 220px;
            border: 2px solid #ddd;
            padding: 15px;
            background: white;
            border-radius: 4px;
        }
        .info { 
            margin-top: 25px; 
            padding: 25px; 
            border: 1px solid #e0e0e0;
            background: #f9f9f9;
            border-radius: 6px;
        }
        .info p {
            margin: 10px 0;
            font-size: 14px;
        }
        .disclaimer {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            font-size: 13px;
        }
        .instructions {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            font-size: 13px;
        }
        .footer { 
            margin-top: 30px; 
            text-align: center; 
            font-size: 11px; 
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        .highlight {
            background: #e7f3ff;
            padding: 2px 5px;
            border-radius: 3px;
            font-weight: bold;
        }
        .contact {
            font-size: 12px;
            color: #555;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="organization">PANITIA PENERIMAAN DAGING KURBAN</div>
        <h1 class="title">KARTU IDENTITAS PENERIMA KURBAN</h1>
        <div class="subtitle">Tahun {{ now()->format('Y') }} / {{ now()->format('Y') + 1 }}H</div>
    </div>

    <div class="qr-container">
        <h3 style="margin-bottom: 20px; color: #2c5aa0;">KODE VERIFIKASI DIGITAL</h3>
        <img src="{{ $qr_base64 }}" class="qr-image" alt="QR Code Verifikasi">
        <p style="margin-top: 15px; font-size: 13px; color: #666;">
            Scan kode QR untuk verifikasi keaslian dokumen
        </p>
    </div>

    <div class="info">
        <h3 style="color: #2c5aa0; margin-top: 0;">INFORMASI PENERIMA</h3>
        <p><strong>Nomor Identitas:</strong> <span class="highlight">{{ $kode }}</span></p>
        <p><strong>Nama Penerima:</strong> {{ $nama }}</p>
        <p><strong>Tanggal Terbit:</strong> {{ $tanggal }}</p>
    </div>

    <div class="disclaimer">
        <h4 style="margin: 0 0 10px 0; color: #856404;">📢 INFORMASI PENTING</h4>
        <p style="margin: 5px 0;">
            <strong>PENYALURAN GRATIS:</strong> Penyediaan dan penyaluran daging kurban ini <strong>TIDAK DIPUNGUT BIAYA APAPUN</strong> dari penerima. Segala bentuk pembiayaan telah ditanggung sepenuhnya oleh para donatur dan panitia.
        </p>
    </div>

    <div class="instructions">
        <h4 style="margin: 0 0 10px 0; color: #0c5460;">📋 TATA CARA PENUKARAN</h4>
        <p style="margin: 5px 0;">1. Bawa dokumen ini (cetak atau tampilkan di smartphone)</p>
        <p style="margin: 5px 0;">2. Tunjukkan kode QR kepada petugas penyaluran</p>
        <p style="margin: 5px 0;">3. QR code akan di-scan untuk verifikasi</p>
        <p style="margin: 5px 0;">4. Terima paket daging kurban setelah verifikasi berhasil</p>
    </div>

    <div class="footer">
        <p><strong>DOKUMEN RESMI - JANGAN DISEBARLUASKAN</strong></p>
        <p>Dokumen ini bersifat personal dan hanya berlaku untuk satu kali penukaran</p>
        <p>Dicetak secara otomatis pada: {{ now()->format('d F Y H:i:s') }}</p>
        <div class="contact">
            Untuk pertanyaan hubungi Panitia Kurban - Telp: [Nomor Telepon Panitia]
        </div>
    </div>
</body>
</html>