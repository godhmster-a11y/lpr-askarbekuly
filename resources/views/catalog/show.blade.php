@extends('layouts.app')

@section('content')
    <h1>{{ $doctor['full_name'] }}</h1>
    <dl class="row">
        <dt class="col-sm-3">Код</dt>
        <dd class="col-sm-9"><a href="{{ route('catalog.code', $doctor['code']) }}">{{ $doctor['code'] }}</a></dd>
        <dt class="col-sm-3">Отделение</dt>
        <dd class="col-sm-9"><a href="{{ route('catalog.department', $doctor['department']) }}">{{ $doctor['department'] }}</a></dd>
        <dt class="col-sm-3">Специальность</dt>
        <dd class="col-sm-9">{{ $doctor['specialty'] }}</dd>
        <dt class="col-sm-3">Стаж</dt>
        <dd class="col-sm-9">{{ $doctor['experience_years'] }} лет</dd>
        <dt class="col-sm-3">Кабинет</dt>
        <dd class="col-sm-9">{{ $doctor['cabinet'] }}</dd>
        <dt class="col-sm-3">Онлайн-приём</dt>
        <dd class="col-sm-9">
            @if ($doctor['accepts_online'])
                <span class="badge bg-success">да</span>
            @else
                <span class="badge bg-secondary">нет</span>
            @endif
        </dd>
    </dl>
    <a href="{{ route('catalog.index') }}">&larr; К каталогу</a>
@endsection
