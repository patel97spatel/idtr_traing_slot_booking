<?php

use App\Http\Controllers\Login\LoginController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Master\MasterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;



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

// Route for mom 
Route::post('login', [ApiController::class, 'login']);

// composer show tymon/jwt-auth

Route::group(['middleware' => 'auth:api'], function () {

    //Route::post('changePassword', [UserController::class, 'changePasswordPost']);

});

// Route::group(['middleware' => ['checkAuth']], function () {
//     /*-------------login page-------------*/
//     Route::post('login', [LoginController::class, 'postLogin']);
//     /*---------forgot password---------------*/
//     Route::any('forgotPassword', [LoginController::class, 'postForgot']);
//     Route::post('resetPassword', [LoginController::class, 'postForgotPassword']);
//      /*---------profile---------------*/
//      Route::post('changePassword', [UserController::class, 'changePasswordPost']);   
     
// });

// Route::any('resendOTP', [LoginController::class, "requestOtp"]);
// Route::post('verifyOTP', [LoginController::class, "verifyOtp"]);
// Route::get('getProfileDetails', [UserController::class, 'getProfileDetails']);

/*----------------Fetch All master-------------*/
// Route::any('getParentChild', [MasterController::class, 'getParentChild']);
// Route::any('getVehicleChamber/{vehicleNumber}', [MasterController::class, 'getVehicleChamber']);
// Route::get('getMaterialDesc/{material_code}', [MasterController::class, 'getMaterialDesc']);
// Route::any('getAllEmployee', [MasterController::class, 'getAllEmployee'])->name('getAllEmployee');
// Route::get('getLineItem/{po_code}', [MasterController::class, 'getLineItem']);
// Route::get('getLineItemFromMigo/{material_code}', [MasterController::class, 'getLineItemFromMigo']);
    
// Route::any('syncPlantMaster', [MasterController::class, 'syncPlantMaster'])->name('plantmaster.sync');
// Route::any('syncEmployeeMaster', [MasterController::class, 'syncEmployeeMaster'])->name('employeemaster.sync');
// Route::get('masterDropdown', [MasterController::class, 'masterDropdown']);

/*---------------------User Controller---------------------------*/
// Route::get('getUserStatus', [UserController::class, 'getUserStatus']);
/*-------------fetch STO Process-------------*/
// Route::post('getSingleStoProcess', [UserController::class, 'getSingleStoProcess']);
// Route::post('getSingleStoProcessTwo', [UserController::class, 'getSingleStoProcessTwo']);
// Route::post('getSingleStoProcessThree', [UserController::class, 'getSingleStoProcessThree']);
// Route::post('getSingleStoProcessFour', [UserController::class, 'getSingleStoProcessFour']);

/*-------------fetch batches-------------*/
// Route::any('getBatchListFromMaterial', [UserController::class, 'getBatchListFromMaterial']);
// Route::any('getBatchListFromMaterialStorage', [UserController::class, 'getBatchListFromMaterialStorage']);
// Route::any('getFatSnfFromBatch', [UserController::class, 'getFatSnfFromBatch']);

/*-------------get po line item -------------*/
// Route::get('getStoItems/{po_number}', [UserController::class, 'getStoItems']);
/*-------------get receive batch list -------------*/
// Route::get('getReceiveBatches', [UserController::class, 'getReceiveBatches']);
/*-------------get inspection list -------------*/
// Route::get('getInspectionList', [UserController::class, 'getInspectionList']);

