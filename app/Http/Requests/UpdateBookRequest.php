<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }


    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422)
        );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->route('book');

        return [
            'author_id' => 'sometimes|integer|exists:authors,id',
            'title' => 'sometimes|string|min:2|max:255',
            'isbn' => 'sometimes|string|min:5|max:20|unique:books,isbn,' . $id,
            'published_year' => 'sometimes|digits:4|integer|min:1000|max:' . date('Y')
        ];
    }
}
