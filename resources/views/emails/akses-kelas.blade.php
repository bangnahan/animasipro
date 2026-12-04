<!doctype html>
<html lang="id"><body style="margin:0;padding:24px;background:#F2F4F7;font-family:Arial,Helvetica,sans-serif;color:#0B1220">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;margin:0 auto;background:#FFFFFF;border-radius:14px;border:1px solid #E1E5EC">
<tr><td style="padding:28px">
  <img src="{{ $logoUrl }}" width="150" height="22" alt="Animasipro" style="display:block;margin:0 0 20px;border:0;outline:none;text-decoration:none">
  <p style="margin:0 0 6px;font-size:12px;letter-spacing:.06em;text-transform:uppercase;color:#8790A3">Animasipro · Pesanan {{ $order->merchant_ref }}</p>
  <h1 style="margin:0 0 14px;font-size:22px;line-height:1.3">Akses kelas kamu sudah aktif</h1>
  <p style="margin:0 0 14px;font-size:15px;line-height:1.6">Halo {{ $order->name }}, terima kasih! Pembayaran untuk <b>{{ $order->product->name }}</b> sudah kami terima.</p>
  @if (! empty($order->access_code))
  <p style="margin:0 0 8px;font-size:15px;line-height:1.6">Ini kode aktivasi kamu — satu kode, satu kali pakai:</p>
  <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 18px;width:100%">
    <tr><td style="padding:18px 20px;background:#F4F7FF;border:1px dashed #B9C7F5;border-radius:12px;text-align:center">
      <span style="font-family:'Courier New',monospace;font-size:24px;font-weight:bold;letter-spacing:.14em;color:#1D3FBF">{{ $order->access_code }}</span>
    </td></tr>
  </table>
  <p style="margin:0 0 22px"><a href="{{ $activationUrl }}" style="display:inline-block;padding:13px 22px;border-radius:10px;background:#2D5BFF;color:#FFFFFF;font-weight:bold;text-decoration:none">Aktifkan &amp; masuk kelas</a></p>
  <p style="margin:0 0 6px;font-size:13px;color:#465068">Atau salin tautan ini: {{ $activationUrl }}</p>
  <p style="margin:0 0 22px;font-size:13px;color:#465068">Masukkan kode di atas saat diminta, lalu kelas langsung terbuka.</p>
  @else
  <p style="margin:0 0 22px;font-size:15px;line-height:1.6">Tonton kelas dan unduh skill-nya di area member:</p>
  <p style="margin:0 0 22px"><a href="{{ $memberUrl }}" style="display:inline-block;padding:13px 22px;border-radius:10px;background:#2D5BFF;color:#FFFFFF;font-weight:bold;text-decoration:none">Masuk area member</a></p>
  <p style="margin:0 0 6px;font-size:13px;color:#465068">Atau salin tautan ini: {{ $memberUrl }}</p>
  @endif
  <p style="margin:0;font-size:13px;color:#465068">Nomor pesanan: <b>{{ $order->merchant_ref }}</b> · Total: {{ \App\Support\Rupiah::format($order->amount) }}</p>
</td></tr></table>
</body></html>
