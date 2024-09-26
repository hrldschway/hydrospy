<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class AddressScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        if ($user = Auth::user()) {
            switch (!null) {
                case $user->barangay_id:
                    $builder->where('barangay_id', $user->barangay_id);
                    break;
                case $user->city_id:
                    $builder->where('city_id', $user->city_id);
                    break;
                case $user->province_id:
                    $builder->where('province_id', $user->province_id);
                    break;
            }
        }
    }
}
