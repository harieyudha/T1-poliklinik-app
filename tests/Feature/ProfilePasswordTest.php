<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilePasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_roles_can_access_profile_and_change_their_password(): void
    {
        foreach (['admin', 'dokter', 'pasien'] as $index => $role) {
            $user = User::create([
                'nama' => ucfirst($role),
                'email' => "{$role}@example.test",
                'password' => 'password-lama',
                'role' => $role,
            ]);

            $this->actingAs($user)
                ->get(route('profile.edit'))
                ->assertOk()
                ->assertSee('Ganti Password')
                ->assertSee(route("{$role}.dashboard"))
                ->assertSee(ucfirst($role))
                ->assertSee(route('profile.edit'), false)
                ->assertSee(route('logout'), false);

            $this->put(route('profile.password.update'), [
                'current_password' => 'password-lama',
                'password' => "PasswordBaru{$index}!",
                'password_confirmation' => "PasswordBaru{$index}!",
            ])->assertRedirect(route('profile.edit'));

            $this->assertTrue(Hash::check("PasswordBaru{$index}!", $user->fresh()->password));
            $this->assertEquals('Password berhasil diganti.', session('success'));
            $this->get(route('profile.edit'))
                ->assertSee('alert alert-success', false)
                ->assertSee('Password berhasil diganti.');
        }
    }

    public function test_password_is_not_changed_when_current_password_is_incorrect(): void
    {
        $user = User::create([
            'nama' => 'Pasien',
            'email' => 'pasien@example.test',
            'password' => 'password-lama',
            'role' => 'pasien',
        ]);

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.password.update'), [
                'current_password' => 'password-salah',
                'password' => 'PasswordBaru!',
                'password_confirmation' => 'PasswordBaru!',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password-lama', $user->fresh()->password));

        $this->get(route('profile.edit'))
            ->assertSee('Password lama tidak sesuai.')
            ->assertSee('input-error')
            ->assertSee('text-error text-sm mt-1 block', false);
    }

    public function test_confirmation_error_is_attached_to_the_confirmation_field(): void
    {
        $user = User::create([
            'nama' => 'Pasien',
            'email' => 'pasien@example.test',
            'password' => 'password-lama',
            'role' => 'pasien',
        ]);

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.password.update'), [
                'current_password' => 'password-lama',
                'password' => 'PasswordBaru!',
                'password_confirmation' => 'TidakSama!',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors([
                'password' => 'Konfirmasi password tidak cocok.',
            ]);

        $this->assertTrue(Hash::check('password-lama', $user->fresh()->password));

        $this->get(route('profile.edit'))
            ->assertSeeInOrder([
                'name="password_confirmation"',
                'input-error',
                'Konfirmasi password tidak cocok.',
            ]);
    }

    public function test_new_password_minimum_error_appears_below_the_new_password_field(): void
    {
        $user = User::create([
            'nama' => 'Pasien',
            'email' => 'pasien@example.test',
            'password' => 'password-lama',
            'role' => 'pasien',
        ]);

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.password.update'), [
                'current_password' => 'password-lama',
                'password' => 'short',
                'password_confirmation' => 'short',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors([
                'password' => 'Password baru minimal 8 karakter.',
            ]);

        $this->get(route('profile.edit'))
            ->assertSeeInOrder([
                'name="password"',
                'input-error',
                'Password baru minimal 8 karakter.',
            ]);
    }
}
