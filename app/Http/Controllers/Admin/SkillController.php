<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SkillController extends Controller
{
    /**
     * Display all skills.
     */
    public function index()
    {
        $skills = Skill::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10);

        return Inertia::render('Admin/Skills/Index', [
            'skills' => $skills,
        ]);
    }

    /**
     * Show the form for creating a skill.
     */
    public function create()
    {
        return Inertia::render('Admin/Skills/Create');
    }

    /**
     * Store a new skill.
     */
    public function store(Request $request)
    {
        $data = $this->validateSkill($request);

        Skill::create($data);

        return to_route('admin.skills.index')
            ->with('success', 'Skill added successfully.');
    }

    /**
     * Show the form for editing a skill.
     */
    public function edit(Skill $skill)
    {
        return Inertia::render('Admin/Skills/Edit', [
            'skill' => $skill,
        ]);
    }

    /**
     * Update an existing skill.
     */
    public function update(Request $request, Skill $skill)
    {
        $data = $this->validateSkill($request);

        $skill->update($data);

        return to_route('admin.skills.index')
            ->with('success', 'Skill updated successfully.');
    }

    /**
     * Delete a skill.
     */
    public function destroy(Skill $skill)
    {
        $skill->delete();

        return to_route('admin.skills.index')
            ->with('success', 'Skill deleted successfully.');
    }

    /**
     * Validate skill information.
     */
    private function validateSkill(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_visible'] = $request->boolean('is_visible');

        return $data;
    }
}
