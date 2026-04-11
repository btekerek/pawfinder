<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', HomeController::class)->name('home');
Route::get('/pets', [PetController::class, 'index'])->name('pets.index');
Route::get('/contact', [\App\Http\Controllers\ContactController::class, 'show'])->name('contact.form');
Route::post('/contact', [\App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');

// Authenticated
Route::middleware('auth')->group(function () {
    // View a sent contact inquiry
    Route::get('/contact/inquiries/{inquiry}', [\App\Http\Controllers\ContactController::class, 'showInquiry'])->name('contact.inquiry');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Pet CRUD (specific routes BEFORE wildcard)
    Route::get('/pets/my', [PetController::class, 'my'])->name('pets.my');
    Route::get('/pets/create', [PetController::class, 'create'])->name('pets.create');
    Route::post('/pets', [PetController::class, 'store'])->name('pets.store');
    Route::get('/pets/{pet}/edit', [PetController::class, 'edit'])->name('pets.edit');
    Route::put('/pets/{pet}', [PetController::class, 'update'])->name('pets.update');
    Route::delete('/pets/{pet}', [PetController::class, 'destroy'])->name('pets.destroy');

    // Favorites placeholder
    Route::post('/favorites/{pet}', function (\App\Models\Pet $pet) {
        $user = auth()->user();
        $existing = $user->favorites()->where('pet_id', $pet->id)->first();
        if ($existing) {
            $existing->delete();
        } else {
            $user->favorites()->create(['pet_id' => $pet->id]);
        }
        return back();
    })->name('favorites.toggle');

    Route::get('/favorites', function () {
        $pets = auth()->user()->favoritePets()->with('tags')->paginate(12);
        return view('favorites.index', compact('pets'));
    })->name('favorites.index');

    // Applications
    Route::get('/applications/my', [\App\Http\Controllers\AdoptionApplicationController::class, 'my'])->name('applications.my');
    Route::get('/applications/received', [\App\Http\Controllers\AdoptionApplicationController::class, 'received'])->name('applications.received');
    Route::get('/applications/{application}', [\App\Http\Controllers\AdoptionApplicationController::class, 'show'])->name('applications.show');
    Route::patch('/applications/{application}/status', [\App\Http\Controllers\AdoptionApplicationController::class, 'updateStatus'])->name('applications.updateStatus');
    Route::get('/pets/{pet}/apply', [\App\Http\Controllers\AdoptionApplicationController::class, 'create'])->name('applications.create');
    Route::post('/pets/{pet}/apply', [\App\Http\Controllers\AdoptionApplicationController::class, 'store'])->name('applications.store');
    // Chat
    Route::get('/chat', [\App\Http\Controllers\ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/start/{user}', [\App\Http\Controllers\ChatController::class, 'start'])->name('chat.start');
    Route::get('/chat/{conversation}/poll', [\App\Http\Controllers\ChatController::class, 'poll'])->name('chat.poll');
    Route::get('/chat/{conversation}', [\App\Http\Controllers\ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}', [\App\Http\Controllers\ChatController::class, 'store'])->name('chat.store');

    // Admin
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', \App\Http\Controllers\Admin\AdminDashboardController::class)->name('dashboard');

        Route::get('/users', [\App\Http\Controllers\Admin\AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [\App\Http\Controllers\Admin\AdminUserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [\App\Http\Controllers\Admin\AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [\App\Http\Controllers\Admin\AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [\App\Http\Controllers\Admin\AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('/pets', [\App\Http\Controllers\Admin\AdminPetController::class, 'index'])->name('pets.index');
        Route::delete('/pets/{pet}', [\App\Http\Controllers\Admin\AdminPetController::class, 'destroy'])->name('pets.destroy');

        Route::get('/tags', [\App\Http\Controllers\Admin\AdminTagController::class, 'index'])->name('tags.index');
        Route::post('/tags', [\App\Http\Controllers\Admin\AdminTagController::class, 'store'])->name('tags.store');
        Route::put('/tags/{tag}', [\App\Http\Controllers\Admin\AdminTagController::class, 'update'])->name('tags.update');
        Route::delete('/tags/{tag}', [\App\Http\Controllers\Admin\AdminTagController::class, 'destroy'])->name('tags.destroy');

        Route::get('/applications', [\App\Http\Controllers\Admin\AdminApplicationController::class, 'index'])->name('applications.index');

        Route::get('/contact', [\App\Http\Controllers\Admin\AdminContactController::class, 'index'])->name('contact.index');
        Route::get('/contact/{inquiry}', [\App\Http\Controllers\Admin\AdminContactController::class, 'show'])->name('contact.show');
        Route::delete('/contact/{inquiry}', [\App\Http\Controllers\Admin\AdminContactController::class, 'destroy'])->name('contact.destroy');
    });

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Public show (AFTER auth routes to avoid wildcard conflicts)
Route::get('/pets/{pet}', [PetController::class, 'show'])->name('pets.show');

require __DIR__ . '/auth.php';
