<?php

use App\Http\Controllers\AdminServicesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApiUserController;
use App\Http\Controllers\FollowUpsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// // });


// Route::POST('/register',[AuthController::class,'register']);

// Route::get('/login',[AuthController::class,'login']);





Route::post('/register', [AuthController::class, 'register']);
Route::post('/forget-password', [AuthController::class, 'forgetpassword']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/update_password', [AuthController::class, 'updatePassword']);

Route::post('/refresh-token', [AuthController::class, 'refresh']);

Route::post('/login', [AuthController::class, 'login'])->withoutMiddleware('auth:api');
Route::middleware('auth:api')->group(function () {

  //   Route::post('/login', [AuthController::class, 'login']);


});



// ['jwt.verify', 'auth']
Route::group(['middleware' => 'jwt.verify'], function ($routes) {
  Route::get('/dashboard', [ApiUserController::class, 'get_my_details']);

  Route::post('/dashboard-Not-lifting', [ApiUserController::class, 'get_my_details_not_lifting']);

  Route::get('/profile', [ApiUserController::class, 'profile']);

  Route::Post('/update_call_status_api', [ApiUserController::class, 'update_call_status_api']);

  Route::get('/get_leader_board', [ApiUserController::class, 'leaderBoard']);

  Route::get('/get_lead_calls', [ApiUserController::class, 'get_lead_calls']);

  // Route::post('/add-follow-ups', [ApiUserController::class, 'add_followup']);need to check if it IS using in app  or not 

  Route::post('/add-lead', [ApiUserController::class, 'add_lead']);

  Route::post('/update-lead', [ApiUserController::class, 'update_lead']);

  Route::post('/set-lead-inactive', [ApiUserController::class, 'inactivate_lead']);

  Route::get('/view-info/{id}', [ApiUserController::class, 'view_info']);

  Route::post('/update-info', [ApiUserController::class, 'update_info']);

  Route::post('/update-profile/{id}', [ApiUserController::class, 'updateUser']);

  Route::get('/follow_up_list', [ApiUserController::class, 'follow_up_list']);

  Route::get('/today-called-history', [ApiUserController::class, 'calledHistory']);

  // written by sai kumar

  Route::get('/get-follow-up-types', [FollowUpsController::class, 'getFollowUpTypes']);
  Route::get('/get-all-follow-ups-for-selected/{id}', [FollowUpsController::class, 'getAllFollowUpsForSelected']);
  Route::get('/getServices', [AdminServicesController::class, 'getServices']);
  Route::get('/getIndustries', [AdminServicesController::class, 'getIndustries']);
  Route::get('/getStages', [AdminServicesController::class, 'getStages']);
  Route::post('/add-phone-number', [AdminServicesController::class, 'add_phone_number']);
  Route::post('/add-follow-ups', [AdminServicesController::class, 'add_followup']);
  Route::put('/edit-follow-ups/{id}', [AdminServicesController::class, 'edit_followup']);
  Route::delete('/delete-follow-ups/{id}', [AdminServicesController::class, 'delete_followup']);
  Route::get('/get-follow-ups', [AdminServicesController::class, 'follow_up_list']);
  Route::get('/get-follow-up-by-id/{id}', [AdminServicesController::class, 'show_follow_up']);

  // Route::post('/refresh',[ApiUserController::class,'refresh']);
  // Route::post('/logout',[ApiUserController::class,'logout']);


});
