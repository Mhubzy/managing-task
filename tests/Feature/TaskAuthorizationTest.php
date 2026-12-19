<?php

use App\Models\User;

test('Guests are redirected to login', function () {
    $this->get('/tasks')->assertRedirect('/login');
});

test('A guest visiting the home page is sent to the register page', function () {
    $this->get('/')->assertRedirect('/register');
});

test('A logged-in user visiting the home page ends up on the task list', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->followingRedirects()
        ->get('/')
        ->assertOk()
        ->assertViewIs('tasks.index');

});

test('The owner can view their own task.', function () {
    $owner = User::factory()->create();
    $task = $owner->tasks()->create(['title' => 'Private task']);

    $this->actingAs($owner)
        ->get(route('tasks.show', $task))
        ->assertOk();
});

test('A user cannot view another users task', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $task = $owner->tasks()->create(['title' => 'Private task']);

    $this->actingAs($intruder)
        ->get(route('tasks.show', $task))
        ->assertForbidden();
});

test("Creating a task saves the user's id", function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('tasks.store'), ['title' => 'New Task'])
        ->assertRedirect(route('tasks.index'));

    $this->assertDatabaseHas('tasks', ['title' => 'New Task', 'user_id' => $user->id]);
});

test('A user cannot update another users task', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $task = $owner->tasks()->create(['title' => 'Original']);

    $this->actingAs($intruder)
        ->put(route('tasks.update', $task), ['title' => 'Hacked'])
        ->assertForbidden();

    $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Original']);
});

test('Each user sees only their own task', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $owner->tasks()->create(['title' => 'Owner task']);
    $other->tasks()->create(['title' => 'Other task']);

    $this->actingAs($owner)
        ->get(route('tasks.index'))
        ->assertSee('Owner task')
        ->assertDontSee('Other task');
});

test('A user cannot delete another users task', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $task = $owner->tasks()->create(['title' => 'Original']);

    $this->actingAs($intruder)
        ->delete(route('tasks.destroy', $task))
        ->assertForbidden();

    $this->assertDatabaseHas('tasks', ['id' => $task->id]);
});

test('A user cannot change status of another users task', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $task = $owner->tasks()->create(['title' => 'Original', 'status' => 'pending']);

    $this->actingAs($intruder)
        ->patch(route('tasks.updateStatus', $task))
        ->assertForbidden();

    $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Original', 'status' => 'pending']);
});

