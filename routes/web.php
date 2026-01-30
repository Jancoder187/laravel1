<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TestController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/teachers',[TeacherController::class,'index']);
Route::get('/teachers/create',[TeacherController::class,'create']);
Route::get('/teachers/show/{id}',[TeacherController::class,'show'])->name('teachers.show');

Route::get('/tests/menu', [TestController::class, 'menu'])->name('tests.menu');
Route::get('/tests', [TestController::class, 'index'])->name('tests.index');
Route::get('/tests/show/{id}', [TestController::class, 'show'])->name('tests.show');
Route::get('/tests/create', [TestController::class, 'create'])->name('tests.create');
Route::post('/tests', [TestController::class, 'store'])->name('tests.store');
Route::delete('/tests/{id}', [TestController::class, 'destroy'])->name('tests.destroy');



/*Route::get('/test', function () {
    return view('hallo');
});
Route::post('/submit', function () {
    return 'Das Formular wurde abgeschickt';
})-> name('form.submit');
Route::get('/lehrer3',function() {
    $lehrer = [
        ["name" => "Fallier", "kuerzel" => "FAL" , "id" => "1"],
        ["name" => "Eken", "kuerzel" => "EKE" , "id" => "2"],
        ["name" => "Ahmed", "kuerzel" => "AHM" , "id" => "3"]
    ];
    return view('/lehrer3', ["lehrer" => $lehrer]);
});
Route::post('/lehrershow/{id}', function ($id) {
    return view ('lehrershow', ["id"=> $id]);
})-> name('lehrer.show');
*/

