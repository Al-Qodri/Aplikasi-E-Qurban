import makeWASocket, { useMultiFileAuthState, DisconnectReason, fetchLatestBaileysVersion } from '@whiskeysockets/baileys';
import qrcode from 'qrcode-terminal';
import express from 'express';
import path from "path";
import fs from "fs";

const app = express();
app.use(express.json());

let sock = null;

// Logger dummy
const compatibleLogger = {
    level: 'silent',
    child: function() { return this; },
    trace() {}, debug() {}, info() {}, warn() {}, error() {}, fatal() {}
};

// ===== Fungsi koneksi ke WhatsApp =====
async function connectToWhatsApp() {
    try {
        const { state, saveCreds } = await useMultiFileAuthState('./auth_info');
        const { version } = await fetchLatestBaileysVersion();
        
        sock = makeWASocket({
            version,
            auth: state,
            logger: compatibleLogger,
            printQRInTerminal: true
        });

        sock.ev.on('creds.update', saveCreds);

        sock.ev.on('connection.update', (update) => {
            const { connection, lastDisconnect, qr } = update;
            
            if (qr) {
                console.log('📱 Scan QR Code berikut untuk login:');
                qrcode.generate(qr, { small: true });
            }

            if (connection === 'close') {
                const shouldReconnect = lastDisconnect.error?.output?.statusCode !== DisconnectReason.loggedOut;
                console.log('❌ Koneksi terputus, reconnect:', shouldReconnect);
                if (shouldReconnect) setTimeout(connectToWhatsApp, 3000);
            } else if (connection === 'open') {
                console.log('✅ Terhubung ke WhatsApp!');
            }
        });

    } catch (error) {
        console.error('Error connecting to WhatsApp:', error);
        setTimeout(connectToWhatsApp, 5000);
    }
}

connectToWhatsApp();

// ===== Endpoint API untuk kirim pesan =====
app.post("/send-message", async (req, res) => {
    try {
        const { number, message, image } = req.body;
        
        if (!number || !message) {
            return res.status(400).json({ success: false, error: "Nomor dan pesan wajib diisi" });
        }

        if (!sock) {
            return res.status(500).json({ success: false, error: "Bot WhatsApp belum terhubung" });
        }

        // Format nomor ke JID
        let cleaned = number.replace(/\D/g, '');
        if (cleaned.startsWith('0')) cleaned = '62' + cleaned.substring(1);
        const jid = cleaned + "@s.whatsapp.net";

        // Kirim pesan
        if (image) {
            if (image.startsWith("http")) {
                await sock.sendMessage(jid, {
                    image: { url: image },
                    caption: message,
                });
            } else {
                const filePath = path.resolve(image);
                if (fs.existsSync(filePath)) {
                    await sock.sendMessage(jid, {
                        image: fs.readFileSync(filePath),
                        caption: message,
                    });
                } else {
                    console.error("❌ File tidak ditemukan:", filePath);
                    return res.status(404).json({ success: false, error: "File gambar tidak ditemukan" });
                }
            }
        } else {
            await sock.sendMessage(jid, { text: message });
        }

        res.json({ success: true, message: `Pesan terkirim ke ${number}` });

    } catch (err) {
        console.error("Error mengirim pesan:", err);
        res.status(500).json({ success: false, error: err.message });
    }
});

