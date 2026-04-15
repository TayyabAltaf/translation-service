<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTranslationRequest extends FormRequest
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

        return [
            'locale' => ['required', 'string', Rule::in($locales)],
            'key' => [
                'required',
                'string',
                'max:190',
                Rule::unique('translations', 'key')->where(
                    fn ($query) => $query->where('locale', $this->input('locale'))
                ),
            ],
            'value' => ['required', 'string'],
            'tags' => ['sometimes', 'array'],
            'tags.*' => ['string', 'max:100'],
        ];
    }
}
