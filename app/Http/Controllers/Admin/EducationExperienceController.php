<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EducationExperience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EducationExperienceController extends Controller
{
    /**
     * Display all education and experience records.
     */
    public function index(): Response
    {
        $experiences = EducationExperience::query()
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->paginate(10);

        return Inertia::render('Admin/Education/Index', [
            'experiences' => $experiences,
        ]);
    }

    /**
     * Show the form for creating a record.
     */
    public function create(): Response
    {
        return Inertia::render('Admin/Education/Create');
    }

    /**
     * Store a new education or experience record.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateExperience($request);

        EducationExperience::create($data);

        return to_route('admin.education.index')
            ->with('success', 'Education or experience record added successfully.');
    }

    /**
     * Show the form for editing a record.
     */
    public function edit(EducationExperience $education): Response
    {
        return Inertia::render('Admin/Education/Edit', [
            'experience' => $education,
        ]);
    }

    /**
     * Update an existing record.
     */
    public function update(
        Request $request,
        EducationExperience $education
    ): RedirectResponse {
        $data = $this->validateExperience($request);

        $education->update($data);

        return to_route('admin.education.index')
            ->with('success', 'Education or experience record updated successfully.');
    }

    /**
     * Delete a record.
     */
    public function destroy(EducationExperience $education): RedirectResponse
    {
        $education->delete();

        return to_route('admin.education.index')
            ->with('success', 'Education or experience record deleted successfully.');
    }

    /**
     * Validate education and experience information.
     *
     * @return array<string, mixed>
     */
    private function validateExperience(Request $request): array
    {
        $data = $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'institution' => ['required', 'string', 'max:255'],
            'details' => ['required', 'string'],
            'year' => ['required', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_visible'] = $request->boolean('is_visible');

        return $data;
    }
}
