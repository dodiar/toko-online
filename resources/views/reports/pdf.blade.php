<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Laporan {{ $type }}</title><style>body{font-family:DejaVu Sans,sans-serif;font-size:10px}table{width:100%;border-collapse:collapse}th,td{padding:6px;border-bottom:1px solid #ccc;text-align:left}</style></head><body>
<h1>Laporan {{ $type === 'return' ? 'retur' : 'pesanan' }}</h1><p>{{ $from }} sampai {{ $to }}</p>@include('reports.table')
</body></html>
