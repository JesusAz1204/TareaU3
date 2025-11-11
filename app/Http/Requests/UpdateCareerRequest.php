<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCareerRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('career')->id;
        return ['nombre' => ['required','string','max:100',"unique:careers,nombre,$id"]];
    }
}
