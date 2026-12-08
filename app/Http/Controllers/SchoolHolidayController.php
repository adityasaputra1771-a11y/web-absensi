<?php

namespace App\Http\Controllers;

use App\Models\SchoolHoliday;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SchoolHolidayController extends Controller
{
    private function guardStaff(): void
    {
        abort_unless(Auth::user()?->canManageAttendance(), 403);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->guardStaff();
        SchoolHoliday::create($this->validated($request));
        return back()->with('success', 'Hari libur berhasil ditambahkan.');
    }

    public function update(Request $request, SchoolHoliday $schoolHoliday): RedirectResponse
    {
        $this->guardStaff();
        $schoolHoliday->update($this->validated($request));
        return back()->with('success', 'Hari libur berhasil diperbarui.');
    }

    public function destroy(SchoolHoliday $schoolHoliday): RedirectResponse
    {
        $this->guardStaff();
        $schoolHoliday->delete();
        return back()->with('success', 'Hari libur berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        // A missing status should not prevent saving a new holiday; new entries are active by default.
        if (!$request->exists('is_active')) {
            $request->merge(['is_active' => true]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'category' => ['required', 'in:national,school'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['sometimes', 'boolean'],
            'source_url' => ['nullable', 'url', 'max:500', 'required_if:category,national'],
        ]);
        if ($data['category'] === 'national') {
            $host = strtolower((string) parse_url($data['source_url'], PHP_URL_HOST));
            if (!str_ends_with($host, '.go.id')) {
                throw \Illuminate\Validation\ValidationException::withMessages(['source_url' => 'Gunakan tautan sumber resmi dari domain pemerintah .go.id.']);
            }
            $data['source_year'] = (int) date('Y', strtotime($data['start_date']));
        } else {
            $data['source_year'] = null;
            $data['source_url'] = null;
        }
        return $data;
    }
}
