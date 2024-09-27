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
            if ($user->barangay_id != null) {
                $builder->where('barangay_id', $user->barangay_id)
                    ->where('city_id', $user->city_id)
                    ->where('province_id', $user->province_id);
            }

            if ($user->city_id != null && $user->barangay_id == null) {
                $builder->where('city_id', $user->city_id)
                    ->where('province_id', $user->province_id);
            }

            if ($user->province_id != null && $user->city_id == null && $user->barangay_id == null) {
                $builder->where('province_id', $user->province_id);
            }
        }
    }
}
