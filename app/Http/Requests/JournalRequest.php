<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JournalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return ['reference' => 'required|string|max:80', 'date' => 'required|date_format:Y-m-d', 'payee' => 'nullable|string|max:255', 'document' => 'nullable|string|max:255', 'memo' => 'required|string|max:4000', 'opening' => 'sometimes|boolean', 'closing' => 'sometimes|boolean', 'version' => 'sometimes|integer|min:1', 'lines' => 'required|array|min:2|max:200', 'lines.*.account_id' => 'required|integer', 'lines.*.debit' => 'required|string', 'lines.*.credit' => 'required|string', 'lines.*.program_id' => 'nullable|integer', 'lines.*.cost_center_id' => 'nullable|integer', 'lines.*.flow' => 'nullable|string|max:30', 'lines.*.memo' => 'nullable|string|max:255'];
    }
}
