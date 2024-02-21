<?php

use Illuminate\Http\Request;
use Faker\Provider\da_DK\Person;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\SearchidController;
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

//PAGE VIEWS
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

/*
* FORM NAVIGATION
*/

// Form: Select Next Entry
Route::get('/form_navigation/select-next-entry', function () {
    return view('form_navigation.select-next-entry');
});

Route::get('/form_navigation/select-spouse-one', function () {
    return view('form_navigation.select-spouse-one');
});

Route::get('/form_navigation/select-child-add-spouse', function () {
    return view('form_navigation.select-child-add-spouse');
});

// Form Navigation - Search ID Form
Route::get('/form_navigation/search-id', function () {
    return view('form_navigation.search-id');
});

// Form Navigation - Search For Id
Route::get('/people/show', [PersonController::class, 'show'])->name('SearchId.show');




/*
* CRUD FOR ALL FORMS
*
*/
// Common Resource Routes:
// index - Show all listings
// show - Show single listing
// create - Show form to create new listing
// store - Store new listing
// edit - Show form to edit listing
// update - Update listing
// destroy - Delete listing  


/*
* CRUD - PERSON
*/

// // Universal resource controller
// Route::resource('/people', PersonController::class);

// Show All People
Route::get('/people/index', [PersonController::class, 'index']);

// Show Create Form
Route::get('/people/create', [PersonController::class, 'create']);

// Store Person Data
Route::post('/people', [PersonController::class, 'store']);

// Select Person to Edit
Route::get('/people/index', [PersonController::class, 'index']);

// Show Edit Form
Route::get('/people/{person}/edit', [PersonController::class, 'edit'])->name('people.edit');

// Update Person
Route::put('/people/{person}', [PersonController::class, 'update'])->name('people.update');

// Show Delete Form
Route::get('/people/{person}/delete', [PersonController::class, 'delete'])->name('people.delete');

// Destroy a Person Entry
Route::delete('/people/{person}', [PersonController::class, 'destroy'])->name('people.destroy');

// Manage People
Route::get('/people/manage', [PersonController::class, 'manage']);


// Show Single Person
Route::get('/people/{person}', [PersonController::class, 'show'])->name('a_person');

/*
* USER DISPLAY
*/

// // Show Register/Create Form
// Route::get('/register', [UserController::class, 'create'])->middleware('guest');

// // Create New User
// Route::post('/users', [UserController::class, 'store']);

// // Log User Out
// Route::post('/logout', [UserController::class, 'logout'])->middleware('auth');

// // Show Login Form
// Route::get('/login', [UserController::class, 'login'])->name('login')->middleware('guest');

// // Log In User
// Route::post('/users/authenticate', [UserController::class, 'authenticate']);



/* 
* SIMPLE FORM DISPLAY
*/

// Form - Show Person
Route::get('/form/enter-person', function () {
    return view('form.enter-person');
});

// Route::get('/form/enter-person', function () {
//     return view('form.enter-spouse');
// });

Route::get('/form/enter-spouse', function () {
    return view('form.enter-spouse');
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



