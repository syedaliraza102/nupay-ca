<?php

namespace App\Http\Requests;

class AllocateIncomeStudentRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'other_income' => $this->boolean('other_income'),
            'allocate_undeposited_fund' => $this->boolean('allocate_undeposited_fund'),
            'multi_students' => $this->boolean('multi_students'),
        ]);
    }

    public function rules(): array
    {
        return [
            'student_id' => [
                'nullable',
                'integer',
                'exists:students,id'
            ],
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['integer', 'exists:students,id'],
            'student_amounts' => ['nullable', 'array'],
            'invoice_student_id' => ['nullable', 'integer', 'exists:invoice_students,id'],
            'multi_students' => ['nullable', 'boolean'],
            'allocate_undeposited_fund' => ['nullable', 'boolean'],
            'other_income' => ['nullable', 'boolean'],
            'undeposited_fund' => ['required_if:allocate_undeposited_fund,true', 'nullable', 'integer', 'exists:school_undeposited_deposits,id'],
            'selected_income_id' => ['required','integer','exists:school_incomes,id'],
            'category_id' => ['required','integer','exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'undeposited_fund.required_if' => 'Please select an undeposited fund.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $otherIncome = (bool) $this->boolean('other_income');
            $allocateUdf = (bool) $this->boolean('allocate_undeposited_fund');
            $multi = (bool) $this->boolean('multi_students');
            $ids = (array) $this->input('student_ids', []);
            if (! $otherIncome && ! $allocateUdf && ! $multi && ! $this->filled('student_id')) {
                $validator->errors()->add('student_id', 'Please select a student, or choose Other Income, Allocate to Undeposited Fund, or Select Multiple Students.');
            }
            if ($multi) {
                if (count($ids) < 2) {
                    $validator->errors()->add('student_ids', 'Please select at least two students.');
                }
            }
        });
    }
}


