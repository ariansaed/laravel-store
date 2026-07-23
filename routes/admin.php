<?php

use App\Livewire\Admin\Panel;
use App\Livewire\Admin\Users\UserList;
use Illuminate\Support\Facades\Route;



Route::get(uri: '/', action: Panel::class)->name('panel');
Route::get(uri: '/users', action: UserList::class)->name('admin.users.list')->lazy();
