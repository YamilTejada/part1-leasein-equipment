<?php

namespace App\Modules\Equipment\Application;

use App\Modules\Equipment\Application\Contracts\EquipmentRepository;
use App\Modules\Equipment\Domain\EquipmentCode;

final readonly class ValidateEquipmentCodes
{
    public const MAX_CODES = 500;

    public function __construct(private EquipmentRepository $repository) {}

    /**
     * Classify each submitted fragment by case-insensitive, literal substring match.
     * Both result lists preserve input order, spelling, and repeated fragments.
     *
     * @param  list<string>  $codes  Validated, non-empty fragments from the request.
     * @return array{found: list<string>, missing: list<string>}
     */
    public function __invoke(array $codes): array
    {
        $equipmentCodes = array_map(EquipmentCode::normalize(...), $this->repository->codes());
        $found = [];
        $missing = [];

        foreach ($codes as $code) {
            $search = EquipmentCode::normalize($code);

            foreach ($equipmentCodes as $equipmentCode) {
                if (str_contains($equipmentCode, $search)) {
                    $found[] = $code;

                    continue 2;
                }
            }

            $missing[] = $code;
        }

        return ['found' => $found, 'missing' => $missing];
    }
}
