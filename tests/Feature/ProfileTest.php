<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response
            ->assertOk()
            ->assertSee('name="whatsapp_number"', false)
            ->assertSee('placeholder="628xxxxxxxxxx"', false)
            ->assertSee('Pengaturan Profil')
            ->assertSee('Informasi Akun')
            ->assertSee('Keamanan')
            ->assertSee('Hapus Akun');
    }

    public function test_ai_whatsapp_page_shows_unlinked_status_and_save_form(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('upcoming.whatsapp'));

        $response
            ->assertOk()
            ->assertSee('Aktif · Versi 2.0')
            ->assertSee('Belum terhubung')
            ->assertSee('Simpan Nomor WhatsApp')
            ->assertSee('+62 895-2725-0532')
            ->assertSee('Chat Dompi di WhatsApp')
            ->assertSee('https://wa.me/6289527250532', false)
            ->assertSee('action="'.route('profile.whatsapp.update').'"', false)
            ->assertDontSee('disabled');
    }

    public function test_whatsapp_number_can_be_saved_from_ai_whatsapp_page(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch(route('profile.whatsapp.update'), [
                'whatsapp_number' => '081234567890',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('upcoming.whatsapp'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'whatsapp_number' => '6281234567890',
        ]);
    }

    public function test_whatsapp_number_cannot_be_linked_to_another_user(): void
    {
        User::factory()->create([
            'whatsapp_number' => '6281234567890',
        ]);
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from(route('upcoming.whatsapp'))
            ->patch(route('profile.whatsapp.update'), [
                'whatsapp_number' => '081234567890',
            ]);

        $response->assertSessionHasErrors('whatsapp_number');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'whatsapp_number' => null,
        ]);
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'whatsapp_number' => '081234567890',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertSame('6281234567890', $user->whatsapp_number);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
