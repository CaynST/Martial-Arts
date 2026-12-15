<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Peleador extends Model
{
    use HasFactory;

    protected $table = 'peleadores';

    public const CATEGORIAS = [
        'Peso ligero',
        'Peso medio',
        'Peso pesado',
        'Sin restricción',
    ];

    public const NIVELES = [
        'basico' => 'Básico',
        'intermedio' => 'Intermedio',
        'avanzado' => 'Avanzado',
        'maestro' => 'Maestro',
    ];

    /** Color de cinta con el que se representa cada nivel en la interfaz. */
    public const CINTAS = [
        'basico' => 'blanca',
        'intermedio' => 'naranja',
        'avanzado' => 'azul',
        'maestro' => 'negra',
    ];

    public const ESTADOS = [
        'activo' => 'Activo',
        'inactivo' => 'Inactivo',
    ];

    protected $fillable = [
        'nombre',
        'alias',
        'universo',
        'raza',
        'edad',
        'categoria',
        'nivel',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'edad' => 'integer',
        ];
    }

    public function duelosComoPrimero(): HasMany
    {
        return $this->hasMany(Duelo::class, 'peleador_1_id');
    }

    public function duelosComoSegundo(): HasMany
    {
        return $this->hasMany(Duelo::class, 'peleador_2_id');
    }

    public function duelosQuery(): Builder
    {
        return Duelo::query()->where(function ($query) {
            $query->where('peleador_1_id', $this->id)
                ->orWhere('peleador_2_id', $this->id);
        });
    }

    public function victorias(): HasMany
    {
        return $this->hasMany(Resultado::class, 'ganador_id');
    }

    public function getNivelEtiquetaAttribute(): string
    {
        return self::NIVELES[$this->nivel] ?? ucfirst($this->nivel);
    }

    public function getCintaAttribute(): string
    {
        return self::CINTAS[$this->nivel] ?? 'blanca';
    }

    public function getEstaActivoAttribute(): bool
    {
        return $this->estado === 'activo';
    }

    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('estado', 'activo');
    }
}
