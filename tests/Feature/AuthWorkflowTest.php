<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

test('guests can register and sign in as a student', function () {
    $email = 'student@example.test';
    $password = 'CampusBite!123';

    $this->get(route('register'))->assertOk()->assertSee('Student Registration');
    $this->post(route('register.store'), [
        'name' => 'New Student',
        'email' => $email,
        'password' => $password,
        'password_confirmation' => $password,
    ])->assertRedirect(route('home'));

    $student = User::where('email', $email)->firstOrFail();
    expect($student->role)->toBe('student');
    $this->assertAuthenticatedAs($student);
    $this->post(route('logout'))->assertRedirect('/');
    $this->assertGuest();

    $this->get(route('login'))->assertOk()->assertSee('Sign In to CampusBite');
    $this->post(route('login.store'), [
        'email' => $email,
        'password' => $password,
    ])->assertRedirect(route('home'));
    $this->assertAuthenticatedAs($student);
});

test('guests can request and complete a password reset', function () {
    Notification::fake();
    $user = User::factory()->create();
    $password = 'NewCampusBite!123';

    $this->get(route('password.request'))->assertOk()->assertSee('Send Reset Link');
    $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => $user->email])
        ->assertRedirect(route('password.request'))
        ->assertSessionHas('status');

    $reset = Notification::sent($user, ResetPassword::class)->sole();
    $this->get(route('password.reset', ['token' => $reset->token, 'email' => $user->email]))
        ->assertOk()
        ->assertSee($reset->token)
        ->assertSee($user->email);

    $this->post(route('password.update'), [
        'token' => $reset->token,
        'email' => $user->email,
        'password' => $password,
        'password_confirmation' => $password,
    ])->assertRedirect(route('login'));

    expect(Hash::check($password, $user->fresh()->password))->toBeTrue();
});
