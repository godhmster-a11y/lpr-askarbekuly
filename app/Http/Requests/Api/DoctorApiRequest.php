<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DoctorApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $doctor   = $this->route('doctor');
        $required = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        return [
            'department_id'    => [$required, 'integer', 'exists:departments,id'],
            'full_name'        => [$required, 'string', 'min:2', 'max:109',
                                   Rule::unique('doctors')
                                       ->where('department_id', $this->input('department_id', $doctor?->department_id))
                                       ->ignore($doctor?->id)],
            'description'      => ['nullable', 'string', 'max:2000'],
            'specialty'        => [$required, 'string', 'max:100'],
            'experience_years' => [$required, 'integer', 'between:0,60'],
            'cabinet'          => [$required, 'string', 'max:10', 'regex:/^\d{1,3}[А-ЯA-Z]?$/u'],
            'accepts_online'   => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'             => 'Поле «:attribute» обязательно.',
            'integer'              => 'Поле «:attribute» должно быть целым числом.',
            'max'                  => 'Поле «:attribute» — не более :max символов.',
            'between'              => 'Поле «:attribute» — от :min до :max.',
            'boolean'              => 'Поле «:attribute» — true/false или "yes"/"no".',
            'full_name.min'        => 'ФИО — не менее :min символов.',
            'full_name.unique'     => 'В этом отделении уже есть врач с таким ФИО.',
            'cabinet.regex'        => 'Кабинет — от 1 до 3 цифр и, при необходимости, одна заглавная буква (например, 312А).',
            'department_id.exists' => 'Выбранное отделение не существует.',
        ];
    }

    public function attributes(): array
    {
        return [
            'department_id'    => 'Отделение',
            'full_name'        => 'ФИО',
            'description'      => 'Описание',
            'specialty'        => 'Специальность',
            'experience_years' => 'Стаж',
            'cabinet'          => 'Кабинет',
            'accepts_online'   => 'Онлайн-приём',
        ];
    }

    protected function prepareForValidation(): void
    {
        $online = $this->input('accepts_online');

        if ($online === 'yes' || $online === 'no') {
            $this->merge(['accepts_online' => $online === 'yes']);
        }
    }
}
