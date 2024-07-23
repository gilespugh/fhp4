<?php

use Illuminate\Http\Request;
use Faker\Provider\da_DK\Person;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\SearchidController;
use App\Http\Controllers\SearchIdsController;
use App\Http\Controllers\OccupationController;
use App\Http\Controllers\MarriagePersonController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\SelectNextEntryController;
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

/*
* REVIEW NAVIGATION TO CREATE A LANDING PAGE THAT STARTS WITH THE LOGIN PAGE
* AND AN OPTION TO GO TO THE REGISTRATION PAGE.
* THE REGISTRATION PAGE MUST HAVE A BUFFER AND PROMPT AN EMAIL TO PROCESS ENTRY
* OF A NEW MEMBER TO THE SITE
*/

//PAGE VIEWS
Route::get('/home', function () {
    return view('home');
});

// Principal pages
Route::get('/about', function () {
    return view('about');
})->middleware('auth');

Route::get('/forms', function () {
    return view('forms');
})->middleware('auth');


Route::get('/contact', function () {
    return view('contact');
});

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
});

/* 
* COMPONENT CONTROLLERS
*/ 



/*
* FORM NAVIGATION
*/

// Form: Select Next Entry
Route::get('/form_navigation/select-next-entry/{first_name}/{last_name}', [SelectNextEntryController::class, 'show'])->name('selectNextEntries.show')->middleware('auth');


// Form Navigation - Search For Id
Route::get('/people/show', [PersonController::class, 'show'])->name('SearchId.show')->middleware('auth');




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
* CRUD - PEOPLE
*/

// // Universal resource controller
// Route::resource('/people', PersonController::class);

// Show All People
Route::get('/people/index', [PersonController::class, 'index'])->middleware('auth');

// Show Create Form
Route::get('/people/create', [PersonController::class, 'create'])->name('people.create')->middleware('auth');

// Store Person Data
Route::post('/people/store', [PersonController::class, 'store'])->name('people.store')->middleware('auth');

// Show Edit Form
Route::get('/people/{person}/edit', [PersonController::class, 'edit'])->name('people.edit')->middleware('auth');

// Update Person
Route::put('/people/{person}', [PersonController::class, 'update'])->name('people.update')->middleware('auth');

// Destroy a Person Entry
Route::delete('/people/{person}', [PersonController::class, 'destroy'])->name('people.destroy')->middleware('auth');

// Manage People
Route::get('/people/manage', [PersonController::class, 'manage'])->middleware('auth');


// Show Single Person
Route::get('/people/show', [PersonController::class, 'show'])->name('people.show')->middleware('auth');

// Search Single ID - Form
Route::get('/people/search-id', function () {
    return view('people.search-id');
})->middleware('auth');

/*
* CRUD - MARRIAGE SEARCH
*/

// SEARCH FOR TWO PEOPLE TO LINK IN MARRIAGE/PARTNERSHIP
Route::get('/searches/search-twoIds', [SearchIdsController::class, 'show'])->name('searches.twoIds')->middleware('auth');

// Access people in a marriage 
Route::get('/searches/search-marriage-by-ids', [SearchIdsController::class, 'index'])->name('searches.search-marriage-by-ids')->middleware('auth');

// Identify the marriage id
Route::get('/searches/edit', [SearchIdsController::class, 'edit'])->name('searches.edit')->middleware('auth');


/*
* CRUD - MARRIAGE_PEOPLE
*/

Route::controller( MarriagePersonController::class)->group(function () {
    
    Route::get('/marriage_people/create', 'create')->name('marriage_people.create')->middleware('auth');
    
    Route::post('/marriage_people/store', 'store')->name('marriage_people.store')->middleware('auth');
    
    // Route::get('/marriage_people/{marriage_people}/{person}/{spouse}/edit', 'edit')->name('marriage_people.edit')->middleware('auth');

    Route::get('/marriage_people/edit', 'edit')->name('marriage_people.edit')->middleware('auth');
    
    Route::put('/marriage_people/{marriage_people}', 'update')->name('marriage_people.update')->middleware('auth');

    Route::get('/marriage_people/search-ids-with-name', 'show')->name('marriage_people.show')->middleware('auth');

});



/*
* CRUD - ADDRESSES
*/

// Use of Route Group Controller approach
Route::controller( AddressController::class)->group(function () {
    Route::get('/addresses/create', 'create')->name('addresses.create');
    Route::get('/addresses/createWithinPerson', 'createWithinPerson')->name('addresses.createWithinPerson');
    Route::get('/addresses', 'index')->name('addresses.index');
    Route::get('/addresses', 'show')->name('addresses.show');   
    Route::post('/addresses', 'store')->name('addresses.store');
    Route::get('/addresses/edit/{address}/{person}', 'edit')->name('addresses.edit');
    Route::put('/addresses/{address}', 'update')->name('addresses.update');
    Route::delete('/addresses/{address}', 'destroy')->name('addresses.destroy');    
})->middleware('auth');

Route::get('/addresses/search-id-create', function () {
    return view('addresses.search-id-create');
})->middleware('auth');

Route::get('/addresses/search-id-edit', function () {
    return view('addresses.search-id-edit');
})->middleware('auth');

Route::get('/addresses/search-id-show', function () {
    return view('addresses.search-id-show');
})->middleware('auth');




/*
* CRUD - OCCUPATIONS
*/

Route::get('/occupations/search-id-edit', function () {
    return view('occupations.search-id-edit');
})->middleware('auth');
Route::get('/occupations/search-id-create', function () {
    return view('occupations.search-id-create');
})->middleware('auth');

// Use of Route Group Controller approach
Route::controller( OccupationController::class)->group(function () {
    Route::get('/occupations/create', 'create')->name('occupations.create');
    Route::get('/occupations/createWithinPerson', 'createWithinPerson')->name('occupations.createWithinPerson');
    Route::get('/occupations', 'index')->name('occupations.index');
    Route::get('/occupations', 'show')->name('occupations.show');   
    Route::post('/occupations', 'store')->name('occupations.store');
    Route::get('/occupations/edit/{occupation}/{person}', 'edit')->name('occupations.edit');
    Route::put('/occupations/{occupation}', 'update')->name('occupations.update');
    Route::delete('/occupations/{occupation}', 'destroy')->name('occupations.destroy');    
})->middleware('auth');



/*
* USER DISPLAY
*/

// Show Register/Create Form
Route::get('user/register', [UserController::class, 'create'])->name('register')->middleware('guest');

// Create New User
Route::post('/user', [UserController::class, 'store'])->name('user.store');

// Log User Out
Route::post('/logout', [UserController::class, 'logout'])->middleware('auth');

// Show Login Form
Route::get('user/login', [UserController::class, 'login'])->name('login')->middleware('guest');

// Log In User
Route::post('/user/authenticate', [UserController::class, 'authenticate']);


/*
* ADMIN
*/

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard')->middleware(['auth', 'admin']);  // NB_1 Controller alias; NB_2 multiple middleware in an array
