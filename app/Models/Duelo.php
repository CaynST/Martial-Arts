<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Duelo extends Model
{
    use HasFactory;

    protected $table = 'duelos';

    public const ESTADOS = [
        'programado' => 'Programado',
        'en_curso' => 'En curso',
        'finalizado' => 'Finalizado',
        'cancelado' => 'Cancelado',
    ];

    public const RONDAS = [
        'Octavos de final',
        'Cuartos de final',
        'Semifinal',
        'Final',
        'Combate de exhibición',
    ];

    protected $fillable = [
        'peleador_1_id',
        'peleador_2_id',
        'fecha',
        'hora',
        'arena',
        'ronda',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    public function peleador1(): BelongsTo
    {
        return $this->belongsTo(Peleador::class, 'peleador_1_id');
    }

    public function peleador2(): BelongsTo
    {
        return $this->belongsTo(Peleador::class, 'peleador_2_id');
    }

    public function resultado(): HasOne
    {
        return $this->hasOne(Resultado::class);
    }

    public function getEstadoEtiquetaAttribute(): string
    {
        return self::ESTADOS[$this->estado] ?? ucfirst($this->estado);
    }

    public function getSelloAttribute(): string
    {
        return match ($this->estado) {
            'en_curso' => 'en-curso',
            'finalizado' => 'finalizado',
            'cancelado' => 'cancelado',
            default => 'programado',
        };
    }

    public function getPuedeTenerResultadoAttribute(): bool
    {
        return $this->estado !== 'cancelado' && ! $this->resultado;
    }

    public function getGanadorAttribute(): ?Peleador
    {
        return $this->resultado?->ganador;
    }

    public function getPerdedorAttribute(): ?Peleador
    {
        if (! $this->resultado) {
            return null;
        }

        return $this->resultado->ganador_id === $this->peleador_1_id
            ? $this->peleador2
            : $this->peleador1;
    }

    public function getMarcadorAttribute(): string
    {
        return sprintf('%02d', $this->id).' · '.$this->ronda;
    }

    public function getFechaHumanaAttribute(): string
    {
        return $this->fecha->locale('es')->translatedFormat('D d M Y');
    }

    public function getHoraHumanaAttribute(): string
    {
        return substr((string) $this->hora, 0, 5);
    }

    public function scopeProgramados(Builder $query): Builder
    {
        return $query->whereIn('estado', ['programado', 'en_curso']);
    }

    public function scopeFinalizados(Builder $query): Builder
    {
        return $query->where('estado', 'finalizado');
    }

    public function scopeProximos(Builder $query): Builder
    {
        return $query->programados()->orderBy('fecha')->orderBy('hora');
    }
}
