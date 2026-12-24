<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

// ---------- Access ----------

test('a guest is redirected to login from the profile page', function () {
    $this->get(route('profile.edit'))->assertRedirect(route('login'));
});

test('a logged-in user can open their profile page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee($user->email);
});

// ---------- Name and email ----------

test('a user can update their name and email', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'New Name',
            'email' => 'new@example.com',
        ])
        ->assertRedirect(route('profile.edit'));

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'New Name',
        'email' => 'new@example.com',
    ]);
});

test('a user can save their profile without changing their email', function () {
    $user = User::factory()->create(['email' => 'me@example.com']);

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Changed Name',
            'email' => 'me@example.com',
        ])
        ->assertSessionHasNoErrors();
});

test('a user cannot take another users email', function () {
    User::factory()->create(['email' => 'taken@example.com']);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Someone',
            'email' => 'taken@example.com',
        ])
        ->assertSessionHasErrors('email');

    $this->assertDatabaseMissing('users', [
        'id' => $user->id,
        'email' => 'taken@example.com',
    ]);
});

// ---------- Profile picture ----------

test('a user can upload a profile picture', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => UploadedFile::fake()->image('me.jpg'),
        ])
        ->assertSessionHasNoErrors();

    $user->refresh();

    $this->assertNotNull($user->avatar);
    Storage::disk('public')->assertExists($user->avatar);
});

test('uploading a new picture deletes the old one', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $oldPath = UploadedFile::fake()->image('old.jpg')->store('avatars', 'public');
    $user->avatar = $oldPath;
    $user->save();

    $this->actingAs($user)->patch(route('profile.update'), [
        'name' => $user->name,
        'email' => $user->email,
        'avatar' => UploadedFile::fake()->image('new.jpg'),
    ]);

    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($user->fresh()->avatar);
});

test('a profile picture must be an image', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
        ])
        ->assertSessionHasErrors('avatar');

    $this->assertNull($user->fresh()->avatar);
});

test('a profile picture cannot be larger than 2MB', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => UploadedFile::fake()->image('big.jpg')->size(3000),
        ])
        ->assertSessionHasErrors('avatar');
});

test('a user can remove their profile picture', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $path = UploadedFile::fake()->image('me.jpg')->store('avatars', 'public');
    $user->avatar = $path;
    $user->save();

    $this->actingAs($user)
        ->delete(route('profile.avatar.destroy'))
        ->assertRedirect(route('profile.edit'));

    Storage::disk('public')->assertMissing($path);
    $this->assertNull($user->fresh()->avatar);
});

// ---------- Password ----------

test('a user can change their password', function () {
    $user = User::factory()->create(); // the factory password is "password"

    $this->actingAs($user)
        ->put(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit'));

    $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
});

test('the current password must be correct to change it', function () {
    $user = User::factory()->create();
    $oldHash = $user->password;

    $this->actingAs($user)
        ->put(route('profile.password.update'), [
            'current_password' => 'wrong-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])
        ->assertSessionHasErrors('current_password');

    $this->assertSame($oldHash, $user->fresh()->password);
});

test('the new password must be confirmed', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => 'new-password-123',
            'password_confirmation' => 'something-else',
        ])
        ->assertSessionHasErrors('password');
});
