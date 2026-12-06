<?php

namespace Tests\Feature;

use App\Models\GalleryPhoto;
use App\Models\MenuItem;
use App\Models\User;
use Database\Seeders\KafeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_only_active_gallery_photos_and_uses_authentic_cafe_assets(): void
    {
        config(['kafe.owner_password' => 'local-test-owner-password']);
        $this->seed(KafeSeeder::class);

        $hiddenPhoto = GalleryPhoto::create([
            'title' => 'Hidden Backroom Test',
            'category' => 'Interior',
            'caption' => 'Should not show publicly',
            'alt_text' => 'Hidden photo alt text',
            'image_path' => 'images/gallery/the-kafe-bar-counter-seating.jpg',
            'width' => 960,
            'height' => 1280,
            'sort_order' => 99,
            'is_active' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('The Kafé Storefront at Night');
        $response->assertSee('Brewing Joy · Neon Branding Wall');
        $response->assertSee('the-kafe-storefront-night.webp');
        $response->assertSee('the-kafe-storefront-night.avif');
        $response->assertDontSee($hiddenPhoto->title);
        $response->assertDontSee('images.unsplash.com');
    }

    public function test_steamed_momo_preserves_menu_details_and_uses_original_momo_photo(): void
    {
        config(['kafe.owner_password' => 'local-test-owner-password']);
        $this->seed(KafeSeeder::class);

        $steamedMomo = MenuItem::query()->where('name', 'Steamed Momo')->firstOrFail();

        $this->assertSame('Momos', $steamedMomo->category->name);
        $this->assertSame('veg', $steamedMomo->food_type);
        $this->assertSame('79.00', (string) $steamedMomo->price);
        $this->assertSame('menu/the-kafe-steamed-momos.jpg', $steamedMomo->image_path);
        $this->assertSame(
            md5_file(public_path('images/cafe-momo.jpeg')),
            md5((string) Storage::disk('public')->get('menu/the-kafe-steamed-momos.jpg'))
        );

        $orderPage = $this->get(route('order.index'));
        $orderPage->assertOk();
        $orderPage->assertSee('Steamed Momo');
        $orderPage->assertSee('the-kafe-steamed-momos.jpg');
    }

    public function test_only_owner_and_manager_can_access_admin_gallery(): void
    {
        $cashier = User::factory()->create(['is_admin' => true, 'admin_role' => 'cashier']);
        $manager = User::factory()->create(['is_admin' => true, 'admin_role' => 'manager']);

        $this->get(route('admin.gallery.index'))->assertRedirect(route('login'));
        $this->actingAs($cashier)->get(route('admin.gallery.index'))->assertForbidden();
        $this->actingAs($manager)->get(route('admin.gallery.index'))->assertOk();
    }

    public function test_owner_can_upload_edit_reorder_toggle_and_delete_gallery_photographs(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);

        $firstUpload = UploadedFile::fake()->image('cafe-evening.jpg', 800, 600);
        $secondUpload = UploadedFile::fake()->image('cafe-window.jpg', 900, 600);

        $this->actingAs($owner)
            ->post(route('admin.gallery.store'), [
                'title' => 'Evening Fairy Lights',
                'category' => 'Ambience',
                'caption' => 'Warm string lights glowing outside.',
                'alt_text' => 'Warm string lights outside The Kafé entrance',
                'sort_order' => 1,
                'is_active' => '1',
                'image' => $firstUpload,
            ])
            ->assertRedirect();

        $this->actingAs($owner)
            ->post(route('admin.gallery.store'), [
                'title' => 'Window Table Corner',
                'category' => 'Seating',
                'caption' => 'Cosy wooden table beside window.',
                'alt_text' => 'Window table corner with pink roses',
                'sort_order' => 2,
                'is_active' => '1',
                'image' => $secondUpload,
            ])
            ->assertRedirect();

        $first = GalleryPhoto::query()->where('title', 'Evening Fairy Lights')->firstOrFail();
        $second = GalleryPhoto::query()->where('title', 'Window Table Corner')->firstOrFail();

        Storage::disk('public')->assertExists($first->image_path);
        $this->assertSame(800, $first->width);
        $this->assertSame(600, $first->height);

        $this->actingAs($owner)
            ->patch(route('admin.gallery.toggle', $first))
            ->assertRedirect();
        $this->assertFalse($first->fresh()->is_active);

        $this->actingAs($owner)
            ->patch(route('admin.gallery.reorder'), [
                'gallery_photo_id' => $second->id,
                'direction' => 'up',
            ])
            ->assertRedirect();
        $this->assertSame(1, $second->fresh()->sort_order);
        $this->assertSame(2, $first->fresh()->sort_order);

        $replacementUpload = UploadedFile::fake()->image('updated-window.jpg', 760, 520);
        $oldSecondPath = $second->image_path;

        $this->actingAs($owner)
            ->put(route('admin.gallery.update', $second), [
                'title' => 'Window Table Refreshed',
                'category' => 'Decor',
                'caption' => 'Updated caption.',
                'alt_text' => 'Updated alt text for window seating',
                'sort_order' => 1,
                'is_active' => '1',
                'image' => $replacementUpload,
            ])
            ->assertRedirect();

        $second->refresh();
        $this->assertSame('Window Table Refreshed', $second->title);
        $this->assertNotSame($oldSecondPath, $second->image_path);
        Storage::disk('public')->assertMissing($oldSecondPath);
        Storage::disk('public')->assertExists($second->image_path);

        $deletedPath = $second->image_path;
        $this->actingAs($owner)
            ->delete(route('admin.gallery.destroy', $second))
            ->assertRedirect();

        $this->assertDatabaseMissing('gallery_photos', ['id' => $second->id]);
        Storage::disk('public')->assertMissing($deletedPath);
    }

    public function test_gallery_validation_rejects_invalid_category_and_non_image_upload(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);

        $badFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $this->actingAs($owner)
            ->from(route('admin.gallery.index'))
            ->post(route('admin.gallery.store'), [
                'title' => 'Bad Upload',
                'category' => 'NotACategory',
                'alt_text' => 'Some alt',
                'image' => $badFile,
            ])
            ->assertSessionHasErrors(['category', 'image']);
    }
}
