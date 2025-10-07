<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class ReservationScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        if (auth()->guard('admin')->check()) {
            $admin = auth()->guard('admin')->user();
            if ($admin->id != 1) {
                $builder->where('assign_to', $admin->id);
            }
        }
    }
}
