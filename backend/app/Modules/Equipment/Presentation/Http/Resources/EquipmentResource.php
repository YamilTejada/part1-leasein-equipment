<?php

namespace App\Modules\Equipment\Presentation\Http\Resources;

use App\Modules\Equipment\Domain\Equipment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Publish the Spanish field names required by the HTTP contract.
 *
 * @property Equipment $resource
 */
final class EquipmentResource extends JsonResource
{
    /** @return array<string, int|string> */
    public function toArray(Request $request): array
    {
        $equipment = $this->resource;

        return [
            'id' => $equipment->id,
            'codigo' => $equipment->code,
            'cliente' => $equipment->customer,
            'tipo' => $equipment->type,
            'estado' => $equipment->status,
            'fecha_entrega' => $equipment->deliveryDate,
        ];
    }
}
