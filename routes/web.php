<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\MarriageController;
use App\Http\Controllers\SearchIdsController;
use App\Http\Controllers\OccupationController;
use App\Http\Controllers\MarriagePersonController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\SelectNextEntryController;
use App\Http\Controllers\Admin\PersonAdminController;
use App\Http\Controllers\Admin\ImageAdminListController;
use App\Http\Controllers\Admin\PersonAdminListController;
use App\Http\Controllers\Admin\AddressAdminListController;
use App\Http\Controllers\Admin\DocumentAdminListController;
use App\Http\Controllers\Admin\MarriageAdminListController;
use App\Http\Controllers\Admin\OccupationAdminListController;
use App\Http\Controllers\Admin\MarriagePersonAdminListController;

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
Route::get('/form_navigation/select-next-entry/{person}/{first_name}/{last_name}', [SelectNextEntryController::class, 'show'])->name('selectNextEntries.show')->middleware('auth');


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

/**
 * Update child-parent relationships
 */


Route::get('/people/parent-child', function () {
    return view('people.parent-child');
})->name('people.parent_child')->middleware('auth');

Route::get('/people', [PersonController::class, 'parent_update'])->name('people.parent_update')->middleware('auth');



/*
* CRUD - MARRIAGE SEARCH
*/

// SEARCH FOR TWO PEOPLE TO LINK IN MARRIAGE/PARTNERSHIP
Route::get('/searches/search-twoIds', [SearchIdsController::class, 'show'])->name('searches.twoIds')->middleware('auth');

// Access people in a marriage 
Route::get('/searches/search-marriage-by-ids', [SearchIdsController::class, 'index'])->name('searches.search-marriage-by-ids')->middleware('auth');

// // Identify the marriage id
// Route::get('/searches/edit', [SearchIdsController::class, 'edit'])->name('searches.edit')->middleware('auth');


/*
* CRUD - MARRIAGE
*/

Route::controller(MarriageController::class)->group(function () {

    Route::get('/marriage/create', 'create')->name('marriage.create')->middleware('auth');

    Route::post('/marriage/store', 'store')->name('marriage.store')->middleware('auth');

    // Route::get('/marriage/{marriage}/{person}/{spouse}/edit', 'edit')->name('marriage.edit')->middleware('auth');

    Route::get('/marriage/edit', 'edit')->name('marriage.edit')->middleware('auth');

    Route::put('/marriage/{marriage}', 'update')->name('marriage.update')->middleware('auth');

    Route::get('/marriage/search-ids-with-name', 'show')->name('marriage.show')->middleware('auth');
});



/*
* CRUD - ADDRESSES
*/

