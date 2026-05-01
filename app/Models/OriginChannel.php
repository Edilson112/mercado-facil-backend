<?php

namespace App\Models;

use App\Models\Traits\Tenantable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OriginChannel extends Model
{
    use SoftDeletes, Tenantable;
    protected $guarded = ['id'];
}
