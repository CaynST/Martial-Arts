<?php

namespace App\Http\Requests;

use App\Models\Peleador;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PeleadorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'min:3', 'max:80'],
            'alias' => ['required', 'string', 'min:3', 'max:80'],
            'universo' => ['required', 'string', 'min:3', 'max:80'],
            'raza' => ['required', 'string', 'min:3', 'max:60'],
            'edad' => ['required', 'integer', 'min:1', 'max:999'],
            'categoria' => ['required', Rule::in(Peleador::CATEGORIAS)],
            'nivel' => ['required', Rule::in(array_keys(Peleador::NIVELES))],
            'estado' => ['required', Rule::in(array_keys(Peleador::ESTADOS))],
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre' => 'nombre del peleador',
            'alias' => 'alias de combate',
            'universo' => 'universo o planeta',
            'raza' => 'raza o especie',
            'edad' => 'edad',
            'categoria' => 'categoría de combate',
            'nivel' => 'nivel de experiencia',
            'estado' => 'estado de participación',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre' => trim((string) $this->input('nombre')),
            'alias' => trim((string) $this->input('alias')),
            'universo' => trim((string) $this->input('universo')),
            'raza' => trim((string) $this->input('raza')),
        ]);
    }
}
