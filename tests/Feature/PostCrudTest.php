<?php

use App\Models\Post;

// Test: Get all posts (empty list)
it('returns empty list of posts when database is empty', function () {
    $response = $this->getJson('/api/posts');

    $response->assertSuccessful()
        ->assertJson([]);
});

// Test: Create a post
it('can create a new post', function () {
    $response = $this->postJson('/api/posts', [
        'title' => 'My First Post',
        'content' => 'This is my first post content.',
    ]);

    $response->assertStatus(201)
        ->assertJson([
            'title' => 'My First Post',
            'content' => 'This is my first post content.',
        ]);

    $this->assertDatabaseHas('posts', [
        'title' => 'My First Post',
        'content' => 'This is my first post content.',
    ]);
});

// Test: Get all posts (with data)
it('returns all posts from database', function () {
    Post::create([
        'title' => 'Post 1',
        'content' => 'Content 1',
    ]);

    Post::create([
        'title' => 'Post 2',
        'content' => 'Content 2',
    ]);

    $response = $this->getJson('/api/posts');

    $response->assertSuccessful()
        ->assertJsonCount(2)
        ->assertJsonFragment(['title' => 'Post 1'])
        ->assertJsonFragment(['title' => 'Post 2']);
});

// Test: Get a specific post
it('can retrieve a specific post by id', function () {
    $post = Post::create([
        'title' => 'Test Post',
        'content' => 'Test Content',
    ]);

    $response = $this->getJson("/api/posts/{$post->id}");

    $response->assertSuccessful()
        ->assertJson([
            'id' => $post->id,
            'title' => 'Test Post',
            'content' => 'Test Content',
        ]);
});

// Test: Update a post
it('can update a post', function () {
    $post = Post::create([
        'title' => 'Original Title',
        'content' => 'Original Content',
    ]);

    $response = $this->putJson("/api/posts/{$post->id}", [
        'title' => 'Updated Title',
        'content' => 'Updated Content',
    ]);

    $response->assertSuccessful()
        ->assertJson([
            'title' => 'Updated Title',
            'content' => 'Updated Content',
        ]);

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'title' => 'Updated Title',
        'content' => 'Updated Content',
    ]);
});

// Test: Delete a post
it('can delete a post', function () {
    $post = Post::create([
        'title' => 'Post to Delete',
        'content' => 'Delete me',
    ]);

    $response = $this->deleteJson("/api/posts/{$post->id}");

    $response->assertSuccessful()
        ->assertJson(['message' => 'Post deleted successfully']);

    $this->assertDatabaseMissing('posts', [
        'id' => $post->id,
    ]);
});

// Test: Validation errors
it('validates required fields when creating a post', function () {
    $response = $this->postJson('/api/posts', [
        'title' => '',
        'content' => '',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['title', 'content']);
});

// Test: Not found error
it('returns 404 when post does not exist', function () {
    $response = $this->getJson('/api/posts/999');

    $response->assertNotFound()
        ->assertJson(['message' => 'Post not found']);
});
