<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTranslationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, Rule|string>|string>
     */
    public function rules(): array
    {
        $locales = config('translations.allowed_locales', ['en', 'fr', 'es']);
        $translationId = $this->route('translation')?->id;

        return [
            'locale' => ['sometimes', 'string', Rule::in($locales)],
            'key' => [
                'sometimes',
                'string',
                'max:190',
                Rule::unique('translations', 'key')->ignore($translationId)->where(
                    fn ($query) => $query->where('locale', $this->input('locale', $this->route('translation')?->locale))
                ),
            ],
            'value' => ['sometimes', 'string'],
            'tags' => ['sometimes', 'array'],
            'tags.*' => ['string', 'max:100'],
        ];
    }
}
