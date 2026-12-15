<?php

namespace App\Http\Requests;

use App\Models\Duelo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DueloRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'peleador_1_id' => ['required', 'integer', 'exists:peleadores,id'],
            'peleador_2_id' => ['required', 'integer', 'exists:peleadores,id', 'different:peleador_1_id'],
            'fecha' => ['required', 'date'],
            'hora' => ['required', 'date_format:H:i'],
            'arena' => ['required', 'string', 'min:3', 'max:80'],
            'ronda' => ['required', Rule::in(Duelo::RONDAS)],
            'estado' => ['required', Rule::in(array_keys(Duelo::ESTADOS))],
        ];
    }

    public function attributes(): array
    {
        return [
            'peleador_1_id' => 'primer peleador',
            'peleador_2_id' => 'segundo peleador',
            'fecha' => 'fecha del combate',
            'hora' => 'hora del combate',
            'arena' => 'arena',
            'ronda' => 'ronda del torneo',
            'estado' => 'estado del duelo',
        ];
    }

    public function messages(): array
    {
        return [
            'peleador_2_id.different' => 'Un duelo necesita dos peleadores distintos.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'arena' => trim((string) $this->input('arena')),
        ]);
    }
}
