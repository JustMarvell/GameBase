<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GameMediaControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_link_media_without_a_storage_path(): void
    {
        $admin = User::factory()->create();
        Role::findOrCreate('admin');
        $admin->assignRole('admin');

        $game = Game::query()->create([
            'title' => 'Test Game',
            'developer' => 'Test Developer',
            'release_year' => 2026,
        ]);

        $media = $game->media()->create([
            'type' => 'video',
            'source' => 'link',
            'link_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'path' => null,
            'position' => 0,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.media.destroy', $media));

        $response
            ->assertRedirect()
            ->assertSessionHas('success', 'Media berhasil dihapus.');

        $this->assertDatabaseMissing('game_media', ['id' => $media->id]);
    }
}