// ===== Endpoint BARU untuk kirim document (PDF/SVG) - FIXED =====
app.post("/send-document", async (req, res) => {
    try {
        const { number, message, document, filename } = req.body;
        
        console.log("📄 Request send-document:", { number, document, filename });
        
        if (!number || !message || !document) {
            return res.status(400).json({ 
                success: false, 
                error: "Nomor, pesan, dan document wajib diisi" 
            });
        }

        if (!sock) {
            return res.status(500).json({ success: false, error: "Bot WhatsApp belum terhubung" });
        }

        // Format nomor ke JID
        let cleaned = number.replace(/\D/g, '');
        if (cleaned.startsWith('0')) cleaned = '62' + cleaned.substring(1);
        const jid = cleaned + "@s.whatsapp.net";

        // Cek file document
        const docPath = path.resolve(document);
        console.log("📁 Document path:", docPath);
        
        if (!fs.existsSync(docPath)) {
            console.error("❌ Document tidak ditemukan:", docPath);
            return res.status(404).json({ success: false, error: "File document tidak ditemukan" });
        }

        // Get file stats
        const fileStats = fs.statSync(docPath);
        console.log("📊 File stats:", {
            size: fileStats.size,
            isFile: fileStats.isFile(),
            canRead: fs.constants.R_OK ? true : false
        });

        // Tentukan mimetype berdasarkan ekstensi
        const ext = path.extname(docPath).toLowerCase();
        let mimetype = 'application/octet-stream';
        
        if (ext === '.pdf') mimetype = 'application/pdf';
        else if (ext === '.svg') mimetype = 'image/svg+xml';
        else if (ext === '.doc') mimetype = 'application/msword';
        else if (ext === '.docx') mimetype = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';

        console.log("📋 File info:", { ext, mimetype, filename });

        // Baca file sebagai buffer
        const fileBuffer = fs.readFileSync(docPath);
        console.log("✅ File berhasil dibaca, size:", fileBuffer.length, "bytes");

        // Kirim sebagai document menggunakan buffer
        await sock.sendMessage(jid, {
            document: fileBuffer,
            fileName: filename || `document${ext}`,
            mimetype: mimetype,
            caption: message
        });

        console.log(`✅ Document berhasil dikirim ke ${number}: ${docPath}`);
        res.json({ success: true, message: `Document berhasil dikirim ke ${number}` });

    } catch (err) {
        console.error("❌ Error mengirim document:", err);
        console.error("Stack trace:", err.stack);
        res.status(500).json({ success: false, error: err.message });
    }
});

// ===== Endpoint alternatif untuk kirim document dengan URL =====
app.post("/send-document-url", async (req, res) => {
    try {
        const { number, message, documentUrl, filename } = req.body;
        
        console.log("🌐 Request send-document-url:", { number, documentUrl, filename });
        
        if (!number || !message || !documentUrl) {
            return res.status(400).json({ 
                success: false, 
                error: "Nomor, pesan, dan documentUrl wajib diisi" 
            });
        }

        if (!sock) {
            return res.status(500).json({ success: false, error: "Bot WhatsApp belum terhubung" });
        }

        // Format nomor ke JID
        let cleaned = number.replace(/\D/g, '');
        if (cleaned.startsWith('0')) cleaned = '62' + cleaned.substring(1);
        const jid = cleaned + "@s.whatsapp.net";

        // Tentukan mimetype berdasarkan ekstensi
        const ext = path.extname(documentUrl).toLowerCase();
        let mimetype = 'application/octet-stream';
        
        if (ext === '.pdf') mimetype = 'application/pdf';
        else if (ext === '.svg') mimetype = 'image/svg+xml';

        console.log("📋 URL Document info:", { ext, mimetype, filename });

        // Kirim sebagai document menggunakan URL
        await sock.sendMessage(jid, {
            document: { url: documentUrl },
            fileName: filename || `document${ext}`,
            mimetype: mimetype,
            caption: message
        });

        console.log(`✅ Document URL berhasil dikirim ke ${number}`);
        res.json({ success: true, message: `Document berhasil dikirim ke ${number}` });

    } catch (err) {
        console.error("❌ Error mengirim document URL:", err);
        res.status(500).json({ success: false, error: err.message });
    }
});

// ===== Route cek status =====
app.get('/', (req, res) => {
    res.json({ 
        status: 'Bot WhatsApp API aktif', 
        connected: sock !== null,
        endpoints: [
            'POST /send-message',
            'POST /send-document', 
            'POST /send-document-url'
        ]
    });
});

// ===== Jalankan server =====
app.listen(3000, () => {
    console.log('🚀 API WhatsApp aktif di http://localhost:3000');
    console.log('📁 Endpoint tersedia:');
    console.log('   - POST /send-message (text/gambar)');
    console.log('   - POST /send-document (PDF/SVG/document)');
    console.log('   - POST /send-document-url (dari URL)');
});