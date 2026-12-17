<?php

namespace App\Modules\Equipment\Presentation\Http\Controllers;

use App\Modules\Equipment\Application\ListEquipment;
use App\Modules\Equipment\Application\ValidateEquipmentCodes;
use App\Modules\Equipment\Presentation\Http\Requests\ValidateEquipmentRequest;
use App\Modules\Equipment\Presentation\Http\Resources\EquipmentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class EquipmentController
{
    /** Return the inventory as the top-level JSON array expected by the client. */
    public function index(Request $request, ListEquipment $listEquipment): JsonResponse
    {
        return response()->json(EquipmentResource::collection($listEquipment())->resolve($request));
    }

    public function validateCodes(
        ValidateEquipmentRequest $request,
        ValidateEquipmentCodes $validateEquipmentCodes,
    ): JsonResponse {
        $result = $validateEquipmentCodes($request->codes());

        return response()->json([
            'encontrados' => $result['found'],
            'no_encontrados' => $result['missing'],
        ]);
    }
}
