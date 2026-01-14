<?php

use App\Http\Controllers\Test;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Frontend\RatingController;
use App\Http\Controllers\Frontend\ArticleController;
use App\Http\Controllers\Frontend\CommentController;
use App\Http\Controllers\Frontend\CategoryController;
use Illuminate\Support\Facades\Auth;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| Root (non-localized)
|--------------------------------------------------------------------------
| Always redirect / to localized login
*/

Route::get('/', function () {
    return redirect(LaravelLocalization::getCurrentLocale() . '/login');
});

/*
|--------------------------------------------------------------------------
| Localized routes
|--------------------------------------------------------------------------
*/
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [
        'localeSessionRedirect',
        'localeViewPath'
    ]
], function () {

    /*
    |--------------------------------------------------------------------------
    | Auth routes (Breeze)
    |--------------------------------------------------------------------------
    */
    require __DIR__ . '/auth.php';

    /*
    |--------------------------------------------------------------------------
    | Authenticated users only
    |--------------------------------------------------------------------------
    */
    Route::middleware(['auth', 'verified'])->group(function () {

        Route::get('/home', [ArticleController::class, 'index'])->name('home');

        Route::get('/dashboard', [ArticleController::class, 'index'])
            ->name('dashboard');

        Route::post('uploadExcel', [ArticleController::class, 'uploadExcel'])->name('uploadExcel');

        Route::get('export/', [ArticleController::class, 'export'])->name('export');

        Route::get('articles', function () {
            return view('frontend.articles.index');
        })->name('articles.index');

        Route::resource('articles', ArticleController::class);

        // Route::resource('articles', ArticleController::class);

        Route::resource('tags', TagController::class);

        Route::get('my-articles', [ArticleController::class, 'myArticles'])->name('articles.my');

        Route::post('articles/{article}/submit', [ArticleController::class, 'submitForReview'])
            ->name('articles.submit');

        Route::post(
            'categories/{category}/subscribe',
            [CategoryController::class, 'toggleSubscribe']
        )->middleware('auth')->name('categories.subscribe');

        Route::resource('categories', CategoryController::class);

        Route::post('articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
        Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

        Route::post('articles/{article}/rate', [RatingController::class, 'store'])->name('ratings.store');

        Route::get('notifications', function () {
            $notifications = Auth::user()->notifications;
            Auth::user()->unreadNotifications->markAsRead();

            return view('frontend.notifications.index', compact('notifications'));
        })->middleware('auth')->name('notifications.index');

        Route::delete('/notifications/{notification}', function ($notificationId) {
            Auth::user()
                ->notifications()
                ->where('id', $notificationId)
                ->delete();
            return back()->with('success', 'Notification deleted');
        })->name('notifications.delete');

        Route::delete('/notifications', function () {
            Auth::user()->notifications()->delete();
            return back()->with('success', 'All notifications deleted');
        })->name('notifications.clear');
    });

    /*
    |--------------------------------------------------------------------------
    | Admin (localized + protected)
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')
        ->name('admin.')
        ->middleware(['admin_auth'])
        ->group(function () {

            Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
                ->name('dashboard');

            Route::post(
                'users/{user}/issue-token',
                [App\Http\Controllers\Admin\UserController::class, 'issueToken']
            )->name('users.issue-token');

            Route::get('users/trash', [UserController::class, 'trash'])
                ->name('users.trash');

            Route::post('users/{id}/restore', [UserController::class, 'restore'])
                ->name('users.restore');

            Route::post('permissions', [RoleController::class, 'storePermission'])
                ->name('permissions.store');

            Route::delete('users/{id}/force-delete', [UserController::class, 'forceDelete'])
                ->name('users.forceDelete');

            Route::resource('roles', RoleController::class);
            Route::resource('users', UserController::class);
            Route::resource('articles', \App\Http\Controllers\Admin\ArticleAdminController::class);
            Route::resource('categories', \App\Http\Controllers\Admin\CategoryAdminController::class);

            Route::get('trash', [\App\Http\Controllers\Admin\TrashController::class, 'index'])
                ->name('trash.index');

            Route::post('trash/articles/{id}/restore', [\App\Http\Controllers\Admin\TrashController::class, 'restoreArticle'])
                ->name('trash.articles.restore');

            Route::delete('trash/articles/{id}', [\App\Http\Controllers\Admin\TrashController::class, 'forceDeleteArticle'])
                ->name('trash.articles.forceDelete');
        });
});

/*
|--------------------------------------------------------------------------
| Profile (non-localized, Breeze default)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
