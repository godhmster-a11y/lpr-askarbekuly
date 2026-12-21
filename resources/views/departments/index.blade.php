@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>

    <table class="table table-striped align-middle">
        <tr><th>#</th><th>Название</th><th>Этаж</th><th>Врачей</th><th></th></tr>
        @forelse ($departments as $department)
            <tr>
                <td>{{ $department->id }}</td>
                <td>
                    <a href="{{ route('doctors.index', ['department_id' => $department->id]) }}">{{ $department->name }}</a>
                </td>
                <td>{{ $department->floor }}</td>
                <td>{{ $department->doctors_count }}</td>
                <td class="text-end">
                    <form method="POST" action="{{ route('departments.destroy', $department) }}" class="d-inline"
                          onsubmit="return confirm('Вместе с отделением будут удалены врачи: {{ $department->doctors_count }}. Продолжить?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted">Отделений нет.</td></tr>
        @endforelse
    </table>
@endsection
