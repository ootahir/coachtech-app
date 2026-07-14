<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExhibitionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'image' => ['required', 'file', 'mimetypes:image/jpeg,image/png'],
            'category_ids' => ['required', 'array', 'min:1'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'condition_id' => ['required', 'integer', 'exists:conditions,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'brand_name' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => '商品名は入力必須です',
            'description.required' => '商品説明は入力必須です',
            'description.max' => '商品説明は最大255文字までです',
            'image.required' => '商品画像のアップロードは必須です',
            'image.mimetypes' => '商品画像はpngまたはjpeg形式で選択してください',
            'category_ids.required' => '商品のカテゴリーは選択必須です',
            'category_ids.min' => '商品のカテゴリーは選択必須です',
            'condition_id.required' => '商品の状態は選択必須です',
            'price.required' => '商品価格は入力必須です',
            'price.numeric' => '商品価格は数値である必要があります',
            'price.min' => '商品価格は0円以上である必要があります',
        ];
    }
}