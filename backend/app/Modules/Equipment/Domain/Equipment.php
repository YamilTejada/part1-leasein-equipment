<?php

namespace App\Modules\Equipment\Domain;

final readonly class Equipment
{
    /** @param  string  $deliveryDate  Calendar date in YYYY-MM-DD format. */
    public function __construct(
        public int $id,
        public string $code,
        public string $type,
        public string $customer,
        public string $status,
        public string $deliveryDate,
    ) {}
}
