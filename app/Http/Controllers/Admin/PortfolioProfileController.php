<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioProfileController extends Controller
{
    /**
     * Display the portfolio profile editing page.
     */
    public function edit(): Response
    {
        $profile = PortfolioProfile::query()->first();

        return Inertia::render('Admin/Profile/Edit', [
            'profile' => $profile,
        ]);
    }

    /**
     * Save or update the portfolio profile.
     */
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'professional_title' => ['nullable', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'introduction' => ['nullable', 'string'],
            'biography' => ['nullable', 'string'],
            'hobbies' => ['nullable', 'string'],
            'goals' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'profile_image' => ['nullable', 'image', 'max:3072'],
        ]);

        $profile = PortfolioProfile::query()->first()
            ?? new PortfolioProfile;

        if ($request->hasFile('profile_image')) {
            $newImage = $request->file('profile_image')
                ->store('portfolio/profile', 'public');

            if ($newImage === false) {
                return back()
                    ->withErrors([
                        'profile_image' => 'The profile image could not be uploaded. Please try again.',
                    ])
                    ->withInput();
            }

            if ($profile->profile_image_path) {
                Storage::disk('public')->delete(
                    $profile->profile_image_path
                );
            }

            $profile->profile_image_path = $newImage;
        }

        unset($data['profile_image']);

        $profile->fill($data);
        $profile->save();

        return to_route('admin.profile.edit')
            ->with('success', 'Portfolio profile updated successfully.');
    }
}
