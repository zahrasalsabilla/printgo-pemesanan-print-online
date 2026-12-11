@extends('layout')
@section('judul', 'Login Admin')
@section('isi')
<div style="max-width:420px;margin:48px auto">
    <h1>Login admin</h1>
    <form method="POST" action="{{ route('login.proses') }}" class="kotak">
        @csrf
        @error('email') <div class="alert err">{{ $message }}</div> @enderror
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>
        <p><button class="btn" type="submit">Masuk</button></p>
    </form>
</div>
@endsection