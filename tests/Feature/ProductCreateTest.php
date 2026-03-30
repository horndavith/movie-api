<?php

function createProductEndpoint(): string
{
    return '/api/movie-ticket/v1/create/products';
}

it('can create a new product', function () {
    $payload = [
        'name' => 'Laptop Stand',
        'price' => 49,
        'description' => 'Aluminum stand for desk setup.',
    ];

    $response = $this->postJson(createProductEndpoint(), $payload);

    $response->assertCreated()
        ->assertJsonFragment($payload);
    $this->assertDatabaseHas('products', $payload); // checks DB really saved that row.
});

it('validates required fields when creating a product', function () {
    $response = $this->postJson(createProductEndpoint(), [
        'name' => '',
        'price' => null,
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'price']);
});

it('validates product name must be unique when creating a product', function () {
    $payload = [
        'name' => 'Laptop Stand',
        'price' => 49,
        'description' => 'First product.',
    ];

    $this->postJson(createProductEndpoint(), $payload)->assertCreated();

    $response = $this->postJson(createProductEndpoint(), [
        'name' => 'Laptop Stand',
        'price' => 99,
        'description' => 'Duplicate name.',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['name']);
});
