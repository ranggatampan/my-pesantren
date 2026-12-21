<?php

namespace App\Http\Requests\Admin;

use App\Models\PsbSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePsbSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'judul_utama' => ['required', 'string', 'max:180'],
            'subjudul' => ['required', 'string', 'max:1000'],
            'steps' => ['required', 'array', 'size:4'],
            'steps.*.title' => ['required', 'string', 'max:80'],
            'steps.*.meta' => ['required', 'string', 'max:60'],
            'steps.*.description' => ['required', 'string', 'max:300'],
            'steps.*.icon' => ['required', 'string', Rule::in(array_keys(PsbSetting::STEP_ICONS))],
            'requirements_text' => ['required', 'string', 'max:2000'],
            'jadwal_judul' => ['required', 'string', 'max:120'],
            'gelombang' => ['required', 'string', 'max:60'],
            'periode' => ['required', 'string', 'max:120'],
            'kuota' => ['required', 'string', 'max:80'],
            'tanggal_tes' => ['required', 'string', 'max:120'],
            'catatan_kaki' => ['required', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<int, string>
     */
    public function parsedRequirements(): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $this->validated('requirements_text')) ?: [];

        return array_values(array_filter(
            array_map(static fn (string $line): string => trim($line), $lines),
            static fn (string $line): bool => $line !== '',
        ));
    }
}
