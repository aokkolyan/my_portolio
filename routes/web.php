<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AdminController;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::post('/contact', [PortfolioController::class, 'storeMessage'])->name('portfolio.contact.store');

Route::get('/admin/login', [AdminController::class, 'loginView'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login']);
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::post('/admin/projects', [AdminController::class, 'storeProject'])->name('admin.projects.store');
Route::put('/admin/projects/{project}', [AdminController::class, 'updateProject'])->name('admin.projects.update');
Route::delete('/admin/projects/{project}', [AdminController::class, 'deleteProject'])->name('admin.projects.destroy');

Route::post('/admin/messages/{message}/read', [AdminController::class, 'toggleMessageRead'])->name('admin.messages.toggle-read');
Route::delete('/admin/messages/{message}', [AdminController::class, 'deleteMessage'])->name('admin.messages.destroy');
