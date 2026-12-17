<?php

namespace App\Modules\Equipment\Presentation\Http\Requests;

use App\Modules\Equipment\Application\ValidateEquipmentCodes;
use App\Modules\Equipment\Domain\EquipmentCode;
use Illuminate\Foundation\Http\FormRequest;

final class ValidateEquipmentRequest extends FormRequest
{
    /**
     * Apply the application batch limit and domain length limit at the HTTP boundary.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'codigos' => ['required', 'array', 'list', 'max:'.ValidateEquipmentCodes::MAX_CODES],
            'codigos.*' => ['required', 'string', 'max:'.EquipmentCode::MAX_LENGTH],
        ];
    }

    /** @return list<string> Validated fragments exposed to the application layer. */
    public function codes(): array
    {
        return $this->validated('codigos');
    }
}
