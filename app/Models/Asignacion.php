<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asignacion extends Model
{
    use HasFactory;

    protected $table = 'asignaciones';

    protected $fillable = [
        'cooperante_id',
        'proyecto_id',
        'fecha_asignacion',
        'monto',
        'notas',
    ];

    protected $casts = [
        'fecha_asignacion' => 'date',
        'monto' => 'decimal:2',
    ];

    public function cooperante(): BelongsTo
    {
        return $this->belongsTo(Cooperante::class);
    }

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class);
    }
}
