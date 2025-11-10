<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:120',
            'price' => 'required|numeric|min:0|max:10000',
            'seasons' => 'required|array',
            'image' => 'required|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => '商品名を入力してください',
            'description.required' => '商品説明を入力してください',
            'description.max' => '商品説明は120文字以内で入力してください。',
            'price.required' => '値段を入力してください',
            'price.numeric' => '数値で入力してください。',
            'price.min' => '0~10000円以内で入力ししてください。',
            'price.max' => '0~10000円以内で入力ししてください。',
            'seasons.required' => '季節を選択してください',
            'image.required' => '商品画像を登録してください',
            'image.mimes' => "「.png」または「.jpeg」形式でアップロードしてください",
        ];
    }
}
