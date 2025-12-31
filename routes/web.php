<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

route::get('/', [ContactController::class, 'index'])->name('index');

route::get('/create', [ContactController::class, 'create'])->name('create');
route::post('/create', [ContactController::class, 'store'])->name('store');

route::get('/edit/{contact}', [ContactController::class, 'edit'])->name('edit');
route::put('/edit/{contact}', [ContactController::class, 'update'])->name('update');

route::delete('delete/{contact}', [ContactController::class, 'destroy'])->name('destroy');
