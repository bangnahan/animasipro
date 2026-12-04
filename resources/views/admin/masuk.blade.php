@extends('admin.layout')
@section('judul', 'Masuk — Panel Animasipro')
@section('isi')
<div style="max-width:380px;margin:8vh auto 0">
  <div class="card">
    <h2 style="margin:0 0 4px">Masuk</h2>
    <p class="muted" style="margin:0 0 18px">Panel transaksi Animasipro.</p>
    @if ($errors->any())
      <div class="notice galat">{{ $errors->first() }}</div>
    @endif
    <form method="post" action="{{ route('masuk.kirim') }}">
      @csrf
      <label style="display:block;margin-bottom:12px">
        <span class="muted" style="font-size:13px">Email</span>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
      </label>
      <label style="display:block;margin-bottom:16px">
        <span class="muted" style="font-size:13px">Kata sandi</span>
        <input type="password" name="password" required autocomplete="current-password">
      </label>
      <label style="display:flex;gap:8px;align-items:center;margin-bottom:16px;font-size:14px">
        <input type="checkbox" name="ingat" value="1" style="width:auto"> Ingat saya
      </label>
      <button class="btn-primary" type="submit" style="width:100%">Masuk</button>
    </form>
  </div>
</div>
@endsection
