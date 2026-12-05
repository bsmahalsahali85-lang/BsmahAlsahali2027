<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBorrowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'book_id' => [
                'required',
                'integer',
                Rule::exists('books', 'id')->where(fn ($q) => $q->where('copies_available', '>', 0)),
            ],
            'borrower_name' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date', 'after:today'],
        ];
    }
}
