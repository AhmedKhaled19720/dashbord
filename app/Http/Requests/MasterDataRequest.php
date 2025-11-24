<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MasterDataRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $key = $this->route('key');
        $isPartners = $key === 'partners';

        $rules = [];

        // For partners, only image is required
        if ($isPartners) {
            // Image is required for create, optional for update
            if ($this->isMethod('post')) {
                $rules['image'] = ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'];
            } else {
                $rules['image'] = ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'];
            }
        } else {
            // For other keys, all fields are available
            $rules = [
                'name' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string', 'max:1000'],
                'value' => ['nullable', 'string', 'max:500'],
                'is_active' => ['nullable', 'boolean'],
            ];

            // Image is required for create, optional for update
            if ($this->isMethod('post')) {
                $rules['image'] = ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'];
            } else {
                $rules['image'] = ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'];
            }
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => __('The name field is required.'),
            'name.max' => __('The name may not be greater than :max characters.'),
            'description.max' => __('The description may not be greater than :max characters.'),
            'value.max' => __('The value may not be greater than :max characters.'),
            'image.required' => __('The image field is required.'),
            'image.image' => __('The file must be an image.'),
            'image.mimes' => __('The image must be a file of type: :values.'),
            'image.max' => __('The image may not be greater than :max kilobytes.'),
        ];
    }
}
