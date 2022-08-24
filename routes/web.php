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

Route::get('/', 'App\Http\Controllers\Home\HomeController@index')->middleware('Language')->name('home');
Route::get('/change-language/{lang}','App\Http\Controllers\Home\HomeController@changeLang')->middleware('Language')->name('changeLang');
Route::get('/Portafolio', 'App\Http\Controllers\Home\HomeController@indexPortfolio');
Route::get('/Portafolio/Caso', 'App\Http\Controllers\Home\HomeController@portfoliosCase');

Route::post('/sendContactForm','App\Http\Controllers\Home\HomeController@send_contact_form')->name('home.contactFrom');
