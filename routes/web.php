<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
    use App\Models\Job; 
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

  Route::get('/home', function () {
    $jobs = Job::all();
    dd($jobs);
   // return view('home');
});
    Route::get('/about', function() {
    return view('about');
    });
    Route::get('/jobs',function()  {
        return view('jobs', ['jobs' => job::all()
         ]);
    });
    Route::get('/hello', function() {
    return view('hello', [ 
        'greeting' => 'you',
        'name' => 'rihan bhuyan'
    ]);
   });
        Route::get('/jobs/{id}', function($id) {
                $job = job::find($id);
                return view('job',['job'=>$job]);
        });

