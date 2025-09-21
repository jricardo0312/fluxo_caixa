<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Ou lógica de autorização mais complexa
    }

    public function rules()
    {
        return [
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'type' => 'required|in:revenue,expense',
            'date' => 'required|date',
            'category_id' => 'nullable|exists:categories,id',
        ];
    }
}
