<?php

// Import the Route facade for defining application routes
use Illuminate\Support\Facades\Route;
// Import the UserController class to use its methods in routes
use App\Http\Controllers\UserController;

// Root route: Handles requests to '/' and returns the welcome view
Route::get('/', function () {
    return view('welcome');
});

// Home route: Handles requests to '/home' and returns the home view
// Alternative: Route::view('/home', 'home'); - Shorter syntax for view-only routes
Route::get('/home', function () {
    return view('home');
});

// Static route: Handles requests to '/user' and calls the home () method in UserController
// Returns the home view
Route::get('user', [UserController::class, 'home']);

// Static route: Handles requests to '/about' and calls the about() method in UserController
// Returns a static text string
Route::get('about', [UserController::class, 'about']);

// Dynamic route: Handles requests to '/user/{name}' where {name} is a parameter
// Example URLs: /user/john, /user/jane, /user/bob
// Calls the getUser() method in UserController and passes the {name} parameter value
Route::get('user/{name}', [UserController::class, 'getUser']);


Route::get('admin', [UserController::class, 'getAdmin']);

//Shorter syntax for view-only routes
Route::view('/aboutpage', 'about');

Route::get('/userhome', [UserController::class, 'userHome']);
Route::get('/userabout', [UserController::class, 'userAbout']);

Route::view('userform','userForm');

Route::post('adduser', [UserController::class, 'addUser']);