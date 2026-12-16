<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\SkillController as AdminSkillController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\MySpaceController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdvancedFeatureController;
use App\Http\Controllers\Admin\AdvancedAdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/explore-skills', [SkillController::class,'index'])->name('skills.index');
Route::get('/skills/{skill}', [SkillController::class,'show'])->name('skills.show');
Route::get('/contact', [ContactController::class,'show'])->name('contact');
Route::post('/contact', [ContactController::class,'store'])->name('contact.store');

Route::middleware('guest')->group(function(){
    Route::get('/login',[AuthController::class,'showLogin'])->name('login');
    Route::post('/login',[AuthController::class,'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register',[AuthController::class,'showRegister'])->name('register');
    Route::post('/register',[AuthController::class,'register'])->name('register.store');
});
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function(){
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::get('/saved-skills',[AdvancedFeatureController::class,'favorites'])->name('advanced.favorites');
    Route::post('/saved-skills/{skill}',[AdvancedFeatureController::class,'toggleFavorite'])->name('advanced.favorites.toggle');
    Route::get('/recommendations',[AdvancedFeatureController::class,'recommendations'])->name('advanced.recommendations');
    Route::get('/learning-progress',[AdvancedFeatureController::class,'progress'])->name('advanced.progress');
    Route::put('/learning-progress/{skill}',[AdvancedFeatureController::class,'saveProgress'])->name('advanced.progress.save');
    Route::get('/availability',[AdvancedFeatureController::class,'availability'])->name('advanced.availability');
    Route::post('/availability',[AdvancedFeatureController::class,'createSlot'])->name('advanced.availability.store');
    Route::delete('/availability/{slot}',[AdvancedFeatureController::class,'deleteSlot'])->name('advanced.availability.destroy');
    Route::post('/availability/{slot}/book',[AdvancedFeatureController::class,'bookSlot'])->name('advanced.bookings.store');
    Route::patch('/bookings/{booking}',[AdvancedFeatureController::class,'updateBooking'])->name('advanced.bookings.update');
    Route::post('/learning-requests/{skillRequest}/review',[AdvancedFeatureController::class,'review'])->name('advanced.reviews.store');
    Route::get('/certificates',[AdvancedFeatureController::class,'certificates'])->name('advanced.certificates');
    Route::post('/learning-requests/{skillRequest}/certificate',[AdvancedFeatureController::class,'issueCertificate'])->name('advanced.certificates.issue');
    Route::post('/skills/{skill}/report',[AdvancedFeatureController::class,'report'])->name('advanced.reports.store');
    Route::get('/learning-assistant',[AdvancedFeatureController::class,'showAssistant'])->name('advanced.assistant');
    Route::post('/learning-assistant',[AdvancedFeatureController::class,'assistant'])->name('advanced.assistant.run');
    Route::get('/profile',[ProfileController::class,'edit'])->name('profile.edit');
    Route::put('/profile',[ProfileController::class,'update'])->name('profile.update');
    Route::put('/profile/password',[ProfileController::class,'password'])->name('profile.password');
    Route::get('/my-skills/create',[SkillController::class,'create'])->name('skills.create');
    Route::post('/my-skills',[SkillController::class,'store'])->name('skills.store');
    Route::delete('/my-skills/{skill}',[SkillController::class,'destroy'])->name('skills.destroy');
    Route::get('/my-space', [MySpaceController::class, 'index'])->name('my-space');
    Route::post('/skills/{skill}/request',[RequestController::class,'store'])->name('requests.store');
    Route::patch('/requests/{skillRequest}',[RequestController::class,'update'])->name('requests.update');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/messages', [ConversationController::class, 'index'])->name('messages.index');
    Route::post('/messages/start/{skillRequest}', [ConversationController::class, 'start'])->name('messages.start');
    Route::get('/messages/{conversation}', [ConversationController::class, 'show'])->name('messages.show');
    Route::post('/messages/{conversation}', [ConversationController::class, 'send'])->name('messages.send');
});

Route::prefix('admin')->name('admin.')->middleware(['auth','admin'])->group(function(){
    Route::get('/',[AdminDashboardController::class,'index'])->name('dashboard');
    Route::get('/analytics',[AdvancedAdminController::class,'analytics'])->name('analytics');
    Route::get('/reports',[AdvancedAdminController::class,'reports'])->name('reports');
    Route::patch('/reports/{report}',[AdvancedAdminController::class,'updateReport'])->name('reports.update');
    Route::get('/exports/{type}',[AdvancedAdminController::class,'export'])->name('exports');
    Route::resource('users',AdminUserController::class)->except('show');
    Route::resource('categories',AdminCategoryController::class)->except('show');
    Route::resource('skills',AdminSkillController::class)->only(['index','edit','update','destroy']);
});
