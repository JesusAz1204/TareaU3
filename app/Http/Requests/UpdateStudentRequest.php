<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('student')->id;
        return [
            'nombre'    => ['required','string','max:120'],
            'correo'    => ['required','email','max:150',"unique:students,correo,$id"],
            'career_id' => ['required','exists:careers,id'],
            'semestre'  => ['required','integer','min:1','max:12'],
        ];
    }
}
