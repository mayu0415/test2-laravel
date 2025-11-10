<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            'name' => ['required'],
            'price' => ['required', 'numeric', 'between:0,10000'],
            'seasons' => ['required', 'array', 'min:1'],
            'seasons.*' => ['exists:seasons,id'],
            'description' => ['required', 'max:120'],
            'image' => ['nullable', 'image', 'mimes:png,jpeg', 'max:2048'],
        ];
    }

    public function messages()
    {
            return [
                'name.required' => '商品名を入力してください',
                'price.required' => '値段を入力してください',
                'price.numeric' => '数値で入力してください',
                'price.between' => '0∼10,000円以内で入力してください',
                'seasons.required' => '季節を選択してください',
                'description.required' => '商品説明を入力してください',
                'description.max' => '120文字以内で入力してください',
                'image.required' => '商品画像を登録してください',
                'image.mimes' => '「.png」または「.jpeg」形式でアップロードしてください',
            ];
    }
}
