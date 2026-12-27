<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|max:255',
            'description' => 'max:500',
            'location' => 'required',
            'start_date' => 'required',
            'end_date' => 'required|date|after:start_date',
            'dance_group_member_id' => 'required|exists:dance_group_members,id',
            'age_group_ids' => 'array',
            'age_group_ids.*' => 'exists:age_groups,id',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Pasākuma nosaukums lauks ir obligāts.',
            'name.max' => 'Pasākuma nosaukumam jābūt līdz 255 simboliem.',
            'description.max' => 'Aprakstam jabūt līdz 500 simboliem.',
            'start_date.required' => 'Norādiet sākuma datumu un laiku,',
            'end_date.required' => 'Norādiet beigu datumu un laiku',
            'end_date.after' => 'Beigu datumam jābūt vēlākam par sākuma datumu',
            'dance_group_member_id' => 'Nav norādīts veidotājs',
        ];
    }
}
