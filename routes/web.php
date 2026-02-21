<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\Admin\ToolsController;
use App\Http\Controllers\PublicInvitationController;
use App\Http\Controllers\WishController;

// Breeze routes (login, register, etc.) will be added by Breeze installer.

Route::get('/', function () {
    $packages = \App\Models\Package::where('is_active', true)->get();
    $templates = \App\Models\Template::where('is_active', true)->latest()->take(6)->get();
    return view('welcome', compact('packages', 'templates'));
});

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Menu: Undangan
    Route::get('/invitations', [App\Http\Controllers\Admin\InvitationController::class, 'index'])->name('admin.invitations');
    Route::get('/invitations/create', [App\Http\Controllers\Admin\InvitationController::class, 'create'])->name('admin.invitations.create');
    Route::post('/invitations', [App\Http\Controllers\Admin\InvitationController::class, 'store'])->name('admin.invitations.store');
    Route::get('/invitations/{invitation}/edit', [App\Http\Controllers\Admin\InvitationController::class, 'edit'])->name('admin.invitations.edit');
    Route::put('/invitations/{invitation}', [App\Http\Controllers\Admin\InvitationController::class, 'update'])->name('admin.invitations.update');
    Route::delete('/invitations/{invitation}', [App\Http\Controllers\Admin\InvitationController::class, 'destroy'])->name('admin.invitations.destroy');

    // Menu: Tema Undangan
    Route::get('/templates', [TemplateController::class, 'index'])->name('admin.templates');
    Route::post('/templates', [TemplateController::class, 'store'])->name('admin.templates.store');

    // Menu: Tools (Compress/Crop/Rotate)
    Route::get('/tools', [ToolsController::class, 'index'])->name('admin.tools');
    Route::post('/tools/compress', [ToolsController::class, 'compress'])->name('admin.tools.compress');
    Route::post('/tools/crop', [ToolsController::class, 'crop'])->name('admin.tools.crop');
    Route::post('/tools/rotate', [ToolsController::class, 'rotate'])->name('admin.tools.rotate');

    // Menu: Data Klien (Admin only)
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
    Route::delete('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.destroy');

    // Menu: Paket (Admin only)
    Route::get('/packages', [App\Http\Controllers\Admin\PackageController::class, 'index'])->name('admin.packages.index');
    Route::post('/packages', [App\Http\Controllers\Admin\PackageController::class, 'store'])->name('admin.packages.store');
    Route::patch('/packages/{package}', [App\Http\Controllers\Admin\PackageController::class, 'update'])->name('admin.packages.update');
});

require __DIR__.'/auth.php';

// Public invitation (Catch-all slug must be at the end)
Route::get('/{slug}', [PublicInvitationController::class, 'show'])->name('invitation.public.show');
Route::post('/{slug}/wishes', [WishController::class, 'store'])->name('wishes.store');
