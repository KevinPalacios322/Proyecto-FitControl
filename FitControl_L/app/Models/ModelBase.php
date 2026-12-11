<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use LogicException;

abstract class ModelBase extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::creating(function (Model $model): void {
            $model->created_by = Auth::id();
            $model->updated_by = null;
            $model->deleted_by = null;
        });

        static::updating(function (Model $model): void {
            $model->updated_by = Auth::id();
        });

        static::deleting(function (Model $model): void {
            if ($model->isForceDeleting()) {
                throw new LogicException('No se permite el borrado físico de registros.');
            }

            $model->deleted_by = Auth::id();
            $model->saveQuietly();
        });

        static::restoring(function (Model $model): void {
            $model->deleted_by = null;
        });
    }
}
