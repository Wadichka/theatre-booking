<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;
use App\Models\Performance;

class UpdatePerformanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->is_admin;
    }

    public function rules(): array
    {
        $performance = $this->route('performance');

        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => [
                'required',
                'date',
                'after:now',
                function ($attribute, $value, $fail) use ($performance) {
                    $dt = Carbon::parse($value);
                    $hour = (int) $dt->format('H');

                    if ($hour < 12 || $hour > 20) {
                        $fail('Время спектакля должно быть в период с 12:00 до 20:00.');
                        return;
                    }

                    $exists = Performance::whereDate('date', $dt->toDateString())
                        ->where('id', '!=', $performance->id)
                        ->exists();
                    if ($exists) {
                        $fail('На этот день уже запланирован другой спектакль.');
                    }
                },
            ],
            'price' => 'required|numeric|min:0',
        ];
    }
}
