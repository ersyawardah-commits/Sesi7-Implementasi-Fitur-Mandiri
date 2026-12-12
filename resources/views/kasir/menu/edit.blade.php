@extends('kasir.layout', ['active' => 'menu'])

@section('title', 'Edit Menu')
@section('heading', 'Edit Menu')

@section('content')
<div class="panel" style="max-width:620px">
    <form action="{{ route('kasir.menu.update', $menu) }}" method="POST">
        @method('PUT')
        @include('kasir.menu._form')
    </form>
</div>
@endsection
