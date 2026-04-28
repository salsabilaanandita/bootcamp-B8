# 📁 Lab Minggu 3 - Hari 3: CSRF Protection

## Struktur File

```
hari-3-csrf-protection/
├── app/
│   └── Http/
│       └── Controllers/
│           └── CsrfLabController.php       # Controller untuk demo CSRF
│
├── resources/views/
│   └── csrf-lab/
│       ├── index.blade.php                 # Menu lab CSRF
│       ├── how-it-works.blade.php          # Penjelasan cara kerja CSRF
│       ├── attack-demo.blade.php           # Demo serangan CSRF
│       ├── protection-demo.blade.php       # Demo CSRF protection
│       └── ajax-demo.blade.php             # CSRF untuk AJAX request
│
├── public/
│   └── attacker-simulation/
│       └── evil-page.html                  # Simulasi halaman attacker
│
├── routes/
│   └── web.php                             # Routes untuk lab
│
├── README.md
└── PANDUAN-IMPLEMENTASI.md
```

## Konsep Utama

### 🎯 Apa itu CSRF?

**Cross-Site Request Forgery** adalah serangan yang memaksa pengguna yang sudah login untuk melakukan aksi yang TIDAK DIINGINKAN pada aplikasi.

### ⚠️ Bagaimana CSRF Terjadi?

```
1. Victim login ke bank.com → Browser menyimpan session cookie
2. Victim buka tab baru, kunjungi evil.com
3. evil.com berisi hidden form yang auto-submit ke bank.com
4. Browser OTOMATIS mengirim cookie ke bank.com
5. bank.com mengira request valid (session ada!)
6. Transfer berhasil tanpa sepengetahuan victim!
```

### 🔐 Solusi: CSRF Token

```
Server generate token random → Simpan di session
Token disisipkan di setiap form → Hidden input
Saat submit, server verifikasi → Token match? OK : REJECT
Attacker tidak bisa tahu token → Same-Origin Policy
```

## Cara Implementasi

1. Copy semua file ke project Laravel
2. Register routes di `web.php`
3. Akses `/csrf-lab` untuk demo

## ⚠️ Penting

- Selalu gunakan `@csrf` di SEMUA form POST/PUT/DELETE
- Untuk AJAX, sertakan token di header atau body
- Jangan disable CSRF kecuali untuk API stateless
