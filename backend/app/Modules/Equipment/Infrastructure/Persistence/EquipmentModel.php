<?php

namespace App\Modules\Equipment\Infrastructure\Persistence;

use Illuminate\Database\Eloquent\Model;

final class EquipmentModel extends Model
{
    protected $table = 'equipos';

    public $timestamps = false;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['fecha_entrega' => 'immutable_date'];
    }
}
