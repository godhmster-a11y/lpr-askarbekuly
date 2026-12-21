@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>
    <dl class="row">
        <dt class="col-sm-4">Количество врачей</dt>
        <dd class="col-sm-8">{{ $count }}</dd>
        <dt class="col-sm-4">Средний стаж</dt>
        <dd class="col-sm-8">{{ number_format($avg, 1, ',', ' ') }} лет</dd>
        <dt class="col-sm-4">Минимальный стаж</dt>
        <dd class="col-sm-8">{{ $min }} лет</dd>
        <dt class="col-sm-4">Максимальный стаж</dt>
        <dd class="col-sm-8">{{ $max }} лет</dd>
    </dl>
    <a href="{{ route('catalog.index') }}">&larr; К каталогу</a>
@endsection
