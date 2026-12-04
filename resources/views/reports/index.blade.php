@extends('layouts.app')
@section('content')
<h1 class="mb-4">Laporan {{ $type === 'return' ? 'retur' : 'pesanan' }}</h1>
<form method="get" class="d-flex flex-wrap align-items-end gap-3 mb-4"><div><label for="from" class="form-label">Dari</label><input id="from" class="form-control" type="date" name="from" value="{{ $from }}" required></div><div><label for="to" class="form-label">Sampai</label><input id="to" class="form-control" type="date" name="to" value="{{ $to }}" required></div><button class="btn btn-dark">Tampilkan</button><button class="btn btn-outline-dark" name="pdf" value="1">Unduh PDF</button></form>
@include('reports.table')
@endsection
