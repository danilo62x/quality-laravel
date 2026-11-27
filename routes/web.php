<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Site público ────────────────────────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/certificacoes', [SiteController::class, 'certifications'])->name('certifications');
Route::get('/politica', [SiteController::class, 'policy'])->name('policy');
Route::get('/reportar', [SiteController::class, 'report'])->name('report');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Autenticação (só visitante, layout em branco) ───────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── SGQ (sidebar + topbar, auth-gated mock) ─────────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/nao-conformidades', [AppController::class, 'ncList'])->name('app.ncs');
    Route::get('/app/nao-conformidades/{id}', [AppController::class, 'ncDetail'])->name('app.nc');
    Route::get('/app/auditorias', [AppController::class, 'audits'])->name('app.audits');
    Route::get('/app/documentos', [AppController::class, 'docs'])->name('app.docs');
    Route::get('/app/indicadores', [AppController::class, 'indicators'])->name('app.indicators');
    Route::get('/app/treinamentos', [AppController::class, 'trainings'])->name('app.trainings');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
