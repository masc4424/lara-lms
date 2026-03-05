<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToClient
{
    protected static function bootBelongsToClient()
    {
        static::addGlobalScope('client', function (Builder $builder) {

            if (auth()->check()) {
                $builder->where(
                    $builder->getModel()->getTable().'.client_id',
                    auth()->user()->client_id
                );
            }
        });

        static::creating(function ($model) {
            if (auth()->check()) {
                $model->client_id = auth()->user()->client_id;
            }
        });
    }
}