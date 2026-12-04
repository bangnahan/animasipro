{{-- Meta Pixel (browser) — hanya dirender bila META_PIXEL_ID diisi. Tidak ada pemanggilan CAPI di halaman mana pun. --}}
@if(filled(config('services.meta.pixel_id')))
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init', @json((string) config('services.meta.pixel_id')));
fbq('track', 'PageView');
</script>
{{-- Stack di luar <script>: tiap halaman mendorong blok <script> utuh, bukan potongan JS mentah. --}}
@stack('pixel')
@endif
