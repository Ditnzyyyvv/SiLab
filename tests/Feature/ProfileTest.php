<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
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

    public function test_user_can_upload_replace_and_remove_profile_avatar_from_gallery(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        // 1. Unggah foto profil pertama dari galeri
        $photo1 = UploadedFile::fake()->image('wajah1.jpg', 400, 400);
        $this->actingAs($user)->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $photo1,
        ])->assertSessionHasNoErrors()->assertRedirect('/profile');

        $user->refresh();
        $firstPath = $user->avatar;
        $this->assertNotNull($firstPath);
        $this->assertTrue($user->hasLocalAvatar());
        $this->assertStringContainsString('storage/' . $firstPath, $user->avatar_url);
        Storage::disk('public')->assertExists($firstPath);

        // 2. Ganti foto profil baru -> foto lama otomatis terhapus
        $photo2 = UploadedFile::fake()->image('wajah2.png', 400, 400);
        $this->actingAs($user)->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $photo2,
        ])->assertSessionHasNoErrors()->assertRedirect('/profile');

        $user->refresh();
        $secondPath = $user->avatar;
        $this->assertNotEquals($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        // 3. Hapus foto profil
        $this->actingAs($user)->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'hapus_avatar' => 1,
        ])->assertSessionHasNoErrors()->assertRedirect('/profile');

        $user->refresh();
        $this->assertNull($user->avatar);
        $this->assertNull($user->avatar_url);
        Storage::disk('public')->assertMissing($secondPath);
    }

    public function test_profile_avatar_rejects_non_image_files(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $fakePdf = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');
        $response = $this->actingAs($user)->from('/profile')->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $fakePdf,
        ]);

        $response->assertSessionHasErrors('avatar')->assertRedirect('/profile');
        $this->assertNull($user->fresh()->avatar);
    }
}
