const { default: makeWASocket, useMultiFileAuthState, DisconnectReason, fetchLatestBaileysVersion } = require('@whiskeysockets/baileys');
const qrcodeTerminal = require('qrcode-terminal');
const QRCode = require('qrcode');
const axios = require('axios');
const pino = require('pino');
const fs = require('fs');
const path = require('path');

// Endpoint API Chatbot Laravel
const LARAVEL_API_URL = 'http://127.0.0.1:8000/whatsapp/simulate';
const QR_STATUS_FILE = path.join(__dirname, '../public/whatsapp-qr.json');

// Helper update status file untuk dibaca halaman web
function updateStatusFile(data) {
    try {
        fs.writeFileSync(QR_STATUS_FILE, JSON.stringify(data, null, 2));
    } catch (e) {
        console.error('Gagal menulis status QR:', e.message);
    }
}

async function startBot() {
    console.log('\n======================================================');
    console.log('🤖 CHATBOT WHATSAPP WARUNG (BAWARA / RETAILCORE)');
    console.log('======================================================');
    console.log('Menginisialisasi sesi WhatsApp Multi-Device...');

    updateStatusFile({
        status: 'initializing',
        message: 'Menginisialisasi robot WhatsApp...',
        timestamp: Date.now()
    });

    const sessionDir = path.join(__dirname, 'session');
    const { state, saveCreds } = await useMultiFileAuthState(sessionDir);
    const { version, isLatest } = await fetchLatestBaileysVersion();
    console.log(`Versi Baileys: v${version.join('.')} (Latest: ${isLatest})`);

    const sock = makeWASocket({
        version,
        logger: pino({ level: 'silent' }),
        printQRInTerminal: false,
        auth: state,
        browser: ['RetailCore Bot', 'Chrome', '1.0.0'],
    });

    sock.ev.on('creds.update', saveCreds);

    // Tangani Event Koneksi & QR Code
    sock.ev.on('connection.update', async (update) => {
        const { connection, lastDisconnect, qr } = update;

        if (qr) {
            console.log('\n👉 SILAKAN SCAN QR CODE BERIKUT DENGAN WHATSAPP ANDA:');
            console.log('1. Buka WhatsApp di HP Anda (Nomor 082125198230)');
            console.log('2. Buka Menu Titik 3 / Setelan > Perangkat Tertaut (Linked Devices)');
            console.log('3. Klik "Tautkan Perangkat" lalu arahkan kamera ke QR Code di bawah:\n');
            qrcodeTerminal.generate(qr, { small: true });

            // Generate Base64 Image untuk ditampilkan di Web Browser
            try {
                const qrDataUrl = await QRCode.toDataURL(qr, { margin: 2, scale: 8 });
                updateStatusFile({
                    status: 'scan_needed',
                    qr_image: qrDataUrl,
                    message: 'Silakan scan QR code di bawah menggunakan WhatsApp HP 082125198230',
                    timestamp: Date.now()
                });
            } catch (err) {
                console.error('Gagal membuat QR Image:', err.message);
            }
        }

        if (connection === 'close') {
            const statusCode = (lastDisconnect?.error)?.output?.statusCode;
            const shouldReconnect = statusCode !== DisconnectReason.loggedOut;
            console.log('Koneksi terputus. Status code:', statusCode, 'Mencoba koneksi ulang:', shouldReconnect);

            updateStatusFile({
                status: 'disconnected',
                message: 'Koneksi WhatsApp terputus. Mencoba menghubungkan kembali...',
                timestamp: Date.now()
            });

            if (shouldReconnect) {
                setTimeout(startBot, 3000);
            } else {
                console.log('Sesi keluar (Logged out). Silakan scan ulang.');
                // Hapus sesi lama jika logged out
                try {
                    fs.rmSync(sessionDir, { recursive: true, force: true });
                } catch (e) {}
                setTimeout(startBot, 2000);
            }
        } else if (connection === 'open') {
            console.log('\n======================================================');
            console.log('✅ BOT WHATSAPP BERHASIL TERHUBUNG & AKTIF 100%!');
            console.log('Nomor WhatsApp: 0821-2519-8230');
            console.log('Status: Siap membalas otomatis chat pelanggan & cek stok!');
            console.log('======================================================\n');

            updateStatusFile({
                status: 'connected',
                phone: '0821-2519-8230',
                message: 'Terhubung ke WhatsApp & siap membalas otomatis!',
                timestamp: Date.now()
            });
        }
    });

    // Tangani Pesan Masuk (Auto-Reply Engine)
    sock.ev.on('messages.upsert', async ({ messages, type }) => {
        if (type !== 'notify') return;

        for (const msg of messages) {
            if (!msg.message) continue;

            const remoteJid = msg.key.remoteJid;
            // Abaikan status broadcast / stories
            if (remoteJid.endsWith('@broadcast') || remoteJid.includes('status')) continue;

            // Ambil teks pesan
            const text = msg.message.conversation ||
                         msg.message.extendedTextMessage?.text ||
                         msg.message.imageMessage?.caption ||
                         '';

            if (!text || !text.trim()) continue;

            // Hindari looping balasan jika pesan berasal dari bot sendiri
            const isBotReply = text.startsWith('🏪 *SELAMAT') ||
                               text.startsWith('📦 *HASIL') ||
                               text.startsWith('📦 *INFORMASI') ||
                               text.startsWith('💳 *REKENING') ||
                               text.startsWith('🕒 *JAM') ||
                               text.startsWith('🎁 *PROMO') ||
                               text.startsWith('📋 *RINCIAN') ||
                               text.startsWith('🤖 *CHATBOT') ||
                               text.startsWith('✅ *TAGIHAN') ||
                               text.startsWith('❌ *PRODUK');

            if (isBotReply) continue;

            const sender = msg.key.participant || remoteJid;
            console.log(`\n[📩 Chat Masuk] Dari: ${sender}`);
            console.log(`[💬 Pesan]: "${text}"`);

            try {
                // Tampilkan efek sedang mengetik (Typing...) di WhatsApp
                await sock.sendPresenceUpdate('composing', remoteJid);

                // Kirim pesan ke API Laravel untuk diproses
                const response = await axios.post(LARAVEL_API_URL, {
                    message: text
                }, {
                    headers: { 'Accept': 'application/json' },
                    timeout: 8000
                });

                const botReply = response.data?.bot_reply;

                if (botReply) {
                    // Beri jeda 600ms agar terasa natural layaknya manusia
                    await new Promise(res => setTimeout(res, 600));

                    // Kirim balasan otomatis langsung ke WhatsApp pengirim
                    await sock.sendMessage(remoteJid, {
                        text: botReply
                    }, { quoted: msg });

                    console.log(`[📤 Terbalas Otomatis ke ${remoteJid}]`);
                    console.log(`[🤖 Jawaban]: ${botReply.substring(0, 80)}...\n`);
                }
            } catch (err) {
                console.error('[❌ Error Auto-Reply]:', err.message);
                if (err.code === 'ECONNREFUSED') {
                    console.error('Pastikan server Laravel berjalan di http://127.0.0.1:8000 (php artisan serve)!');
                }
            } finally {
                await sock.sendPresenceUpdate('paused', remoteJid);
            }
        }
    });
}

startBot().catch((err) => {
    console.error('[❌ Gagal memulai Bot WhatsApp]:', err);
    process.exit(1);
});
