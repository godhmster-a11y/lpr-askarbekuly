@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>{{ $title }}</h1>
        <a href="{{ route('doctors.create') }}" class="btn btn-success align-self-center">+ Добавить</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-auto">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="ФИО врача...">
        </div>
        <div class="col-auto">
            <select name="department_id" class="form-select">
                <option value="">Все отделения</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <select name="online" class="form-select">
                <option value="">Любой приём</option>
                <option value="1" @selected(request('online') === '1')>Принимает онлайн</option>
                <option value="0" @selected(request('online') === '0')>Только очно</option>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-secondary">Найти</button></div>
    </form>

    <table class="table table-striped align-middle">
        <tr><th>#</th><th>ФИО</th><th>Отделение</th><th>Специальность</th><th>Стаж, лет</th><th>Кабинет</th><th></th><th></th></tr>
        @forelse ($doctors as $doctor)
            <tr>
                <td>{{ $doctor->id }}</td>
                <td>{{ $doctor->full_name }}</td>
                <td>{{ $doctor->department->name }}</td>
                <td>{{ $doctor->specialty }}</td>
                <td>{{ $doctor->experience_years }}</td>
                <td>{{ $doctor->cabinet }}</td>
                <td>@if ($doctor->accepts_online) <span class="badge bg-success">онлайн-приём</span> @endif</td>
                <td class="text-end">
                    <a href="{{ route('doctors.edit', $doctor) }}" class="btn btn-sm btn-outline-primary">Изменить</a>
                    <form method="POST" action="{{ route('doctors.destroy', $doctor) }}" class="d-inline"
                          onsubmit="return confirm('Удалить запись?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-muted">Ничего не найдено.</td></tr>
        @endforelse
    </table>

    {{ $doctors->links() }}
@endsection
