<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\testController;
use App\Http\Controllers\ContactFormController;
use App\Http\Controllers\ShopController;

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

Route::get('tests/test', [testController::class, 'index']);

Route::get('shops', [ShopController::class, 'index']);

// Route::resource('contacts', ContactFormController::class);

Route::prefix('contacts') //頭にコンタクトフォームをつける
    ->middleware(['auth']) //認証が必要
    ->name('contacts.') //名前の頭にcontacts.をつける
    ->controller(ContactFormController::class) //コントローラーを指定
    ->group(function () { //グループ化
        Route::get('/', 'index')->name('index'); //一覧表示
        Route::get('/create', 'create')->name('create'); //一覧表示
        Route::post('/', 'store')->name('store'); //保存
        Route::get('/{id}', 'show')->name('show'); //詳細表示
        Route::get('/{id}/edit', 'edit')->name('edit'); //編集表示
        Route::post('/{id}', 'update')->name('update'); //更新
        Route::post('/{id}/destroy', 'destroy')->name('destroy'); //更新
    });

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
