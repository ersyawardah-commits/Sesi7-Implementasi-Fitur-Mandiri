@extends('kasir.layout', ['active' => 'menu'])

@section('title', 'Tambah Menu')
@section('heading', 'Tambah Menu')

@section('content')
<div class="panel" style="max-width:620px">
    <form action="{{ route('kasir.menu.store') }}" method="POST">
        @include('kasir.menu._form')
    </form>
</div>
@endsection
