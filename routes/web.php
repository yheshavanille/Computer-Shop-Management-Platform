<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Logout;
use App\Livewire\Auth\Register;
use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\Pages\Dashboard;
use App\Livewire\Public\Pages\BlogPage;
use App\Livewire\Public\Pages\IndexPage;
use App\Livewire\Admin\Pages\Post\IndexPost;
use App\Livewire\Admin\Pages\Post\CreatePost;
use App\Livewire\Admin\Pages\Role\EditRolePage;
use App\Livewire\Admin\Pages\Role\ViewRolePage;
use App\Livewire\Admin\Pages\User\ViewUserPage;
use App\Livewire\Admin\Pages\Role\CreateRolePage;
use App\Livewire\Admin\Pages\User\CreateUserPage;

// public routes
Route::get('/', IndexPage::class)->name('home.page');
Route::get('/blog', BlogPage::class)->name('blog.page');
Route::get('/login', Login::class)->name('login.page');
Route::get('/register', Register::class)->name('register.page');
Route::get('/logout', Logout::class)->name('logout.page');

//admin routes
Route::prefix('admin')
    ->group(function () {

        Route::get('/dashboard', Dashboard::class)->name('admin.dashboard');
        Route::get('/post', IndexPost::class)->name('admin.post.index');
        Route::get('/post/create', CreatePost::class)->name('admin.post.create');
        Route::get('/users', ViewUserPage::class)->name('admin.user.view');
        Route::get('/users/create', CreateUserPage::class)->name('admin.user.create');
        Route::get('/roles', ViewRolePage::class)->name('admin.role.view');
        Route::get('/roles/create', CreateRolePage::class)->name('admin.role.create');
        Route::get('/roles/edit/{role}', EditRolePage::class)->name('admin.role.edit');
    });
