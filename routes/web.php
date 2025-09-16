<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('product', ProductController::class);
/***
 *
 *
  GET|HEAD        / ....................................................................
  GET|HEAD        product ...................... product.index › ProductController@index
  POST            product ...................... product.store › ProductController@store
  GET|HEAD        product/create ............. product.create › ProductController@create
  GET|HEAD        product/{product} .............. product.show › ProductController@show
  PUT|PATCH       product/{product} .......... product.update › ProductController@update
  DELETE          product/{product} ........ product.destroy › ProductController@destroy
  GET|HEAD        product/{product}/edit ......... product.edit › ProductController@edit
  GET|HEAD        storage/{path} ......................................... storage.local
  GET|HEAD        up
 */
