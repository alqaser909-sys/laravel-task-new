<?php

use Illuminate\Support\Facades\Route;

$users = [
    [
        'id' => 10,
        'name' => 'Abdullah Saleh',
        'email' => 'abdullah@example.com',
        'phone_number' => '0991111111'
    ],
    [
        'id' => 22,
        'name' => 'Reem Ahmad',
        'email' => 'reem@example.com',
        'phone_number' => '0992222222'
    ],
    [
        'id' => 37,
        'name' => 'Ali Hassan',
        'email' => 'ali@example.com',
        'phone_number' => '0993333333'
    ]
];
Route::get('/', function () use( $users ) {
    return view('home', ['users'=> $users ]);
});

Route::get('/about', function () {
    return 'About Me';
});

Route::get('/contact', function () {
    return 'Contact Page';
});
Route::get('/users', function ()  use ($users) {
    return view('users', ['users' => $users]);
});
// Route::get('/user/{id}', function ($id) {
//  return "User ID : $id";});
Route::get("/user/{id}", function ($id)  use ($users) {
    foreach ($users as $user) {
        if ((string) $user["id"] ===  $id)
            return view('user', ['user' => $user]);
    }
    return
        abort(404);
});
