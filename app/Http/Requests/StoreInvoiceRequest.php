<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreInvoiceRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string','max:2000'],
            'currency' => ['required','string','max:10'],
            'due_date' => ['required','date'],
            'code' => ['required','string','max:255'],
            'unit_amount' => ['required','numeric','min:0'],
            'school_term_id' => [
                'required',
                'integer',
                Rule::exists('school_terms', 'id')->where(function ($q) {
                    $schoolId = auth()->user()?->school_id;
                    $q->where(function ($w) use ($schoolId) {
                          $w->whereNull('school_id');
                          if (!empty($schoolId)) {
                              $w->orWhere('school_id', $schoolId);
                          }
                      });
                }),
            ],
            'assign_all_accountants' => ['sometimes','boolean'],
            'accountants' => ['sometimes','array'],
            'accountants.*' => ['nullable'],

            // audience selectors (IDs from our DB)
            'school_session_id' => ['nullable','integer','exists:school_sessions,id'],
            'school_class_id' => ['nullable','integer','exists:school_classes,id'],
            'school_section_id' => ['nullable','integer','exists:school_sections,id'],

            // items
            'item' => ['sometimes','array'],
            'item.title' => ['sometimes','array'],
            'item.title.*' => ['nullable','string','max:255'],
            'item.amount' => ['sometimes','array'],
            'item.amount.*' => ['nullable','numeric','min:0'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $acct = (array) ($this->input('accountants', []) ?? []);
            $acct = array_values(array_filter($acct, fn ($x) => $x !== null && $x !== ''));

            // If "all" is used, it must be alone (no mixing)
            if (in_array('all', $acct, true) && count($acct) > 1) {
                $v->errors()->add('accountants', 'If "all" is selected, you cannot select other accountants.');
                return;
            }

            // If not "all", validate each as existing user id
            if (!empty($acct) && !in_array('all', $acct, true)) {
                foreach ($acct as $id) {
                    if (!is_numeric($id)) {
                        $v->errors()->add('accountants', 'Invalid accountant selection.');
                        break;
                    }
                }
                // Ensure user ids exist
                $ids = array_map('intval', array_filter($acct, 'is_numeric'));
                $existsCount = \App\Models\User::whereIn('id', $ids)->count();
                if ($existsCount !== count($ids)) {
                    $v->errors()->add('accountants', 'One or more selected accountants are invalid.');
                }
            }
        });
    }
}


