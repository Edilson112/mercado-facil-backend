<?php
    namespace App\Models\Traits;
    use Illuminate\Database\Eloquent\Builder;

    trait Tenantable{
        protected static function bootTenantable(){
            static::addGlobalScope( 'tenant_id', function (Builder $builder){
                if (checkTenantId()) {
                    $builder->where('tenant_id', session('tenant_id'));
                }
            });

            if (checkTenantId()){
                static::creating(function ($model){
                    $model->tenant_id = session('tenant_id');
                });
            }
        }
    }
