<?php

namespace App\Models;

use App\Models\Traits\Tenantable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany; // Importante para o lado "Um"

class Vendor extends Model
{
    use SoftDeletes, Tenantable;

    protected $guarded = ['id'];

    /**
     * Um Vendedor tem MUITAS Transações.
     * Este é o lado "1" do diagrama que olha para o "*".
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}