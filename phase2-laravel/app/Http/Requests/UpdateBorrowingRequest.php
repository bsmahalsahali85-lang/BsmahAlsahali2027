<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBorrowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        $borrowing = $this->route('borrowing');

        return $user->isAdmin() || ($borrowing && $borrowing->user_id === $user->id);
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['borrowed', 'returned'])],
        ];
    }
}
