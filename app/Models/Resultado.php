<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resultado extends Model
{
    use HasFactory;

    protected $table = 'resultados';

    public const TIPOS = [
        'rendicion' => 'Rendición',
        'nocaut' => 'Nocaut',
        'decision' => 'Decisión del juez',
    ];

    protected $fillable = [
        'duelo_id',
        'ganador_id',
        'tipo_victoria',
        'duracion_minutos',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'duracion_minutos' => 'integer',
        ];
    }

    public function duelo(): BelongsTo
    {
        return $this->belongsTo(Duelo::class);
    }

    public function ganador(): BelongsTo
    {
        return $this->belongsTo(Peleador::class, 'ganador_id');
    }

    public function getTipoEtiquetaAttribute(): string
    {
        return self::TIPOS[$this->tipo_victoria] ?? ucfirst($this->tipo_victoria);
    }

    public function getDuracionHumanaAttribute(): string
    {
        return $this->duracion_minutos.' min';
    }
}
