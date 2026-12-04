@extends('admin.layout')
@section('judul', $order->merchant_ref.' — Animasipro')
@section('isi')
<p><a href="{{ route('admin.pesanan') }}">&larr; Semua pesanan</a></p>

<div class="card">
  <h2 style="margin:0 0 16px" class="mono">{{ $order->merchant_ref }}</h2>
  <dl>
    <dt>Status</dt><dd><span class="tag {{ $order->status }}">{{ ['paid'=>'Lunas','pending'=>'Menunggu','expired'=>'Kedaluwarsa','failed'=>'Gagal'][$order->status] ?? $order->status }}</span></dd>
    <dt>Nama</dt><dd>{{ $order->name }}</dd>
    <dt>Email</dt><dd>{{ $order->email }}</dd>
    <dt>Nominal</dt><dd>Rp{{ number_format($order->amount, 0, ',', '.') }}</dd>
    <dt>Kode aktivasi</dt><dd class="mono">{{ $order->access_code ?: '— belum ada' }}</dd>
    <dt>Dibayar pada</dt><dd>{{ $order->paid_at?->format('d M Y H:i') ?: '—' }}</dd>
    <dt>Dibuat</dt><dd>{{ $order->created_at?->format('d M Y H:i') }}</dd>
    <dt>Metode bayar</dt><dd>{{ $order->payment_name ?: '—' }}</dd>
    <dt>Referensi Tripay</dt><dd class="mono">{{ $order->tripay_reference ?: '—' }}</dd>
  </dl>

  @if ($order->isPaid() && $order->access_code)
    <form method="post" action="{{ route('admin.pesanan.resend', $order) }}" style="margin-top:18px">
      @csrf
      <button class="btn-primary" type="submit">Kirim ulang email akses</button>
      <span class="muted" style="font-size:13px;margin-left:8px">Dikirim ke {{ $order->email }}</span>
    </form>
  @endif
</div>

<div class="card">
  <h3 style="margin:0 0 12px">Riwayat email</h3>
  @if ($order->emailLogs->isEmpty())
    <p class="muted" style="margin:0">Belum ada email.</p>
  @else
    <table>
      <thead><tr><th>Waktu</th><th>Tujuan</th><th>Status</th></tr></thead>
      <tbody>
      @foreach ($order->emailLogs->sortByDesc('id') as $log)
        <tr>
          <td class="muted" style="font-size:13px">{{ $log->created_at?->format('d M Y H:i') }}</td>
          <td>{{ $log->to_email }}</td>
          <td><span class="tag {{ $log->status === 'sent' ? 'paid' : 'pending' }}">{{ $log->status }}</span></td>
        </tr>
      @endforeach
      </tbody>
    </table>
  @endif
</div>

<div class="card">
  <h3 style="margin:0 0 12px">Event Meta (CAPI)</h3>
  @if ($order->capiEvents->isEmpty())
    <p class="muted" style="margin:0">Belum ada event terkirim.</p>
  @else
    <table>
      <thead><tr><th>Waktu</th><th>Event</th><th>Status</th></tr></thead>
      <tbody>
      @foreach ($order->capiEvents->sortByDesc('id') as $ev)
        <tr>
          <td class="muted" style="font-size:13px">{{ $ev->created_at?->format('d M Y H:i') }}</td>
          <td class="mono">{{ $ev->event_name }}</td>
          <td><span class="tag {{ $ev->status === 'sent' ? 'paid' : 'pending' }}">{{ $ev->status }}</span></td>
        </tr>
      @endforeach
      </tbody>
    </table>
  @endif
</div>
@endsection
