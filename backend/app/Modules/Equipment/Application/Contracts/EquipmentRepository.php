<?php

namespace App\Modules\Equipment\Application\Contracts;

use App\Modules\Equipment\Domain\Equipment;

interface EquipmentRepository
{
    /** @return list<Equipment> Inventory in ascending equipment ID order. */
    public function all(): array;

    /**
     * Read only the codes needed by fragment validation.
     *
     * @return list<string> Stored codes with their original case and punctuation.
     */
    public function codes(): array;
}
