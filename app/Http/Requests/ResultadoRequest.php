<?php

namespace App\Http\Requests;

use App\Models\Duelo;
use App\Models\Resultado;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use Illuminate\Validation\Rule;

class ResultadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'ganador_id' => ['required', 'integer', 'exists:peleadores,id'],
            'tipo_victoria' => ['required', Rule::in(array_keys(Resultado::TIPOS))],
            'duracion_minutos' => ['required', 'integer', 'min:1', 'max:180'],
            'observaciones' => ['nullable', 'string', 'max:600'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            /** @var Duelo|null $duelo */
            $duelo = $this->route('duelo');

            if (! $duelo) {
                return;
            }

            if ($duelo->estado === 'cancelado') {
                $validator->errors()->add('ganador_id', 'No se puede registrar un resultado para un duelo cancelado.');
            }

            $ganador = (int) $this->input('ganador_id');
            if ($ganador && ! in_array($ganador, [(int) $duelo->peleador_1_id, (int) $duelo->peleador_2_id], true)) {
                $validator->errors()->add('ganador_id', 'El ganador debe ser uno de los dos peleadores del duelo.');
            }

            $resultado = $this->route('resultado');
            $otro = Resultado::where('duelo_id', $duelo->id)
                ->when($resultado, fn ($q) => $q->whereKeyNot($resultado->id))
                ->exists();

            if ($otro) {
                $validator->errors()->add('ganador_id', 'Este duelo ya tiene un resultado registrado.');
            }
        });
    }

    public function attributes(): array
    {
        return [
            'ganador_id' => 'peleador ganador',
            'tipo_victoria' => 'tipo de victoria',
            'duracion_minutos' => 'duración del combate',
            'observaciones' => 'observaciones',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'observaciones' => trim((string) $this->input('observaciones')) ?: null,
        ]);
    }
}
