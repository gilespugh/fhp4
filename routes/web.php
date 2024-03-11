<?php

use Illuminate\Http\Request;
use Faker\Provider\da_DK\Person;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\SearchidController;
use App\Http\Controllers\SearchIdsController;
use App\Http\Controllers\OccupationController;
use App\Http\Controllers\MarriagePersonController;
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

//PAGE VIEWS
Route::get('/home', function () {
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
Route::get('/form_navigation/select-next-entry/{firstPersonId}/{full_name}', [SelectNextEntryController::class, 'show'])->name('selectNextEntries.show');

// Route::get('/form_navigation/select-spouse-one', function () {
//     return view('form_navigation.select-spouse-one');
// });

// Route::get('/form_navigation/select-child-add-spouse', function () {
//     return view('form_navigation.select-child-add-spouse');
// });

// Form Navigation - Search Single ID Form
Route::get('/form_navigation/search-id', function () {
    return view('form_navigation.search-id');
});

// Form Navigation - Search Two ID Form
Route::get('/form_navigation/search-ids', function () {
    return view('form_navigation.search-ids');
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
* CRUD - PEOPLE
*/

// // Universal resource controller
// Route::resource('/people', PersonController::class);

// Show All People
Route::get('/people/index', [PersonController::class, 'index']);

// Show Create Form
Route::get('/people/create', [PersonController::class, 'create'])->name('people.create');

// Store Person Data
Route::post('/people/store', [PersonController::class, 'store'])->name('people.store');

// Show Edit Form
Route::get('/people/{person}/edit', [PersonController::class, 'edit'])->name('people.edit');

// Update Person
Route::put('/people/{person}', [PersonController::class, 'update'])->name('people.update');

// Destroy a Person Entry
Route::delete('/people/{person}', [PersonController::class, 'destroy'])->name('people.destroy');

// Manage People
Route::get('/people/manage', [PersonController::class, 'manage']);


// Show Single Person
Route::get('/people/{person}', [PersonController::class, 'show'])->name('a_person');

/*
* CRUD - SPOUSES
*/

// Route::name('spouses.create')->get('/spouses/create-spouse/{firstPersonId}/{full_name}', [SpouseController::class, 'create']);

// // Store Spouse Person Data
// Route::post('/people/{firstPersonId}/{full_name}', [PersonController::class, 'store'])->name('spouses.store');


/*
* CRUD - MARRIAGEPEOPLE
*/

Route::resource('marriage_people', MarriagePersonController::class);

// Route::get('/marriage_people/search_id', MarriagePersonController::class, 'search_id')->name('marriage_people.search_id');


/*
* CRUD - ADDRESSES
*/

Route::get('/addresses/create', [AddressController::class, 'create'])->name('addresses.create');

/*
* CRUD - OCCUPATIONS
*/


 Route::get('/occupations/create-occupation', [OccupationController::class, 'create'])->name('occupations.create');


/* 
* ADDITIONAL FORM DISPLAY
*/


// Route::get('/form/standard-searches', function () {
//     return view('form.standard-searches');
// });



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
