@extends('layouts.app')

@section('title', 'Vulnerable Search - XSS Test')

@section('content')
<div class="container py-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>
                <i class="bi bi-search text-danger"></i> Vulnerable Search
            </h2>
            <!-- <div class="alert alert-danger" role="alert">
                <strong><i class="bi bi-exclamation-triangle-fill"></i> PERINGATAN:</strong> 
                Halaman ini vulnerable dengan sengaja untuk demonstrasi XSS!
            </div> -->
        </div>
        <a href="{{ route('security-testing.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    {{-- Search Form --}}
    <div class="row justify-content-center mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-search"></i> Search Form
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('vulnerable.search') }}">
                        <div class="input-group">
                            <input type="text" 
                                   class="form-control form-control-lg" 
                                   name="q" 
                                   value="{{ $query }}" 
                                   placeholder="Masukkan kata kunci pencarian...">
                            <button class="btn btn-primary btn-lg" type="submit">
                                <i class="bi bi-search"></i> Cari
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(!empty($query))
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="bi bi-exclamation-triangle-fill"></i> 
                        </h5>
                        <small class="text-muted">
                            <strong>Vulnerable:</strong> 
                        </small>
                    </div>
                    <div class="card-body">
                        @if(count($results) > 0)
                            <p class="mb-3">Ditemukan {{ count($results) }} hasil untuk: <strong>{{ $query }}</strong></p>
                            
                            <div class="list-group">
                                @foreach($results as $index => $result)
                                    <div class="list-group-item">
                                        <h6 class="mb-1">{{ $result['title'] }}</h6>
                                        <p class="mb-1">{{ $result['description'] }}</p>
                                        <small class="text-muted">Hasil #{{ $index + 1 }}</small>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Tidak ada hasil ditemukan untuk: <strong>{{$query}}</strong>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- XSS Test Payloads --}}
    <div class="row justify-content-center mt-4">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-code-slash"></i> XSS Test Payloads
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-3">Coba salah satu payload XSS berikut untuk menguji kerentanan:</p>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <h6>Basic XSS:</h6>
                            <div class="list-group list-group-flush">
                                <div class="list-group-item">
                                    <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code>
                                    <a href="{{ route('vulnerable.search', ['q' => '<script>alert(\'XSS\')</script>']) }}" 
                                       class="btn btn-sm btn-outline-danger ms-2">Test</a>
                                </div>
                                <div class="list-group-item">
                                    <code>&lt;img src=x onerror=alert('XSS')&gt;</code>
                                    <a href="{{ route('vulnerable.search', ['q' => '<img src=x onerror=alert(\'XSS\')>']) }}" 
                                       class="btn btn-sm btn-outline-danger ms-2">Test</a>
                                </div>
                                <div class="list-group-item">
                                    <code>&lt;svg onload=alert('XSS')&gt;</code>
                                    <a href="{{ route('vulnerable.search', ['q' => '<svg onload=alert(\'XSS\')>']) }}" 
                                       class="btn btn-sm btn-outline-danger ms-2">Test</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6>Advanced XSS:</h6>
                            <div class="list-group list-group-flush">
                                <div class="list-group-item">
                                    <code>&lt;iframe src="javascript:alert('XSS')"&gt;</code>
                                    <a href="{{ route('vulnerable.search', ['q' => '<iframe src=\"javascript:alert(\'XSS\')\">']) }}" 
                                       class="btn btn-sm btn-outline-danger ms-2">Test</a>
                                </div>
                                <div class="list-group-item">
                                    <code>&lt;body onload=alert('XSS')&gt;</code>
                                    <a href="{{ route('vulnerable.search', ['q' => '<body onload=alert(\'XSS\')>']) }}" 
                                       class="btn btn-sm btn-outline-danger ms-2">Test</a>
                                </div>
                                <div class="list-group-item">
                                    <code>javascript:alert('XSS')</code>
                                    <a href="{{ route('vulnerable.search', ['q' => 'javascript:alert(\'XSS\')']) }}" 
                                       class="btn btn-sm btn-outline-danger ms-2">Test</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Security Notes --}}
    <div class="row justify-content-center mt-4">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-shield-check"></i> Cara Memperbaiki Kerentanan Ini
                    </h5>
                </div>
                <div class="card-body">
                    <h6>Masalah:</h6>
                    <ul>
                        <li>Menggunakan <code>{!! $query !!}</code> yang tidak meng-escape HTML</li>
                        <li>Input user ditampilkan langsung tanpa sanitasi</li>
                        <li>Tidak ada validasi atau filtering pada input</li>
                    </ul>

                    <h6 class="mt-3">Solusi:</h6>
                    <ol>
                        <li><strong>Gunakan Blade Escaping:</strong> Ganti <code>{!! $query !!}</code> dengan <code>{{ $query }}</code></li>
                        <li><strong>Input Validation:</strong> Tambahkan validasi dan sanitasi pada input</li>
                        <li><strong>HTML Purifier:</strong> Gunakan library seperti HTML Purifier untuk membersihkan HTML</li>
                        <li><strong>CSP Headers:</strong> Implementasikan Content Security Policy headers</li>
                    </ol>

                    <div class="mt-3">
                        <h6>Contoh Kode Aman:</h6>
                        <pre><code>// Di Controller:
$query = strip_tags($request->input('q', ''));

// Di Blade Template:
{{ $query }} // Akan di-escape secara otomatis</code></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.alert-danger {
    border-left: 5px solid #dc3545;
}

.list-group-item code {
    background-color: #f8f9fa;
    padding: 2px 4px;
    border-radius: 3px;
    font-size: 0.875em;
}

pre code {
    display: block;
    background: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
    border-left: 3px solid #007bff;
}
</style>
@endpush