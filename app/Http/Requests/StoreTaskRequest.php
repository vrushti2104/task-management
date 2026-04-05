<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;


class StoreTaskRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           'title' => 'required|min:3|max:20',
           'description' => 'nullable|max:200',
           'priority' => 'required|in:low,medium,high',
           'due_date' => 'required|date|after_or_equal:today'
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The title is required.',
            'title.min' => 'The title must be at least 3 character.',
            'title.max' => 'The title must not exceed more than 20 character',
            'description.max' => 'The description should not exceed more than 200 character.',
            'priority.required' => 'The priority is required',
            'priority.in' => 'The priority must be only low, medium, high',
            'due_date.required' => 'Due date must be a date',
            'due_date.after_or_equal' => 'Due date must be After or equal to Today.'
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator)
        {
            if($this->priority == 'high' && $this->due_date)
                {
                    $dueDate = Carbon::parse($this->due_date);
                    if($dueDate->greaterThan(now()->addDays(7)))
                        {
                            $validator->errors()->add('due_date', 'High Priority must be in between 7 days.');
                        }

                }

        });
    }
}