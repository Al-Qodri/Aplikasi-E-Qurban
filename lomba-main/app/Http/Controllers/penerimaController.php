<?php

namespace App\Http\Controllers;

use App\Imports\PenerimaImport;
use App\Models\Penerima;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Zxing\QrReader;

class PenerimaController extends Controller
{
    public function index()
    {
        $data = Penerima::all();
        return view('penerima.index', compact('data'));
    }

    public function create()
    {
        return view('penerima.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required']);

        $kode = strtoupper(Str::random(10));

        $penerima = Penerima::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'kode_unik' => $kode,
        ]);

        // Generate QR Code sebagai SVG
        $this->generateQrCodeAsSvg($kode);

        return redirect()->route('penerima.index')->with('success', 'Penerima berhasil ditambahkan!');
    }

    /**
     * Generate QR Code sebagai SVG - SIMPLE & RELIABLE
     */
    private function generateQrCodeAsSvg($kode, $size = 300)
    {
        try {
            \Log::info("🎯 Generate QR SVG untuk: {$kode}");
            
            // Generate QR sebagai SVG (lebih simple, no conversion needed)
            $svgContent = QrCode::format('svg')
                ->size($size)
                ->backgroundColor(255, 255, 255)
                ->color(0, 0, 0)
                ->generate(url('verify/' . $kode));

            \Log::info("✅ QR SVG generated, size: " . strlen($svgContent) . " bytes");

            // Path untuk menyimpan QR code di public storage
            $publicStoragePath = public_path('storage/qrcodes');
            
            // Buat folder jika belum ada
            if (!file_exists($publicStoragePath)) {
                mkdir($publicStoragePath, 0755, true);
                \Log::info("📁 Folder dibuat: {$publicStoragePath}");
            }

            // Simpan sebagai SVG di public storage
            $qrFilePath = $publicStoragePath . '/' . $kode . '.svg';
            $result = file_put_contents($qrFilePath, $svgContent);

            if ($result !== false) {
                $fileSize = filesize($qrFilePath);
                \Log::info("✅ QR SVG berhasil disimpan di: {$qrFilePath}");
                \Log::info("📊 File size: {$fileSize} bytes");
                return true;
            } else {
                \Log::error("❌ Gagal menyimpan QR SVG di: {$qrFilePath}");
                return false;
            }

        } catch (\Exception $e) {
            \Log::error("💥 ERROR dalam generateQrCodeAsSvg: " . $e->getMessage());
            \Log::error("📍 File: " . $e->getFile() . " Line: " . $e->getLine());
            return false;
        }
    }

    /**
     * Method untuk cek apakah QR sudah tersimpan
     */
    private function isQrExists($kode)
    {
        $svgPath = public_path('storage/qrcodes/' . $kode . '.svg');
        return file_exists($svgPath);
    }

    public function scan()
    {
        return view('penerima.scan');
    }

    public function verify($kode)
    {
        $penerima = Penerima::where('kode_unik', $kode)->first();

        if (!$penerima) return "❌ Kupon tidak valid";
        if ($penerima->status == 'sudah_ambil') return "⚠️ Kupon sudah digunakan";

        $penerima->update(['status' => 'sudah_ambil']);
        return "✅ Kupon valid! Penerima: {$penerima->nama}";
    }

    public function scanUpload(Request $request)
    {
        $request->validate([
            'qr_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Simpan file sementara
        $path = $request->file('qr_image')->store('temp_qr');

        $qrcode = new QrReader(storage_path('app/' . $path));
        $text = $qrcode->text();

        if (!$text) {
            return back()->with('error', '❌ Gagal membaca QR code.');
        }

        // Ambil kode unik dari teks QR (bisa URL atau kode langsung)
        $kode = basename(trim($text));

        $penerima = Penerima::where('kode_unik', $kode)->first();

        if (!$penerima) {
            return back()->with('error', '❌ QR tidak terdaftar di sistem.');
        }

        if ($penerima->status == 'sudah_ambil') {
            return back()->with('info', "⚠️ Kupon {$penerima->nama} sudah digunakan.");
        }

        // Update status jadi sudah ambil
        $penerima->update(['status' => 'sudah_ambil']);

        return redirect("/scan")->with('success', "✅ Kupon valid! {$penerima->nama} ditandai sudah ambil.");
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            \Log::info("=== MEMULAI IMPORT DATA ===");

            // Import file
            Excel::import(new PenerimaImport, $request->file('file'));

            \Log::info("✅ File Excel berhasil diimport");

            // Tunggu sebentar untuk memastikan data tersimpan di database
            sleep(2);

            // Cek data yang baru diimport (belum ada QR)
            $penerimas = Penerima::where(function($query) {
                    $query->whereNull('qr_generated')
                          ->orWhere('qr_generated', false);
                })
                ->get();

            \Log::info("🎯 Jumlah penerima yang perlu generate QR: " . $penerimas->count());

            if ($penerimas->count() === 0) {
                \Log::warning("⚠️ Tidak ada penerima yang perlu generate QR");
                return redirect()->route('penerima.index')
                    ->with('warning', 'Data berhasil diimport, tapi tidak ada QR yang perlu dibuat (mungkin sudah ada sebelumnya).');
            }

            $successCount = 0;
            $failCount = 0;
            $failedItems = [];

            foreach ($penerimas as $penerima) {
                \Log::info("🔄 Processing: {$penerima->nama} - {$penerima->kode_unik}");
                
                // Pastikan kode_unik tidak null
                if (empty($penerima->kode_unik)) {
                    \Log::error("❌ Kode unik kosong untuk: {$penerima->nama}");
                    $penerima->kode_unik = strtoupper(Str::random(10));
                    $penerima->save();
                    \Log::info("🔧 Kode unik diperbaiki: {$penerima->kode_unik}");
                }

                // Generate QR Code sebagai SVG
                $success = $this->generateQrCodeAsSvg($penerima->kode_unik);

                if ($success) {
                    $successCount++;
                    // Tandai sudah dibuat
                    $penerima->qr_generated = true;
                    $penerima->save();
                    \Log::info("✅ QR berhasil untuk: {$penerima->kode_unik}");
                    
                    // Verifikasi file benar-benar tersimpan
                    if ($this->isQrExists($penerima->kode_unik)) {
                        \Log::info("📁 File QR SVG tersimpan di public storage");
                    } else {
                        \Log::error("❌ File QR SVG TIDAK tersimpan di public storage");
                        $successCount--;
                        $failCount++;
                        $failedItems[] = $penerima->nama . " (file tidak tersimpan)";
                    }
                } else {
                    $failCount++;
                    $failedItems[] = $penerima->nama;
                    \Log::error("❌ QR gagal untuk: {$penerima->kode_unik}");
                }
            }

            // List semua file QR di public storage setelah proses
            $qrStoragePath = public_path('storage/qrcodes');
            $qrFiles = [];
            if (file_exists($qrStoragePath)) {
                $qrFiles = scandir($qrStoragePath);
                $qrFiles = array_diff($qrFiles, ['.', '..']); // Remove . and ..
            }
            
            \Log::info("📁 File QR di public storage setelah proses: " . count($qrFiles));
            foreach ($qrFiles as $file) {
                \Log::info("   - " . $file);
            }

            \Log::info("📈 Hasil generate QR: {$successCount} sukses, {$failCount} gagal");

            // Prepare response message
            $message = "✅ Data berhasil diimport! QR Code: {$successCount} berhasil dibuat";
            
            if ($failCount > 0) {
                $message .= ", {$failCount} gagal";
                \Log::warning("⚠️ Beberapa QR gagal: " . implode(', ', $failedItems));
                
                return redirect()->route('penerima.index')
                    ->with('warning', $message)
                    ->with('failed_items', $failedItems);
            }

            return redirect()->route('penerima.index')
    ->with('success', $message);

        } catch (\Exception $e) {
            \Log::error("❌ Gagal import file: " . $e->getMessage());
            return redirect()->route('penerima.index')
                ->with('error', 'Gagal mengimport file: ' . $e->getMessage());
        }
    }

    /**
 * Generate QR Code sebagai PDF Document - FIXED
 */
private function generateQrCodeAsPdf($kode, $penerimaName)
{
    try {
        \Log::info("🎯 Generate QR PDF untuk: {$kode}");
        
        // Generate QR sebagai SVG
        $svgContent = QrCode::format('svg')
            ->size(200)
            ->backgroundColor(255, 255, 255)
            ->color(0, 0, 0)
            ->generate(url('verify/' . $kode));

        // Convert SVG ke Base64 untuk PDF
        $qrBase64 = 'data:image/svg+xml;base64,' . base64_encode($svgContent);

        // Data untuk PDF
        $data = [
            'kode' => $kode,
            'nama' => $penerimaName,
            'qr_base64' => $qrBase64, // Gunakan base64 instead of raw SVG
            'verify_url' => url('verify/' . $kode),
            'tanggal' => now()->format('d/m/Y')
        ];

        // Generate PDF
        $pdf = Pdf::loadView('pdf.qr_code', $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'sans-serif'
            ]);
        
        // Path untuk menyimpan PDF
        $pdfStoragePath = public_path('storage/qrcodes_pdf');
        
        // Buat folder jika belum ada
        if (!file_exists($pdfStoragePath)) {
            mkdir($pdfStoragePath, 0755, true);
            \Log::info("📁 Folder PDF dibuat: {$pdfStoragePath}");
        }

        // Simpan PDF
        $pdfFilePath = $pdfStoragePath . '/' . $kode . '.pdf';
        $pdf->save($pdfFilePath);

        // Verifikasi file tersimpan
        if (file_exists($pdfFilePath)) {
            $fileSize = filesize($pdfFilePath);
            \Log::info("✅ QR PDF berhasil disimpan di: {$pdfFilePath} ({$fileSize} bytes)");
            return $pdfFilePath;
        } else {
            \Log::error("❌ Gagal menyimpan QR PDF di: {$pdfFilePath}");
            return false;
        }

    } catch (\Exception $e) {
        \Log::error("💥 ERROR dalam generateQrCodeAsPdf: " . $e->getMessage());
        return false;
    }
}

    /**
     * Method untuk kirim WhatsApp dengan Document (PDF)
     */
    public function sendWhatsAppWithDocument($id)
    {
        $penerima = Penerima::findOrFail($id);

        // Format nomor WhatsApp
        $no_hp = preg_replace('/\D/', '', $penerima->no_hp);
        if (Str::startsWith($no_hp, '0')) {
            $no_hp = '62' . substr($no_hp, 1);
        } elseif (Str::startsWith($no_hp, '8')) {
            $no_hp = '62' . $no_hp;
        }

        // Generate PDF document
        $pdfPath = $this->generateQrCodeAsPdf($penerima->kode_unik, $penerima->nama);
        
        if (!$pdfPath) {
            return back()->with('error', 'Gagal generate PDF QR Code.');
        }

        // Pesan yang akan dikirim
        $pesan = "Assalamualaikum, *{$penerima->nama}* 🙏\n\n"
               . "🎁 *KUPON KURBAN ANDA* 🎁\n\n"
               . "📄 *File PDF QR Code* sudah terlampir.\n\n"
               . "📋 *Cara Pakai:*\n"
               . "1. Download file PDF ini\n"
               . "2. Simpan di HP Anda\n"
               . "3. Tunjukkan QR code saat penukaran kupon\n\n"
               
               
               . "Terima kasih atas partisipasinya!";

        try {
            $response = Http::post('http://localhost:3000/send-document', [
                'number' => $no_hp,
                'message' => $pesan,
                'document' => $pdfPath,
                'filename' => 'QR_Code_Kurban_' . $penerima->nama . '.pdf'
            ]);

            if ($response->successful()) {
                return back()->with('success', "PDF QR Code berhasil dikirim via WhatsApp ke {$penerima->nama}");
            } else {
                return back()->with('error', 'Gagal mengirim document WhatsApp.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Method untuk kirim WhatsApp dengan SVG
     */
    public function sendWhatsAppWithSvg($id)
    {
        $penerima = Penerima::findOrFail($id);

        // Format nomor WhatsApp
        $no_hp = preg_replace('/\D/', '', $penerima->no_hp);
        if (Str::startsWith($no_hp, '0')) {
            $no_hp = '62' . substr($no_hp, 1);
        } elseif (Str::startsWith($no_hp, '8')) {
            $no_hp = '62' . $no_hp;
        }

        // Path file SVG
        $svgPath = public_path('storage/qrcodes/' . $penerima->kode_unik . '.svg');
        
        if (!file_exists($svgPath)) {
            // Generate SVG jika belum ada
            $this->generateQrCodeAsSvg($penerima->kode_unik);
        }

        if (!file_exists($svgPath)) {
            return back()->with('error', 'File SVG QR Code tidak ditemukan.');
        }

        // Pesan yang akan dikirim
        $pesan = "Assalamualaikum, *{$penerima->nama}* 🙏\n\n"
               . "🎁 *KUPON KURBAN ANDA* 🎁\n\n"
               . "🖼️ *File SVG QR Code* sudah terlampir.\n\n"
               . "📋 *Cara Pakai:*\n"
               . "1. Download file SVG ini\n"
               . "2. Simpan di HP Anda\n"
               . "3. Tunjukkan QR code saat penukaran kupon\n\n"
               . "🔗 *Link verifikasi:*\n"
               . url('verify/' . $penerima->kode_unik) . "\n\n"
               . "Terima kasih atas partisipasinya!";

        try {
            $response = Http::post('http://localhost:3000/send-document', [
                'number' => $no_hp,
                'message' => $pesan,
                'document' => $svgPath,
                'filename' => 'QR_Code_Kurban_' . $penerima->nama . '.svg'
            ]);

            if ($response->successful()) {
                return back()->with('success', "SVG QR Code berhasil dikirim via WhatsApp ke {$penerima->nama}");
            } else {
                return back()->with('error', 'Gagal mengirim document WhatsApp.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function sendWhatsApp($id)
    {
        $penerima = Penerima::findOrFail($id);

        // Format nomor WhatsApp
        $no_hp = preg_replace('/\D/', '', $penerima->no_hp);
        if (Str::startsWith($no_hp, '0')) {
            $no_hp = '62' . substr($no_hp, 1);
        } elseif (Str::startsWith($no_hp, '8')) {
            $no_hp = '62' . $no_hp;
        }

        // URL untuk verifikasi
        $verifyUrl = url('/verify/' . $penerima->kode_unik);
        
        // URL untuk download QR code
        $downloadUrl = url('/download-qr/' . $penerima->kode_unik);

        // Pesan teks yang akan dikirim
        $pesan = "Assalamualaikum, *{$penerima->nama}* 🙏\n\n"
               . "Anda telah terdaftar sebagai penerima *Kupon Kurban*.\n\n"
               . "📲 *Cara Verifikasi:*\n"
               . "1. Download QR code di link berikut:\n"
               . "   {$downloadUrl}\n"
               . "2. Scan QR code tersebut saat penukaran kupon\n\n"
               . "🔗 *Atau klik link berikut untuk verifikasi:*\n"
               . "{$verifyUrl}\n\n"
               . "Terima kasih. 🎁";

        try {
            $response = Http::post('http://localhost:3000/send-message', [
                'number' => $no_hp,
                'message' => $pesan,
                // Opsional: tetap kirim gambar sebagai preview
                'image' => $this->getQrImageUrl($penerima->kode_unik),
            ]);

            if ($response->successful()) {
                return back()->with('success', "Pesan WhatsApp berhasil dikirim ke {$penerima->nama}");
            } else {
                return back()->with('error', 'Gagal mengirim pesan WhatsApp.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Method untuk download QR code
     */
    public function downloadQr($kode)
    {
        $penerima = Penerima::where('kode_unik', $kode)->first();

        if (!$penerima) {
            return response()->json(['error' => 'QR code tidak ditemukan'], 404);
        }

        // Cek file QR code di public storage
        $qrFileSvg = public_path('storage/qrcodes/' . $kode . '.svg');

        if (file_exists($qrFileSvg)) {
            $filePath = $qrFileSvg;
            $fileName = 'QR_Code_' . $penerima->nama . '.svg';
            $mimeType = 'image/svg+xml';
        } else {
            // Generate QR code jika belum ada
            $this->generateQrCodeAsSvg($kode);
            
            if (file_exists($qrFileSvg)) {
                $filePath = $qrFileSvg;
                $fileName = 'QR_Code_' . $penerima->nama . '.svg';
                $mimeType = 'image/svg+xml';
            } else {
                return response()->json(['error' => 'Gagal generate QR code'], 500);
            }
        }

        // Return file untuk download
        return response()->download($filePath, $fileName, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
        ]);
    }

    /**
     * Method untuk view QR code di browser
     */
    public function viewQr($kode)
    {
        $penerima = Penerima::where('kode_unik', $kode)->first();

        if (!$penerima) {
            abort(404, 'QR code tidak ditemukan');
        }

        // Cek file QR code di public storage
        $qrFileSvg = 'storage/qrcodes/' . $kode . '.svg';

        if (file_exists(public_path($qrFileSvg))) {
            $fileUrl = asset($qrFileSvg);
        } else {
            // Generate QR code jika belum ada
            $this->generateQrCodeAsSvg($kode);
            $fileUrl = asset($qrFileSvg);
        }

        return view('penerima.view_qr', [
            'penerima' => $penerima,
            'qrUrl' => $fileUrl,
            'downloadUrl' => url('/download-qr/' . $kode)
        ]);
    }

    /**
     * Helper method untuk mendapatkan URL gambar QR
     */
    private function getQrImageUrl($kode)
    {
        $qrFileSvg = 'storage/qrcodes/' . $kode . '.svg';

        if (file_exists(public_path($qrFileSvg))) {
            return asset($qrFileSvg);
        } else {
            return null;
        }
    }

    /**
     * Method untuk kirim WhatsApp dengan opsi download
     */
    public function sendWhatsAppWithDownload($id)
    {
        $penerima = Penerima::findOrFail($id);

        // Format nomor WhatsApp
        $no_hp = preg_replace('/\D/', '', $penerima->no_hp);
        if (Str::startsWith($no_hp, '0')) {
            $no_hp = '62' . substr($no_hp, 1);
        } elseif (Str::startsWith($no_hp, '8')) {
            $no_hp = '62' . $no_hp;
        }

        // URL untuk download QR code
        $downloadUrl = url('/download-qr/' . $penerima->kode_unik);
        $viewUrl = url('/view-qr/' . $penerima->kode_unik);

        // Pesan dengan emphasis pada download
        $pesan = "Assalamualaikum, *{$penerima->nama}* 🙏\n\n"
               . "🎁 *KUPON KURBAN ANDA* 🎁\n\n"
               . "📲 *DOWNLOAD QR CODE:*\n"
               . "{$downloadUrl}\n\n"
               . "📋 *Cara Pakai:*\n"
               . "1. Download QR code di link atas\n"
               . "2. Simpan di galeri HP Anda\n"
               . "3. Tunjukkan saat penukaran kupon\n\n"
               . "🔗 *Atau klik link berikut:*\n"
               . "{$viewUrl}\n\n"
               . "Terima kasih atas partisipasinya!";

        try {
            $response = Http::post('http://localhost:3000/send-message', [
                'number' => $no_hp,
                'message' => $pesan,
            ]);

            if ($response->successful()) {
                return back()->with('success', "Pesan WhatsApp dengan link download berhasil dikirim ke {$penerima->nama}");
            } else {
                return back()->with('error', 'Gagal mengirim pesan WhatsApp.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Method untuk cek storage setup
     */
    public function checkStorageSetup()
    {
        $storagePath = public_path('storage/qrcodes');
        $results = [
            'storage_path' => $storagePath,
            'storage_exists' => file_exists($storagePath),
            'storage_writable' => is_writable($storagePath),
        ];

        // Coba buat folder jika belum ada
        if (!file_exists($storagePath)) {
            $created = mkdir($storagePath, 0755, true);
            $results['folder_created'] = $created;
        }

        // Coba buat test file
        $testFile = $storagePath . '/test.txt';
        $testResult = file_put_contents($testFile, 'test');
        $results['can_create_file'] = ($testResult !== false);
        
        if ($results['can_create_file']) {
            unlink($testFile); // cleanup
        }

        return response()->json($results);
    }

    /**
     * Method untuk test generate QR code
     */
    public function testGenerateQr($kode = null)
    {
        if (!$kode) {
            $kode = 'TEST_' . strtoupper(Str::random(8));
        }
        
        \Log::info("=== 🧪 TEST GENERATE QR SVG UNTUK KODE: {$kode} ===");
        
        // Test generate QR
        $result = $this->generateQrCodeAsSvg($kode);
        
        // Cek file exists di public storage
        $svgExists = file_exists(public_path('storage/qrcodes/' . $kode . '.svg'));
        
        // List files in directory
        $qrStoragePath = public_path('storage/qrcodes');
        $files = [];
        if (file_exists($qrStoragePath)) {
            $files = scandir($qrStoragePath);
            $files = array_diff($files, ['.', '..']); // Remove . and ..
        }
        
        \Log::info("=== HASIL TEST ===");
        \Log::info("Result generate: " . ($result ? 'SUKSES' : 'GAGAL'));
        \Log::info("File SVG exists: " . ($svgExists ? 'YA' : 'TIDAK'));
        \Log::info("Files in directory: " . json_encode(array_values($files)));
        
        return response()->json([
            'kode' => $kode,
            'generate_result' => $result,
            'svg_exists' => $svgExists,
            'files_in_directory' => array_values($files),
            'storage_path' => public_path('storage/qrcodes'),
            'qr_url' => $svgExists ? asset('storage/qrcodes/' . $kode . '.svg') : null
        ]);
    }

    /**
 * Method untuk print multiple QR codes
 */
/**
 * Method untuk print multiple QR codes dengan SVG
 */
public function printMultipleQr(Request $request)
{
    $selectedIds = $request->input('selected_ids', []);
    
    if (empty($selectedIds)) {
        return back()->with('error', 'Pilih minimal satu penerima untuk dicetak.');
    }
    
    $penerimas = Penerima::whereIn('id', $selectedIds)->get();
    
    $qrData = [];
    foreach ($penerimas as $penerima) {
        // Generate QR code sebagai SVG
        $svgContent = QrCode::format('svg')
            ->size(150) // Size lebih kecil untuk multiple
            ->backgroundColor(255, 255, 255)
            ->color(0, 0, 0)
            ->generate(url('verify/' . $penerima->kode_unik));
        
        // Convert SVG ke base64 untuk keamanan printing
        $qrBase64 = 'data:image/svg+xml;base64,' . base64_encode($svgContent);
        
        $qrData[] = [
            'penerima' => $penerima,
            'qrBase64' => $qrBase64,
            'svgContent' => $svgContent // Simpan juga SVG content sebagai backup
        ];
    }
    
    return view('penerima.print_multiple_qr', compact('qrData'));
}

/**
 * Method untuk print semua QR codes dengan SVG
 */
public function printAllQr()
{
    $penerimas = Penerima::all();
    
    $qrData = [];
    foreach ($penerimas as $penerima) {
        // Generate QR code sebagai SVG
        $svgContent = QrCode::format('svg')
            ->size(150)
            ->backgroundColor(255, 255, 255)
            ->color(0, 0, 0)
            ->generate(url('verify/' . $penerima->kode_unik));
        
        // Convert SVG ke base64
        $qrBase64 = 'data:image/svg+xml;base64,' . base64_encode($svgContent);
        
        $qrData[] = [
            'penerima' => $penerima,
            'qrBase64' => $qrBase64,
            'svgContent' => $svgContent
        ];
    }
    
    return view('penerima.print_multiple_qr', compact('qrData'));
}

/**
 * Method alternatif dengan PNG fallback
 */
public function printMultipleQrBackup(Request $request)
{
    $selectedIds = $request->input('selected_ids', []);
    
    if (empty($selectedIds)) {
        return back()->with('error', 'Pilih minimal satu penerima untuk dicetak.');
    }
    
    $penerimas = Penerima::whereIn('id', $selectedIds)->get();
    
    $qrData = [];
    foreach ($penerimas as $penerima) {
        try {
            // Coba SVG dulu
            $svgContent = QrCode::format('svg')
                ->size(150)
                ->backgroundColor(255, 255, 255)
                ->color(0, 0, 0)
                ->generate(url('verify/' . $penerima->kode_unik));
            
            $qrBase64 = 'data:image/svg+xml;base64,' . base64_encode($svgContent);
            $format = 'svg';
            
        } catch (\Exception $e) {
            // Fallback ke PNG jika SVG error
            \Log::warning("SVG generation failed, falling back to PNG for: " . $penerima->kode_unik);
            
            $pngContent = QrCode::format('png')
                ->size(150)
                ->backgroundColor(255, 255, 255)
                ->color(0, 0, 0)
                ->generate(url('verify/' . $penerima->kode_unik));
            
            $qrBase64 = 'data:image/png;base64,' . base64_encode($pngContent);
            $format = 'png';
        }
        
        $qrData[] = [
            'penerima' => $penerima,
            'qrBase64' => $qrBase64,
            'format' => $format
        ];
    }
    
    return view('penerima.print_multiple_qr', compact('qrData'));
}
}