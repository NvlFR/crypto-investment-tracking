<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Pastikan hanya pengguna yang terautentikasi yang bisa membuat request ini
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', 'string', 'in:BUY,SELL,SWAP,TOPUP,WITHDRAW'],
            'to_asset_symbol' => ['required', 'string', 'max:20'],
            'to_amount' => ['required', 'numeric', 'gt:0'],
            'from_asset_symbol' => ['required', 'string', 'max:20'],
            'from_amount' => ['required', 'numeric', 'gt:0'],
            'transaction_timestamp' => ['required', 'date'],
            // Aturan untuk fee & spot_price bisa ditambahkan nanti
        ];
    }
}
