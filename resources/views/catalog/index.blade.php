@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>

    <form method="GET" action="{{ route('catalog.index') }}" class="row g-2 mb-3">
        <div class="col-auto">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="ФИО врача...">
        </div>
        <div class="col-auto">
            <select name="sort" class="form-select">
                <option value="full_name" @selected($sort === 'full_name')>По ФИО</option>
                <option value="experience_years" @selected($sort === 'experience_years')>По стажу</option>
                <option value="cabinet" @selected($sort === 'cabinet')>По кабинету</option>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-secondary">Найти</button></div>
    </form>

    <table class="table">
        <tr><th>№</th><th>ФИО</th><th>Отделение</th><th>Специальность</th><th>Стаж, лет</th><th></th></tr>
        @forelse ($doctors as $doctor)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><a href="{{ route('catalog.show', ['id' => $doctor['id']]) }}">{{ $doctor['full_name'] }}</a></td>
                <td><a href="{{ route('catalog.department', $doctor['department']) }}">{{ $doctor['department'] }}</a></td>
                <td>{{ $doctor['specialty'] }}</td>
                <td>{{ $doctor['experience_years'] }}</td>
                <td>@if ($doctor['accepts_online']) <span class="badge bg-success">онлайн-приём</span> @endif</td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-muted">Ничего не найдено.</td></tr>
        @endforelse
    </table>
@endsection
