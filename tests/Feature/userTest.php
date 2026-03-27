<?php

test('example', function () {
    $user = \App\Models\User::create([
        'name' => 'John Doe',
        'email' => 'example@gmail.com',
        'password' => 'password'
    ]);
     dd($user->toJson());
    expect($user->id)->toBeGreaterThan(0);

    $response = $this->get('/');

    $response->assertSuccessful();
});
