<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->guard('admin')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $menuId = $this->route('menu') ? $this->route('menu')->id : null;

        return [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:menus,slug,' . $menuId,
            'url' => 'nullable|url|max:255',
            'parent_id' => 'nullable|exists:menus,id',
            'order' => 'required|integer|min:0',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The menu title is required.',
            'slug.required' => 'The menu slug is required.',
            'slug.unique' => 'This slug is already taken.',
            'url.url' => 'Please enter a valid URL.',
            'parent_id.exists' => 'The selected parent menu does not exist.',
            'order.required' => 'The order field is required.',
            'order.integer' => 'The order must be a number.',
        ];
    }
}
