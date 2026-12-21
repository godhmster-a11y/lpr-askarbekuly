@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>
    <form method="POST" class="col-lg-8"
          action="{{ $doctor->exists ? route('doctors.update', $doctor) : route('doctors.store') }}">
        @csrf
        @if ($doctor->exists) @method('PUT') @endif

        <label class="form-label">Отделение</label>
        <select name="department_id" class="form-select @error('department_id') is-invalid @enderror">
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" @selected(old('department_id', $doctor->department_id) == $department->id)>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label class="form-label mt-2">ФИО</label>
        <input name="full_name" value="{{ old('full_name', $doctor->full_name) }}"
               class="form-control @error('full_name') is-invalid @enderror">
        @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label class="form-label mt-2">Специальность</label>
        <input name="specialty" value="{{ old('specialty', $doctor->specialty) }}"
               class="form-control @error('specialty') is-invalid @enderror">
        @error('specialty') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label class="form-label mt-2">Стаж, лет</label>
        <input type="number" name="experience_years" value="{{ old('experience_years', $doctor->experience_years) }}"
               class="form-control @error('experience_years') is-invalid @enderror">
        @error('experience_years') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label class="form-label mt-2">Кабинет</label>
        <input name="cabinet" value="{{ old('cabinet', $doctor->cabinet) }}"
               class="form-control @error('cabinet') is-invalid @enderror">
        @error('cabinet') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label class="form-label mt-2">Описание</label>
        <textarea name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $doctor->description) }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <div class="form-check my-2">
            <input type="checkbox" name="accepts_online" value="1" class="form-check-input" id="accepts_online"
                   @checked(old('accepts_online', $doctor->accepts_online))>
            <label class="form-check-label" for="accepts_online">Принимает онлайн</label>
        </div>

        <label class="form-label">Услуги</label>
        @foreach ($services as $service)
            <div class="form-check">
                <input type="checkbox" name="services[]" value="{{ $service->id }}" class="form-check-input"
                       id="service_{{ $service->id }}"
                       @checked(in_array($service->id, old('services', $doctor->services->pluck('id')->all())))>
                <label class="form-check-label" for="service_{{ $service->id }}">{{ $service->name }}</label>
            </div>
        @endforeach
        @error('services.*') <div class="text-danger small">{{ $message }}</div> @enderror

        <button class="btn btn-primary mt-3">Сохранить</button>
        <a href="{{ route('doctors.index') }}" class="btn btn-link mt-3">Отмена</a>
    </form>
@endsection
