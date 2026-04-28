@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Secure Comment</h3>

   <form method="POST" action="{{ route('comment.store') }}">
    @csrf

        <input type="text" name="name" placeholder="Nama" class="form-control mb-2">
        <textarea name="comment" placeholder="Komentar" class="form-control mb-2"></textarea>

        <button class="btn btn-primary">Kirim</button>
    </form>

    @isset($comment)
        <div class="alert alert-success mt-3">
            <strong>{{ $name }}</strong><br>
            {{ $comment }}
        </div>
    @endisset
</div>
@endsection
