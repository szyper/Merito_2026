<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

//Route::get('merito', function(){
//   return 'Merito';
//});

Route::get('merito/{name?}', function($name = 'Student'){
    return 'Merito '.$name;
});

Route::get('merito/{name}/{year}', function($name, $year){
    return 'Merito '.$name. ' rok: '.$year;
});

Route::get('/student/{id}', function($id){
    return 'Student '.$id;
})->whereNumber('id');

Route::get('/student1/{id}', function($id){
    if (!is_numeric($id)){
        return 'Błąd ID studenta. ID musi być liczbą';
    }
    return 'ID studenta: ' . $id;
});

Route::get('/student2/{id}', function($id){
    if (!ctype_digit($id)){
        return 'Błąd ID studenta. ID musi być liczbą całkowitą';
    }
    return 'ID studenta: ' . $id;
});
