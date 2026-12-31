<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AcademicYearController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $academicYears = AcademicYear::latest()->paginate(15);
        return view('admin.academic-years.index', compact('academicYears'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    // Format must be YYYY/YYYY where second year = first year + 1
                    $parts = explode('/', $value);
                    if (count($parts) !== 2) {
                        $fail('Academic year format must be like 2026/2027');
                    }
                    $firstYear = (int) $parts[0];
                    $secondYear = (int) $parts[1];
                    if ($secondYear !== $firstYear + 1) {
                        $fail('The second year must be the first year + 1 (e.g., 2026/2027)');
                    }
                },
                // Custom unique check that ignores the current record on update
                Rule::unique('academic_years', 'name')->ignore($request->only('id')),
            ],
        ]);

        AcademicYear::create($validated);

        return back()
            ->with('success', 'Academic year created successfully.')
            ->with('error', '');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AcademicYear $academicYear)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($academicYear) {
                    // Format must be YYYY/YYYY where second year = first year + 1
                    $parts = explode('/', $value);
                    if (count($parts) !== 2) {
                        $fail('Academic year format must be like 2026/2027');
                    }
                    $firstYear = (int) $parts[0];
                    $secondYear = (int) $parts[1];
                    if ($secondYear !== $firstYear + 1) {
                        $fail('The second year must be the first year + 1 (e.g., 2026/2027)');
                    }
                    // Check uniqueness ignoring the current record being edited
                    $existing = AcademicYear::where('name', $value)
                        ->where('id', '!=', $academicYear->id)
                        ->exists();
                    if ($existing) {
                        $fail('The academic year name must be unique.');
                    }
                },
            ],
        ]);

        $academicYear->update($validated);

        return back()
            ->with('success', 'Academic year updated successfully.')
            ->with('error', '');
    }

    /**
     * Set the specified academic year as current.
     */
    public function setCurrent(AcademicYear $academicYear)
    {
        DB::transaction(function () use ($academicYear) {
            AcademicYear::where('is_current', true)->update(['is_current' => false]);
            $academicYear->update(['is_current' => true]);
        });

        return back()
            ->with('success', 'Current academic year set successfully.');
    }
}