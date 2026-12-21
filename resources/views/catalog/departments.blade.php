@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>
    <ul class="list-group col-md-6 mb-3">
        @foreach ($departments as $department)
            <li class="list-group-item d-flex justify-content-between">
                <a href="{{ route('catalog.department', $department) }}">{{ $department }}</a>
                <span class="badge bg-secondary">врачей: {{ $counts[$department] }}</span>
            </li>
        @endforeach
    </ul>
    <a href="{{ route('catalog.index') }}">&larr; К каталогу</a>
@endsection
