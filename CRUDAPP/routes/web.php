<?php

use App\Models\Studentcrud;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CrudController;
use App\Http\Controllers\createcontroller;

Route::get('/', function () {
    $studentcruds=[];
    if(auth()->check()){
        $studentcruds=auth()->user()->coolstudscrud()->latest()->get();
    }
    return view('home',['studentcruds'=>$studentcruds]);
});

Route::post('/register',[CrudController::class,'register']); 
Route::post('/logout',[CrudController::class,'logout']);
Route::post('/login',[CrudController::class,'login']);

//Routeforcrud

Route::post('/create-student',[createcontroller::class,'createstudent']);
Route::get('/update-student/{studentcrud}',[createcontroller::class,'showupdatestudent']);
Route::put('/update-student/{studentcrud}',[createcontroller::class,'actuallyupdatestudent']);
Route::delete('/delete-student/{studentcrud}',[createcontroller::class,'deletedataofstudent']);