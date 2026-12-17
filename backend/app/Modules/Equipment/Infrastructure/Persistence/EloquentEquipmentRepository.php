<?php

namespace App\Modules\Equipment\Infrastructure\Persistence;

use App\Modules\Equipment\Application\Contracts\EquipmentRepository;
use App\Modules\Equipment\Domain\Equipment;

/** Map the equipos table to the domain model at the persistence boundary. */
final class EloquentEquipmentRepository implements EquipmentRepository
{
    public function all(): array
    {
        return EquipmentModel::query()
            ->orderBy('id')
            ->get()
            ->map(fn (EquipmentModel $row) => new Equipment(
                id: $row->id,
                code: $row->codigo,
                type: $row->tipo,
                customer: $row->cliente,
                status: $row->estado,
                deliveryDate: $row->fecha_entrega->toDateString(),
            ))
            ->all();
    }

    public function codes(): array
    {
        return EquipmentModel::query()->pluck('codigo')->all();
    }
}
