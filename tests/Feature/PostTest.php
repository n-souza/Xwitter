<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_feed_is_public_and_lists_posts(): void
    {
        $post = Post::factory()->create(['body' => 'Primeiro post do feed']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Primeiro post do feed');

        $this->get(route('posts.show', $post))
            ->assertOk()
            ->assertSee('Primeiro post do feed');
    }

    public function test_feed_comment_count_ignores_removed_comments(): void
    {
        $post = Post::factory()->create();
        Comment::factory()->for($post)->count(2)->create();
        Comment::factory()->for($post)->removed()->create();

        $posts = $this->get(route('home'))->viewData('posts');

        $this->assertSame(2, $posts->firstWhere('id', $post->id)->comments_count);
    }

    public function test_api_returns_post_as_json(): void
    {
        $post = Post::factory()->create(['body' => 'Conteúdo JSON']);

        $this->getJson(route('api.post', $post))
            ->assertOk()
            ->assertJson([
                'id' => $post->id,
                'body' => 'Conteúdo JSON',
            ]);
    }

    public function test_api_returns_404_json_for_missing_post(): void
    {
        $this->getJson('/api/post/999')->assertNotFound();
    }

    public function test_guest_cannot_create_post(): void
    {
        $this->post(route('posts.store'), ['body' => 'Olá'])->assertRedirect(route('login'));

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_authenticated_user_can_create_post(): void
    {
        $user = $this->loginAsUser();

        $this->get(route('posts.create'))->assertOk();

        $this->post(route('posts.store'), ['body' => 'Meu primeiro post'])
            ->assertRedirect(route('home'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('posts', [
            'user_id' => $user->id,
            'body' => 'Meu primeiro post',
            'image_data' => null,
            'image_mime' => null,
        ]);
    }

    public function test_post_image_is_stored_in_database_not_on_disk(): void
    {
        Storage::fake('public');
        $this->loginAsUser();

        $file = UploadedFile::fake()->image('foto.jpg', 600, 400);
        $originalBytes = $file->get();

        $this->post(route('posts.store'), [
            'body' => 'Com imagem',
            'image' => $file,
        ])->assertSessionHasNoErrors();

        $post = Post::firstOrFail();
        $this->assertSame('image/jpeg', $post->image_mime);
        $this->assertSame($originalBytes, base64_decode($post->image_data));
        $this->assertEmpty(Storage::disk('public')->allFiles());

        $this->get(route('posts.show', $post))->assertSee($post->imageUrl(), false);
        $this->get(route('home'))->assertSee($post->imageUrl(), false);
    }

    public function test_image_route_serves_the_stored_image(): void
    {
        $post = Post::factory()->withImage()->create();

        $response = $this->get(route('posts.image', $post));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/png');
        $this->assertSame(base64_decode($post->image_data), $response->getContent());
    }

    public function test_image_route_returns_404_for_post_without_image(): void
    {
        $post = Post::factory()->create();

        $this->assertNull($post->imageUrl());
        $this->get(route('posts.image', $post))->assertNotFound();
    }

    public function test_feed_does_not_load_image_bytes(): void
    {
        Post::factory()->withImage()->create();

        $post = $this->get(route('home'))->viewData('posts')->first();

        $this->assertArrayNotHasKey('image_data', $post->getAttributes());
        $this->assertNotNull($post->imageUrl());
    }

    public function test_post_validation(): void
    {
        Storage::fake('public');
        $this->loginAsUser();

        $this->post(route('posts.store'), ['body' => ''])->assertSessionHasErrors('body');
        $this->post(route('posts.store'), ['body' => str_repeat('a', 281)])->assertSessionHasErrors('body');
        $this->post(route('posts.store'), [
            'body' => 'Arquivo inválido',
            'image' => UploadedFile::fake()->create('documento.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('image');
        $this->post(route('posts.store'), [
            'body' => 'Imagem grande',
            'image' => UploadedFile::fake()->image('grande.jpg')->size(3000),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_author_can_delete_own_post_with_its_image_and_comments(): void
    {
        $user = $this->loginAsUser();

        $post = Post::factory()->for($user)->withImage()->create();
        Comment::factory()->for($post)->create();

        $this->delete(route('posts.destroy', $post))->assertRedirect(route('home'));

        $this->assertModelMissing($post);
        $this->assertDatabaseCount('comments', 0);
        $this->get(route('posts.image', $post->id))->assertNotFound();
    }

    public function test_user_cannot_delete_someone_elses_post(): void
    {
        $post = Post::factory()->create();
        $this->loginAsUser();

        $this->delete(route('posts.destroy', $post))->assertForbidden();

        $this->assertModelExists($post);
    }

    public function test_post_without_author_cannot_be_deleted_by_common_user(): void
    {
        $post = Post::factory()->create(['user_id' => null]);
        $this->loginAsUser();

        $this->delete(route('posts.destroy', $post))->assertForbidden();
    }

    public function test_admin_can_delete_any_post(): void
    {
        $post = Post::factory()->create();
        $this->loginAsAdmin();

        $this->delete(route('posts.destroy', $post))->assertRedirect(route('home'));

        $this->assertModelMissing($post);
    }

    public function test_delete_button_is_hidden_from_guests(): void
    {
        $post = Post::factory()->create();

        $this->get(route('posts.show', $post))->assertDontSee('Apagar post');
    }

    public function test_delete_button_is_hidden_from_other_users(): void
    {
        $post = Post::factory()->create();
        $this->loginAsUser();

        $this->get(route('posts.show', $post))->assertDontSee('Apagar post');
    }

    public function test_delete_button_is_shown_to_author(): void
    {
        $author = User::factory()->create();
        $post = Post::factory()->for($author)->create();
        $this->loginAsUser($author);

        $this->get(route('posts.show', $post))->assertSee('Apagar post');
    }
}
