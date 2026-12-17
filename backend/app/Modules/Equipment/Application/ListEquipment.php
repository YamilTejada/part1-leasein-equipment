<?php

namespace App\Modules\Equipment\Application;

use App\Modules\Equipment\Application\Contracts\EquipmentRepository;
use App\Modules\Equipment\Domain\Equipment;

final readonly class ListEquipment
{
    public function __construct(private EquipmentRepository $repository) {}

    /** @return list<Equipment> */
    public function __invoke(): array
    {
        return $this->repository->all();
    }
}
