<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Account extends Model
{
    use SoftDeletes;

    protected $table = 'accounts';
    
    protected $guarded = ['id'];

    protected $fillable = [
        'vendor_id',
        'tenant_id',
        'balance'
    ];

    /**
     * Relacionamento: Uma conta pertence a um vendedor
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }
}