// Use of Route Group Controller approach
Route::controller(AddressController::class)->group(function () {
    Route::get('/addresses/create', 'create')->name('addresses.create');
    Route::get('/addresses/createWithinPerson', 'createWithinPerson')->name('addresses.createWithinPerson');
    Route::get('/addresses', 'index')->name('addresses.index');
    Route::get('/addresses', 'show')->name('addresses.show');
    Route::post('/addresses', 'store')->name('addresses.store');
    Route::get('/addresses/edit/{address}/{person_id}', 'edit')->name('addresses.edit');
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
Route::controller(OccupationController::class)->group(function () {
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
* CRUD - DOCUMENTS
*/

Route::get('/documents/search-id-edit', function () {
    return view('documents.search-id-edit');
})->middleware('auth');
Route::get('/documents/search-id-create', function () {
    return view('documents.search-id-create');
})->middleware('auth');

// Use of Route Group Controller approach
Route::controller(DocumentController::class)->group(function () {
    Route::get('/documents/create', 'create')->name('documents.create');
    Route::get('/documents', 'index')->name('documents.index');
    Route::get('/documents', 'show')->name('documents.show');
    Route::post('/documents', 'store')->name('documents.store');
    Route::get('/documents/edit/{document}', 'edit')->name('documents.edit');
    Route::put('/documents/{document}', 'update')->name('documents.update');
    Route::delete('/documents/{document}', 'destroy')->name('documents.destroy');
})->middleware('auth');

Route::get('/documents/createWithinPerson', [DocumentController::class, 'createWithinPerson'])->name('documents.createWithinPerson');


/*
* CRUD - IMAGES
*/

Route::get('/images/search-id-edit', function () {
    return view('images.search-id-edit');
})->middleware('auth');
Route::get('/images/search-id-create', function () {
    return view('images.search-id-create');
})->middleware('auth');

// Use of Route Group Controller approach
Route::controller(ImageController::class)->group(function () {
    Route::get('/images/create', 'create')->name('images.create');
    Route::get('/images', 'index')->name('images.index');
    Route::get('/images', 'show')->name('images.show');
    Route::post('/images', 'store')->name('images.store');
    Route::get('/images/edit/{image}', 'edit')->name('images.edit');
    Route::put('/images/{image}', 'update')->name('images.update');
    Route::delete('/images/{image}', 'destroy')->name('images.destroy');
})->middleware('auth');

Route::get('/images/createWithinPerson', [ImageController::class, 'createWithinPerson'])->name('images.createWithinPerson');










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
* ADMINISTRATION
*/

// Dashboard
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard')->middleware(['auth', 'admin']);

/* 
* ADMIN-Person
*/

// Person Admin Index Page
Route::get('/admin/person-admin/person-admin-list', [PersonAdminListController::class, 'index'])->name('person-admin-list.index')->middleware(['auth', 'admin']);

// Person Admin Create Form
Route::get('/admin/person-admin', [PersonAdminListController::class, 'create'])->name('person-admin.create')->middleware('auth');

// Person Admin Store Data
Route::post('/admin/person-admin', [PersonAdminListController::class, 'store'])->name('person-admin.store')->middleware('auth');

// Person Admin Edit Page
Route::get('/admin/person-admin/edit/{person}', [PersonAdminListController::class, 'edit'])->name('person-admin.edit')->middleware(['auth', 'admin']);

// Person Admin Update Page
Route::put('/admin/person-admin/{person}', [PersonAdminListController::class, 'update'])->name('person-admin.update')->middleware(['auth', 'admin']);

// Person Admin Destroy Page
Route::delete('/admin/person-admin/{person}', [PersonAdminListController::class, 'destroy'])->name('person-admin.destroy')->middleware(['auth', 'admin']);


/* 
* ADMIN-Address
*/

// Address Admin Page
Route::get('/admin/address-admin/address-admin-list', [AddressAdminListController::class, 'index'])->name('address-admin-list.index')->middleware(['auth', 'admin']);

// Show Create Form
Route::get('/admin/address-admin', [AddressAdminListController::class, 'create'])->name('address-admin.create')->middleware('auth');

// Store Address Data
Route::post('/admin/address-admin', [AddressAdminListController::class, 'store'])->name('address-admin.store')->middleware('auth');

// Address Admin Edit Page
Route::get('/admin/address-admin/edit/{address}', [AddressAdminListController::class, 'edit'])->name('address-admin.edit')->middleware(['auth', 'admin']);

// Address Admin Update Page
Route::put('/admin/address-admin/{address}', [AddressAdminListController::class, 'update'])->name('address-admin.update')->middleware(['auth', 'admin']);

// Address Admin Destroy Page
Route::delete('/admin/address-admin/{address}', [AddressAdminListController::class, 'destroy'])->name('address-admin.destroy')->middleware(['auth', 'admin']);

/* 
* ADMIN-Occupation
*/

// Occupation Admin Index Page
Route::get('/admin/occupation-admin/occupation-admin-list', [OccupationAdminListController::class, 'index'])->name('occupation-admin-list.index')->middleware(['auth', 'admin']);

// Show Occupation Admin Create Form
Route::get('/admin/occupation-admin', [OccupationAdminListController::class, 'create'])->name('occupation-admin.create')->middleware('auth');

// Store Occupation Data
Route::post('/admin/occupation-admin', [OccupationAdminListController::class, 'store'])->name('occupation-admin.store')->middleware('auth');

// Occupation Admin Edit Page
Route::get('/admin/occupation-admin/edit/{occupation}', [OccupationAdminListController::class, 'edit'])->name('occupation-admin.edit')->middleware(['auth', 'admin']);
// dd($occupationWithPerson);

// Occupation Admin Update Page
Route::put('/admin/occupation-admin/{occupation}', [OccupationAdminListController::class, 'update'])->name('occupation-admin.update')->middleware(['auth', 'admin']);

// Occupation Admin Destroy Page
Route::delete('/admin/occupation-admin/{occupation}/destroy', [OccupationAdminListController::class, 'destroy'])->name('occupation-admin.destroy')->middleware(['auth', 'admin']);


/* 
* ADMIN-Marriage
*/

// Marriage Admin Page
Route::get('/admin/marriage-admin/marriage-admin-list', [MarriageAdminListController::class, 'index'])->name('marriage-admin-list.index')->middleware(['auth', 'admin']);

// Show Create Form
Route::get('/admin/marriage-admin', [MarriageAdminListController::class, 'create'])->name('marriage-admin.create')->middleware('auth');

// Store Marriage Data
Route::post('/admin/marriage-admin', [MarriageAdminListController::class, 'store'])->name('marriage-admin.store')->middleware('auth');

// Marriage Admin Edit Page
Route::get('/admin/marriage-admin/edit/{marriage}/{spouse_A}/{spouse_B}', [MarriageAdminListController::class, 'edit'])->name('marriage-admin.edit')->middleware(['auth', 'admin']);

// Marriage Admin Update Page
Route::put('/admin/marriage-admin/{marriage}', [MarriageAdminListController::class, 'update'])->name('marriage-admin.update')->middleware(['auth', 'admin']);

// Marriage Admin Destroy Page
Route::delete('/admin/marriage-admin/{marriage}', [MarriageAdminListController::class, 'destroy'])->name('marriage-admin.destroy')->middleware(['auth', 'admin']);

/* 
* ADMIN-Document
*/

// Document Admin Index Page
Route::get('/admin/document-admin/document-admin-list', [DocumentAdminListController::class, 'index'])->name('document-admin.index')->middleware(['auth', 'admin']);

// Document Admin Create Form
Route::get('/admin/document-admin', [DocumentAdminListController::class, 'create'])->name('document-admin.create')->middleware('auth');

// Document Admin Store Data
Route::post('/admin/document-admin', [DocumentAdminListController::class, 'store'])->name('document-admin.store')->middleware('auth');

// Document Admin Edit Page
Route::get('/admin/document-admin/edit/{document}', [DocumentAdminListController::class, 'edit'])->name('document-admin.edit')->middleware(['auth', 'admin']);

// Document Admin Update Page
Route::put('/admin/document-admin/{document}', [DocumentAdminListController::class, 'update'])->name('document-admin.update')->middleware(['auth', 'admin']);

// Document Admin Destroy Page
Route::delete('/admin/document-admin/{document}', [DocumentAdminListController::class, 'destroy'])->name('document-admin.destroy')->middleware(['auth', 'admin']);


/* 
* ADMIN-Image
*/

// Image Admin Index Page
Route::get('/admin/image-admin/image-admin-list', [ImageAdminListController::class, 'index'])->name('image-admin.index')->middleware(['auth', 'admin']);

// Image Admin Create Form
Route::get('/admin/image-admin', [ImageAdminListController::class, 'create'])->name('image-admin.create')->middleware('auth');

// Image Admin Store Data
Route::post('/admin/image-admin', [ImageAdminListController::class, 'store'])->name('image-admin.store')->middleware('auth');

// Image Admin Edit Page
Route::get('/admin/image-admin/edit/{image}', [ImageAdminListController::class, 'edit'])->name('image-admin.edit')->middleware(['auth', 'admin']);

// Image Admin Update Page
Route::put('/admin/image-admin/{image}', [ImageAdminListController::class, 'update'])->name('image-admin.update')->middleware(['auth', 'admin']);

// Image Admin Destroy Page
Route::delete('/admin/image-admin/{image}', [ImageAdminListController::class, 'destroy'])->name('image-admin.destroy')->middleware(['auth', 'admin']);
