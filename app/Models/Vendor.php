<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    use SoftDeletes;

    protected $table = 'vendors';
    
    protected $guarded = ['id'];

    protected $fillable = [
        'tenant_id',
        'nui',
        'full_name',
        'tax_id',
        'phone_number',
        'preferred_channel'
    ];

    /**
     * Relacionamento: Um vendedor tem uma conta
     */

    // app/Models/Vendor.php
public function account()
{
    return $this->hasOne(Account::class);
}



    /**
     * Relacionamento: Um vendedor tem muitas transações
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'vendor_id');
    }
}