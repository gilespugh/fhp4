<?php

use App\Http\Controllers\PersonController;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('example');
// });

Route::get('/', function () {
    return view('home');
});

// Principal pages
Route::get('/about', function () {
    return view('about');
});

Route::get('/forms', function () {
    return view('forms');
});

Route::get('/admin', function () {
    return view('admin');
});


Route::get('/contact', function () {
    return view('contact');
});



// Form Navigation
Route::get('/form_navigation/select-next-entry', function () {
    return view('form_navigation.select-next-entry');
});

Route::get('/form_navigation/select-spouse-one', function () {
    return view('form_navigation.select-spouse-one');
});

Route::get('/form_navigation/select-child-add-spouse', function () {
    return view('form_navigation.select-child-add-spouse');
});

// Forms
Route::get('/form/enter-person', function () {
    return view('form.enter-person');
});

Route::get('/form/enter-spouse', function () {
    return view('form.enter-spouse');
});

Route::get('/form/enter-child', function () {
    return view('form.enter-child');
});

Route::get('/form/update-person', function () {
    return view('form.update-person');
});

Route::get('/form/standard-searches', function () {
    return view('form.standard-searches');
});

Route::get('/form/enter-address', function () {
    return view('form.enter-address');
});

Route::get('/form/enter-occupation', function () {
    return view('form.enter-occupation');
});

//Database Controllers
Route::get('/form.enter-person', [PersonController::class, 'store'])->name('person.create');



