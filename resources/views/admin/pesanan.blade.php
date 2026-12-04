@extends('admin.layout')
@section('judul', 'Pesanan — Animasipro')
@section('isi')
<div class="grid">
  <div class="stat"><span>Total pesanan</span><b>{{ number_format($ringkas['total'], 0, ',', '.') }}</b></div>
  <div class="stat"><span>Lunas</span><b>{{ number_format($ringkas['paid'], 0, ',', '.') }}</b></div>
  <div class="stat"><span>Menunggu bayar</span><b>{{ number_format($ringkas['pending'], 0, ',', '.') }}</b></div>
  <div class="stat"><span>Lunas hari ini</span><b>{{ number_format($ringkas['hari_ini'], 0, ',', '.') }}</b></div>
  <div class="stat"><span>Omzet lunas</span><b>Rp{{ number_format($ringkas['omzet'], 0, ',', '.') }}</b></div>
</div>

<div class="card">
  <form method="get" action="{{ route('admin.pesanan') }}" style="display:flex;gap:10px;flex-wrap:wrap">
    <input type="search" name="q" value="{{ $q }}" placeholder="Cari ref, nama, email, kode" style="flex:1;min-width:220px">
    <select name="status" style="padding:10px 12px;border:1px solid var(--line);border-radius:9px;background:#fff">
      <option value="">Semua status</option>
      @foreach (['paid' => 'Lunas', 'pending' => 'Menunggu', 'expired' => 'Kedaluwarsa', 'failed' => 'Gagal'] as $val => $label)
        <option value="{{ $val }}" @selected($status === $val)>{{ $label }}</option>
      @endforeach
    </select>
    <button class="btn-primary" type="submit">Cari</button>
    @if ($q !== '' || $status !== '')
      <a class="btn" href="{{ route('admin.pesanan') }}">Bersihkan</a>
    @endif
  </form>
</div>

<div class="card" style="padding:0">
  @if ($orders->isEmpty())
    <div class="kosong">Belum ada pesanan yang cocok.</div>
  @else
    <table>
      <thead><tr>
        <th>Referensi</th><th>Pembeli</th><th>Nominal</th><th>Status</th><th>Kode</th><th>Waktu</th>
      </tr></thead>
      <tbody>
      @foreach ($orders as $o)
        <tr>
          <td class="mono"><a href="{{ route('admin.pesanan.detail', $o) }}">{{ $o->merchant_ref }}</a></td>
          <td>{{ $o->name }}<br><span class="muted" style="font-size:13px">{{ $o->email }}</span></td>
          <td>Rp{{ number_format($o->amount, 0, ',', '.') }}</td>
          <td><span class="tag {{ $o->status }}">{{ ['paid'=>'Lunas','pending'=>'Menunggu','expired'=>'Kedaluwarsa','failed'=>'Gagal'][$o->status] ?? $o->status }}</span></td>
          <td class="mono">{{ $o->access_code ?: '—' }}</td>
          <td class="muted" style="font-size:13px">{{ ($o->paid_at ?? $o->created_at)?->format('d M Y H:i') }}</td>
        </tr>
      @endforeach
      </tbody>
    </table>
  @endif
</div>

@if ($orders->hasPages())
  <div class="pager">
    @if ($orders->onFirstPage())<span>&laquo;</span>@else<a href="{{ $orders->previousPageUrl() }}">&laquo;</a>@endif
    <span class="aktif">{{ $orders->currentPage() }}</span>
    <span class="muted">dari {{ $orders->lastPage() }}</span>
    @if ($orders->hasMorePages())<a href="{{ $orders->nextPageUrl() }}">&raquo;</a>@endif
  </div>
@endif
@endsection
