<?php

use App\Http\Controllers\homeControler;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $data=['1','2','3'];
    return view('index',['anyName'=>$data]);
        // return view('index', compact( 'data'));


});

// Route::get('/home',[homeControler::class,'helo']);

// Route::get('/printName/{name?}',[homeControler::class,'pritname'])->name('printmyname');

// ROUTE GROUB

Route::controller(homeControler::class)->name('test.')->group(function (){

Route::get('/home','helo');

Route::get('/printName/{name?}','pritname')->name('printmyname');
// الجروب في حالة مشتركين في نفس الكونترولار
});

// Route::resource('cruds',UserController::class);
