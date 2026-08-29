<?php

use App\Livewire\Admin\Categories\CategoryList;
use App\Livewire\Admin\Categories\TrashedCategoryList;
use App\Livewire\Admin\Panel;
use App\Livewire\Admin\Users\UserList;
use Illuminate\Support\Facades\Route;



Route::get(uri: '/', action: Panel::class)->name('panel');
Route::get(uri: '/users', action: UserList::class)->name('admin.users.list')->lazy();
Route::get(uri: '/categories', action: CategoryList::class)->name('admin.categories.list')->lazy();
Route::get(uri: '/trashed_categories', action: TrashedCategoryList::class)->name('admin.trashed_categories.list')->lazy();
