
<?php

use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\EducationExperienceController;
use App\Http\Controllers\Admin\PortfolioProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\ContactController;
use App\Models\EducationExperience;
use App\Models\PortfolioProfile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

// Public Portfolio Homepage
Route::get('/', function () {
    $profile = PortfolioProfile::query()->first();

    $projects = Project::query()
        ->where('is_published', true)
        ->orderByDesc('created_at')
        ->orderBy('sort_order')
        ->get()
        ->map(fn (Project $project) => [
            'id' => $project->id,
            'title' => $project->title,
            'description' => $project->description,
            'technologies' => $project->technologies,
            'image_url' => $project->image_path
                ? asset('storage/'.$project->image_path)
                : null,
            'document_url' => $project->document_path
                ? asset('storage/'.$project->document_path)
                : null,
        ]);

    $skills = Skill::query()
        ->where('is_visible', true)
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get(['id', 'name', 'description']);

    $experiences = EducationExperience::query()
        ->where('is_visible', true)
        ->orderBy('sort_order')
        ->orderByDesc('created_at')
        ->get([
            'id',
            'category',
            'institution',
            'details',
            'year',
        ]);

    return Inertia::render('Welcome', [
        'profile' => [
            'full_name' => $profile->full_name ?? 'Diane Caryl C. Largoza',
            'professional_title' => $profile?->professional_title,
            'tagline' => $profile?->tagline,
            'introduction' => $profile?->introduction,
            'biography' => $profile?->biography,
            'hobbies' => $profile?->hobbies,
            'goals' => $profile?->goals,
            'email' => $profile?->email,
            'location' => $profile?->location,
            'image_url' => $profile?->profile_image_path
                ? asset('storage/'.$profile->profile_image_path)
                : null,
        ],
        'projects' => $projects,
        'skills' => $skills,
        'experiences' => $experiences,
    ]);
})->name('home');

// Protected Admin Pages
Route::middleware(['auth', 'portfolio.owner'])->group(function () {

    Route::get('/dashboard', function () {
        $totalProjects = Project::count();
        $publishedProjects = Project::where('is_published', true)->count();
        $draftProjects = Project::where('is_published', false)->count();

        $recentProjects = Project::query()
            ->orderByDesc('created_at')
            ->take(5)
            ->get(['id', 'title', 'is_published']);

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalProjects' => $totalProjects,
                'publishedProjects' => $publishedProjects,
                'draftProjects' => $draftProjects,
            ],
            'recentProjects' => $recentProjects,
        ]);
    })->name('dashboard');

    // Portfolio Profile Management
    Route::get('admin/profile/edit', [
        PortfolioProfileController::class,
        'edit',
    ])->name('admin.profile.edit');

    Route::put('admin/profile', [
        PortfolioProfileController::class,
        'update',
    ])->name('admin.profile.update');

    // Project Management
    Route::resource('admin/projects', ProjectController::class)
        ->names('admin.projects');

    // Skills Management
    Route::resource('admin/skills', SkillController::class)
        ->except(['show'])
        ->names('admin.skills');

    // Education and Experience Management
    Route::resource('admin/education', EducationExperienceController::class)
        ->except(['show'])
        ->names('admin.education');

    // Private Contact Message Inbox
    Route::get('admin/messages', [
        ContactMessageController::class,
        'index',
    ])->name('admin.messages.index');

    Route::patch('admin/messages/{contactMessage}/read', [
        ContactMessageController::class,
        'markAsRead',
    ])->name('admin.messages.read');
});

require __DIR__.'/settings.php';
