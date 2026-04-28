# Panduan Implementasi - Minggu 3 Hari 3: CSRF Protection

## Daftar Isi

1. [Overview](#overview)
2. [Apa itu CSRF?](#apa-itu-csrf)
3. [Step 1: Memahami Serangan CSRF](#step-1-memahami-serangan-csrf)
4. [Step 2: CSRF Token di Form](#step-2-csrf-token-di-form)
5. [Step 3: CSRF untuk AJAX](#step-3-csrf-untuk-ajax)
6. [Step 4: Exclude Routes](#step-4-exclude-routes)
7. [Testing](#testing)
8. [Checklist Keamanan](#checklist-keamanan)

---

## Overview

Hari ini kita mempelajari **CSRF (Cross-Site Request Forgery)** dan cara mencegahnya di Laravel.

### Tujuan Pembelajaran:
- Memahami apa itu CSRF attack dan cara kerjanya
- Membedakan CSRF dengan XSS
- Mengimplementasikan `@csrf` di semua form
- Menggunakan CSRF token untuk AJAX request
- Mengetahui kapan dan bagaimana exclude routes dari CSRF

---

## Apa itu CSRF?

### Definisi

**Cross-Site Request Forgery (CSRF)** adalah serangan yang memaksa pengguna yang sudah login untuk melakukan aksi yang **TIDAK DIINGINKAN** pada aplikasi web.

### Analogi Sederhana

```
Bayangkan kamu punya kunci rumah (SESSION):

1. Kamu pulang kerja, pintu terbuka otomatis (browser kirim cookie)
2. Ada orang jahat di luar (attacker website)
3. Orang jahat MENYURUH kamu ambil TV untuk diberikan padanya (hidden form)
4. Sensor pintu tetap mengenali kuncimu (session valid)
5. Rumah mengira kamu memang mau ambil TV (request diproses)

SOLUSI: Minta PIN tambahan setiap aksi penting! (CSRF Token)
```

### CSRF vs XSS

| Aspek | CSRF | XSS |
|-------|------|-----|
| Target | Browser trust pada website | Server trust pada browser |
| Kemampuan | Hanya WRITE (aksi) | READ dan WRITE |
| Login Required? | Ya | Tidak selalu |
| Protection | CSRF Token | Output Encoding |

---

## Step 1: Memahami Serangan CSRF

### Flow Serangan

```
1. Victim login ke bank.com
   → Browser menyimpan session cookie

2. Victim buka tab baru, kunjungi evil.com
   → Attacker kirim link via email/chat

3. evil.com berisi hidden form:
   <form action="https://bank.com/transfer" method="POST">
       <input name="to" value="hacker">
       <input name="amount" value="10000000">
   </form>
   <script>document.forms[0].submit();</script>

4. Browser OTOMATIS kirim cookie ke bank.com
   → Cookie selalu dikirim ke domain tujuan

5. bank.com memproses request
   → Session valid, transfer berhasil!
   → Victim kehilangan uang!
```

### Mengapa Bisa Terjadi?

1. **Browser Auto-Send Cookies** - Setiap request ke domain X, browser otomatis kirim semua cookies domain X
2. **Server Hanya Validasi Session** - Tidak verifikasi apakah user *sengaja* melakukan aksi
3. **Cross-Origin Form Submit** - Form HTML bisa submit ke domain berbeda
4. **Predictable Request** - Attacker tahu struktur request dari menganalisis target

---

## Step 2: CSRF Token di Form

### Cara Kerja CSRF Token

```
1. Server generate token random → Simpan di session
2. Token disisipkan di form → Hidden input
3. Saat submit, server validasi → Token match?
   - Match → Request diproses
   - Tidak match → 419 Page Expired
4. Attacker tidak bisa tahu token → Same-Origin Policy
```

### Implementasi di Laravel

#### Method 1: @csrf Directive (Recommended)

```blade
<form method="POST" action="/transfer">
    @csrf
    
    <input name="amount" type="number">
    <button>Transfer</button>
</form>
```

#### Method 2: csrf_field() Helper

```blade
<form method="POST">
    {{ csrf_field() }}
    ...
</form>
```

#### Method 3: Manual Hidden Input

```blade
<form method="POST">
    <input type="hidden" name="_token" value="{{ csrf_token() }}">
    ...
</form>
```

### Method Spoofing (PUT/DELETE)

HTML form hanya support GET dan POST. Untuk PUT/PATCH/DELETE:

```blade
{{-- Update --}}
<form method="POST" action="/tickets/1">
    @csrf
    @method('PUT')
    ...
</form>

{{-- Delete --}}
<form method="POST" action="/tickets/1">
    @csrf
    @method('DELETE')
    <button>Hapus</button>
</form>
```

---

## Step 3: CSRF untuk AJAX

### Step 3.1: Tambah Meta Tag

Di layout (`layouts/app.blade.php`):

```blade
<head>
    ...
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
```

### Step 3.2: Fetch API

```javascript
// Ambil token dari meta tag
const token = document.querySelector('meta[name="csrf-token"]').content;

// Kirim POST request
fetch('/api/action', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': token  // ← Penting!
    },
    body: JSON.stringify({ data: 'value' })
})
.then(response => response.json())
.then(data => console.log(data));
```

### Step 3.3: Axios Setup

```javascript
// resources/js/bootstrap.js
import axios from 'axios';

axios.defaults.headers.common['X-CSRF-TOKEN'] = 
    document.querySelector('meta[name="csrf-token"]').content;

// Sekarang semua axios request otomatis include CSRF token!
axios.post('/api/action', { data: 'value' })
    .then(response => console.log(response));
```

### Step 3.4: jQuery AJAX

```javascript
// Setup global
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Atau per-request
$.ajax({
    url: '/api/action',
    type: 'POST',
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    data: { message: 'Hello' }
});
```

---

## Step 4: Exclude Routes

### Kapan Perlu Exclude?

- **Webhook endpoints** - External service tidak punya token kita
- **API dengan token auth** - Gunakan Sanctum/Passport instead
- **Payment callbacks** - Stripe, Midtrans, dll

### Cara Exclude

```php
// app/Http/Middleware/VerifyCsrfToken.php
class VerifyCsrfToken extends Middleware
{
    protected $except = [
        'stripe/webhook',
        'api/external/*',
        'payment/callback',
    ];
}
```

### ⚠️ Peringatan

```
JANGAN exclude route sensitif seperti:
- /transfer
- /profile/update
- /settings
- /admin/*

Untuk API, gunakan token authentication (Sanctum/Passport)
bukan disable CSRF!
```

---

## Testing

### Test Case 1: Form dengan @csrf

**Langkah:**
1. Buat form dengan `@csrf`
2. Submit form
3. Cek request berhasil

**Expected:** Request berhasil diproses

### Test Case 2: Form tanpa @csrf

**Langkah:**
1. Buka DevTools
2. Hapus hidden input `_token` dari form
3. Submit form

**Expected:** Error 419 Page Expired

### Test Case 3: AJAX dengan CSRF header

**Langkah:**
1. Kirim fetch request dengan X-CSRF-TOKEN header
2. Cek response

**Expected:** Request berhasil

### Test Case 4: AJAX tanpa CSRF header

**Langkah:**
1. Kirim fetch request TANPA X-CSRF-TOKEN header
2. Cek response

**Expected:** Error 419

### Test Case 5: External Attack Simulation

**Langkah:**
1. Buat file HTML di luar project
2. Buat form yang submit ke aplikasi Laravel
3. Buka file HTML di browser

**Expected:** Error 419 (CSRF protection working)

---

## Checklist Keamanan

### ✅ Yang HARUS dilakukan:

- [ ] Semua form POST/PUT/DELETE memiliki `@csrf`
- [ ] Layout memiliki meta tag `csrf-token`
- [ ] AJAX request menyertakan X-CSRF-TOKEN header
- [ ] VerifyCsrfToken middleware aktif
- [ ] Hanya exclude route yang benar-benar perlu
- [ ] API menggunakan Sanctum/Passport, bukan disable CSRF

### ❌ Yang JANGAN dilakukan:

- [ ] Disable CSRF middleware untuk semua route
- [ ] Exclude route sensitif dari CSRF check
- [ ] Menyimpan CSRF token di localStorage
- [ ] Menggunakan GET untuk aksi yang mengubah data
- [ ] Menganggap hidden field aman tanpa CSRF

---

## Lab Files

Copy files berikut ke project Laravel:

1. `app/Http/Controllers/CsrfLabController.php`
2. `resources/views/csrf-lab/*.blade.php`
3. Tambahkan routes dari `routes/web.php`

### Akses Lab:

| Halaman | URL | Deskripsi |
|---------|-----|-----------|
| Menu | `/csrf-lab` | Overview CSRF |
| Cara Kerja | `/csrf-lab/how-it-works` | Penjelasan detail |
| Demo Serangan | `/csrf-lab/attack-demo` | Simulasi attack |
| Demo Protection | `/csrf-lab/protection-demo` | Implementasi |
| AJAX Demo | `/csrf-lab/ajax-demo` | CSRF untuk AJAX |

---

## Tugas

1. Pelajari halaman "Cara Kerja CSRF"
2. Coba simulasi serangan di "Demo Serangan"
3. Implementasi CSRF di form ticketing
4. Test AJAX dengan dan tanpa CSRF token
5. Screenshot hasil testing

**Deadline:** Sebelum pulang hari ini
