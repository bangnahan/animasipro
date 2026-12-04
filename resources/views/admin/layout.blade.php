<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>@yield('judul', 'Panel Animasipro')</title>
<style>
:root{--bg:#F6F7F9;--card:#fff;--line:#E4E7EC;--ink:#101828;--muted:#667085;--blue:#1D4ED8;--green:#067647;--amber:#B54708;--red:#B42318}
*{box-sizing:border-box}
@font-face{font-family:"Figtree";font-style:normal;font-weight:400 700;font-display:swap;src:url(/fonts/figtree-latin.woff2) format("woff2")}
@font-face{font-family:"JetBrains Mono";font-style:normal;font-weight:500;font-display:swap;src:url(/fonts/jetbrainsmono-latin.woff2) format("woff2")}
body{margin:0;background:var(--bg);color:var(--ink);font:15px/1.5 "Figtree",-apple-system,"Segoe UI",Roboto,Helvetica,Arial,sans-serif}
input,button,select,textarea{font-family:inherit}
a{color:var(--blue);text-decoration:none}
.bar{background:#fff;border-bottom:1px solid var(--line);padding:14px 18px;display:flex;gap:14px;align-items:center;flex-wrap:wrap}
.bar b{font-size:16px}
.bar .sp{flex:1}
.wrap{max-width:1080px;margin:0 auto;padding:20px 18px 60px}
.card{background:var(--card);border:1px solid var(--line);border-radius:12px;padding:18px;margin-bottom:16px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin-bottom:16px}
.stat{background:#fff;border:1px solid var(--line);border-radius:12px;padding:14px}
.stat span{display:block;color:var(--muted);font-size:13px}
.stat b{font-size:22px;display:block;margin-top:4px}
table{width:100%;border-collapse:collapse;font-size:14px}
th,td{text-align:left;padding:10px 8px;border-bottom:1px solid var(--line);vertical-align:top}
th{color:var(--muted);font-weight:600;font-size:13px}
tr:last-child td{border-bottom:0}
.tag{display:inline-block;padding:2px 9px;border-radius:99px;font-size:12px;font-weight:600}
.paid{background:#ECFDF3;color:var(--green)}
.pending{background:#FFFAEB;color:var(--amber)}
.expired,.failed{background:#FEF3F2;color:var(--red)}
input,button,select{font:inherit}
input[type=search],input[type=email],input[type=password]{width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:9px;background:#fff;outline:none;transition:border-color .15s,box-shadow .15s}
input[type=search]:focus,input[type=email]:focus,input[type=password]:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(29,78,216,.12)}
button,.btn{display:inline-block;padding:9px 15px;border-radius:9px;border:1px solid var(--line);background:#fff;color:var(--ink);cursor:pointer}
.btn-primary{background:var(--blue);border-color:var(--blue);color:#fff}
.muted{color:var(--muted)}
.mono{font-family:"JetBrains Mono",ui-monospace,SFMono-Regular,Menlo,monospace;font-size:13px}
.notice{padding:11px 14px;border-radius:9px;margin-bottom:14px;font-size:14px}
.notice.ok{background:#ECFDF3;color:var(--green);border:1px solid #ABEFC6}
.notice.galat{background:#FEF3F2;color:var(--red);border:1px solid #FECDCA}
.kosong{text-align:center;padding:34px;color:var(--muted)}
.pager{margin-top:14px}
.pager a,.pager span{display:inline-block;padding:6px 11px;border:1px solid var(--line);border-radius:8px;margin-right:5px;background:#fff}
.pager .aktif{background:var(--blue);border-color:var(--blue);color:#fff}
dl{display:grid;grid-template-columns:170px 1fr;gap:8px 14px;margin:0}
dt{color:var(--muted)}
dd{margin:0;word-break:break-word}
@media(max-width:640px){
  dl{grid-template-columns:1fr}
  th:nth-child(3),td:nth-child(3),th:nth-child(5),td:nth-child(5),th:nth-child(6),td:nth-child(6){display:none}
  .mono{font-size:12px;white-space:nowrap}
  table{font-size:13px}
  th,td{padding:9px 6px}
}
</style>
</head>
<body>
<div class="bar">
  <b>Animasipro</b>
  <span class="muted">Panel transaksi</span>
  <span class="sp"></span>
  @auth
    <a href="{{ route('admin.pesanan') }}">Pesanan</a>
    <a href="{{ route('admin.ekspor') }}">Ekspor CSV</a>
    <form method="post" action="{{ route('keluar') }}" style="margin:0">
      @csrf
      <button type="submit">Keluar</button>
    </form>
  @endauth
</div>
<div class="wrap">
  @if (session('ok'))<div class="notice ok">{{ session('ok') }}</div>@endif
  @if (session('galat'))<div class="notice galat">{{ session('galat') }}</div>@endif
  @yield('isi')
</div>
</body>
</html>
