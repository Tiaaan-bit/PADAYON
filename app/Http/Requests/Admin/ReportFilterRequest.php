<?php

namespace App\Http\Requests\Admin;

use App\Enums\Admin\Report\ReportPeriod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mode' => ['nullable', Rule::in(['period', 'single', 'range', 'compare'])],

            'period' => ['nullable', Rule::enum(ReportPeriod::class)],

            'date' => ['required_if:mode,single', 'nullable', 'date'],

            'start_date' => ['required_if:mode,range,compare', 'nullable', 'date'],

            'end_date' => ['required_if:mode,range,compare', 'nullable', 'date', 'after_or_equal:start_date'],

            'compare_start_date' => ['required_if:mode,compare', 'nullable', 'date'],

            'compare_end_date' => ['required_if:mode,compare', 'nullable', 'date', 'after_or_equal:compare_start_date'],
        ];
    }

    public function period(): ReportPeriod
    {
        return ReportPeriod::tryFrom($this->input('period', ReportPeriod::THIS_MONTH->value)) ?? ReportPeriod::THIS_MONTH;
    }

    public function mode(): string
    {
        return $this->input('mode') ?: 'period';
    }
}
