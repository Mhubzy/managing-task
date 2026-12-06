<?php

use App\Models\User;

test('guests are redirected to login', function () {
    $this->get('/tasks')->assertRedirect('/login');
});

test('a user cannot view another users task', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $task = $owner->tasks()->create(['title' => 'Private task']);

    $this->actingAs($intruder)
        ->get(route('tasks.show', $task))
        ->assertForbidden();
});

test('a user cannot update another users task', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $task = $owner->tasks()->create(['title' => 'Original']);

    $this->actingAs($intruder)
        ->put(route('tasks.update', $task), ['title' => 'Hacked'])
        ->assertForbidden();

    $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Original']);
});
