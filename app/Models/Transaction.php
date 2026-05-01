<?php

namespace App\Models;

use App\Models\Traits\Tenantable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use SoftDeletes, Tenantable;
    protected $guarded = ['id'];
protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Relacionamento: Cada transação pertence a um Vendedor.
     * No teu diagrama, este é o lado "N" (muitos) que aponta para o "1".
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * Relacionamento: Identifica se veio de SMS, USSD ou Agente.
     */
    public function originChannel(): BelongsTo
    {
        return $this->belongsTo(OriginChannel::class);
    }
}