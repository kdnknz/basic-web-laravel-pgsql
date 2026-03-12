<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['namespace' => 'App\Http\Controllers'], function () {
    Route::get('/', 'HomeController@index')->name('home.index');

    Route::group(['middleware' => ['guest']], function () {
        Route::get(
            '/register',
            'RegisterController@show'
        )->name('register.show');
        Route::post('/register', 'RegisterController@register')->name('register.perform');

        Route::get('/login', 'LoginController@show')->name('login');
        Route::post('/login', 'LoginController@login')->name('login.perform');
    });

    Route::group(['middleware' => ['auth', 'permission']], function () {

        Route::get('/logout', 'LogoutController@perform')->name('logout.perform');

        Route::group(['prefix' => 'users', 'middleware' => ['auth']], function () {
            Route::get('/', 'UsersController@index')->name('users.index');
            Route::get('/create', 'UsersController@create')->name('users.create');
            Route::post('/{prm_id}/{prm_type?}/create', 'UsersController@store')->name('users.store');
            // Route::post('/{prm_id}/{prm_type}/create', 'UsersController@store')->name('users.store');
            Route::get('/{user}/show', 'UsersController@show')->name('users.show');
            Route::get('/{user}/edit', 'UsersController@edit')->name('users.edit');
            Route::get('/{user}/edit-my-account', 'UsersController@editMyAccount')->name('users.edit-my-account');
            Route::get('/{user}/change-password', 'UsersController@changePassword')->name('users.change-password');
            Route::get('/{user}/reset-password', 'UsersController@resetPassword')->name('users.reset-password');
            Route::delete('/{user}/delete', 'UsersController@destroy')->name('users.destroy');
        });

        Route::resource('roles', RolesController::class);
        Route::resource('permissions', PermissionsController::class);

        Route::group(['prefix' => 'clients', 'middleware' => ['auth']], function () {
            Route::get('/', 'ClientsController@index')->name('clients.index');
            Route::get('/create', 'ClientsController@create')->name('clients.create');
            Route::post('/{prm_id}/create', 'ClientsController@store')->name('clients.store');
            Route::get('/{client}/show', 'ClientsController@show')->name('clients.show');
            Route::get('/{client}/edit', 'ClientsController@edit')->name('clients.edit');
            Route::delete('/{client}/delete', 'ClientsController@destroy')->name('clients.destroy');
        }); 

        Route::group(['prefix' => 'parameter_globals', 'middleware' => ['auth']], function () {
            Route::get('/', 'ParameterGlobalsController@index')->name('parameter_globals.index');
            Route::get('/{parameterGlobal}/edit', 'ParameterGlobalsController@edit')->name('parameter_globals.edit');
            Route::post('/{prm_id}/edit', 'ParameterGlobalsController@store')->name('parameter_globals.store');
        });
  
        Route::group(['prefix' => 'reports', 'middleware' => ['auth']], function () {
            //saat print pakenya post, karena kalo pake query url takut kena batasan(seperti kasus di reposrt dinopts)  
            Route::match(['get', 'post'], '/balance_histories', 'ReportsController@balance_histories')->name('reports.balance_histories');
        });
    });

    //function yg tidak perlu permission
    Route::get('/get-ca/{id}', 'AjaxController@getCA')->name('ajax.get-ca');

    //untuk select client
    Route::post('/change-client', function (Illuminate\Http\Request $request) {
        $clientId = $request->client_id;

        if (!$clientId) {
            session()->forget('client_selected');
            return response()->json(['status' => 'success', 'message' => 'Client session cleared']);
        }

        session(['client_selected' => $clientId]);
        return response()->json(['status' => 'success', 'message' => 'Client changed']);
    })->name('change.client');

    Route::fallback(function () {
        return redirect()->to('login');
    });
});
