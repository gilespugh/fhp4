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
Route::get('/form_navigation/select-next-entry/{first_name}/{last_name}', [SelectNextEntryController::class, 'show'])->name('selectNextEntries.show');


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
Route::get('/people/show', [PersonController::class, 'show'])->name('people.show');

// Search Single ID - Form
Route::get('/people/search-id', function () {
    return view('people.search-id');
});



/*
* CRUD - MARRIAGE_PEOPLE
*/

Route::get('/marriage_people/search-ids-edit', function () {
    return view('marriage_people.search-ids-edit');
});

// Search for Two ID - Form
// Route::get('/marriage_people/search-ids', function () {
//     return view('marriage_people.search-ids');
// });

// Route::get('/marriage_people/search-ids-with-name', [MarriagePersonController::class, 'show'])->name('marriage_people.show');

// Route::get('/marriage_people/create', [MarriagePersonController::class, 'create'])->name('marriage_people.create');

// Route::post('/marriage_people/store', [MarriagePersonController::class, 'store'])->name('marriage_people.store');

// Route::get('/marriage_people/edit', [MarriagePersonController::class, 'edit'])->name('marriage_people.edit');

// Route::put('/marriage_people/{marriage_people}', [MarriagePersonController::class, 'update'])->name('marriage_people.update');

// // Show Edit Form
// Route::get('/people/{person}/edit', [PersonController::class, 'edit'])->name('people.edit');

// // Update Person
// Route::put('/people/{person}', [PersonController::class, 'update'])->name('people.update');

Route::controller( MarriagePersonController::class)->group(function () {
    Route::get('/marriage_people/search-ids-with-name', 'show')->name('marriage_people.show');

    Route::get('/marriage_people/create', 'create')->name('marriage_people.create');
    
    Route::post('/marriage_people/store', 'store')->name('marriage_people.store');
    
    Route::get('/marriage_people/edit', 'edit')->name('marriage_people.edit');
    
    Route::put('/marriage_people/{marriage_people}', 'update')->name('marriage_people.update');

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
});

Route::get('/addresses/search-id-create', function () {
    return view('addresses.search-id-create');
});

Route::get('/addresses/search-id-edit', function () {
    return view('addresses.search-id-edit');
});

Route::get('/addresses/search-id-show', function () {
    return view('addresses.search-id-show');
});




/*
* CRUD - OCCUPATIONS
*/

Route::get('/occupations/search-id-edit', function () {
    return view('occupations.search-id-edit');
});
Route::get('/occupations/search-id-create', function () {
    return view('occupations.search-id-create');
});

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
});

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
