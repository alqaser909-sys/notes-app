<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
$users = [
    [
        'id' => 15,
        'name' => 'Ahmad',
        'email' => 'ahmad@example.com',
        'phone_number' => '0991234567'
    ],
    [
        'id' => 52,
        'name' => 'Mohammad',
        'email' => 'mohammad@example.com',
        'phone_number' => '0997654321'
    ],
    [
        'id' => 45,
        'name' => 'Ali',
        'email' => 'ali@example.com',
        'phone_number' => '0981234567'
    ]
];
Route::get('/', function ()  {
    return view('home');
});
Route::get('/about', function () {
    return 'About Me ';
});
Route::get('/contact', function () {
    return 'Contact Page';
});
Route::get('/users', function () use( $users ) {
    return view('users', compact('users') );});
Route::get('/user/{id}', function ($id) use( $users ) {
    $user=null;
    foreach ($users as $item) {
        if ($item['id'] === (int)$id) {
            $user = $item;
            break;}}
            if( $user===null ) {
                abort(404);}
    return view('user', compact('user') );});
    Route::get('/notes', [NoteController::class,'index'] );
    Route::get('/notes/{id}', [NoteController::class,'show'] );