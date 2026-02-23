<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\UserLoginLogoutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ReferralSeoController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/getusers', [UserController::class, 'index']);

Route::get('/user-login-logout/{id}', [UserLoginLogoutController::class, 'show']);

Route::get('/usermanagement/authenticationhistory', [UserLoginLogoutController::class, 'auth_history']);

Route::get('/usermanagement/authenticationhistory/users', [UserLoginLogoutController::class, 'listOfUsers']);

Route::get('/usermanagement/authenticationhistory/users/user/{id}/activity', [UserLoginLogoutController::class, 'getActivity']);

Route::get('/countries', [CountryController::class, 'index']);

Route::get('/userswithlogins', [UserLoginLogoutController::class, 'getUsersWithLogins']);


//student

//Route::post('/student/new', [StudentController::class, 'storeUser']);

Route::get('/student/agents', [StudentController::class, 'getAgents']);
Route::get('/studentRecord', [StudentController::class, 'studentRecords']);

// SEO routes for social media crawlers (No Lambda required)
// CloudFront routes /seo/* to backend via path-based behavior
// Crawlers get OG meta tags, users are redirected to SPA
Route::prefix('seo')->group(function () {
    Route::get('/referral/school/{schoolId}', [ReferralSeoController::class, 'schoolPage']);
    Route::get('/referral/school/{schoolId}/levels/{levelId}/programs/{programId}', [ReferralSeoController::class, 'programPage']);

    // OG Image endpoint - permanent public URL for social media previews
    Route::get('/og-image/school/{schoolId}', [ReferralSeoController::class, 'schoolImage']);
});
