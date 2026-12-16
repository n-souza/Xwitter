<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_guest_cannot_comment(): void
    {
        $post = Post::factory()->create();

        $this->post(route('comments.store', $post), ['body' => 'Oi'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_user_can_comment_on_post(): void
    {
        $user = $this->loginAsUser();
        $post = Post::factory()->create();

        $this->post(route('comments.store', $post), ['body' => 'Ótimo post!'])
            ->assertRedirect(route('posts.show', $post))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'user_id' => $user->id,
            'parent_id' => null,
            'body' => 'Ótimo post!',
        ]);

        $this->get(route('posts.show', $post))->assertSee('Ótimo post!');
    }

    public function test_comment_validation(): void
    {
        $this->loginAsUser();
        $post = Post::factory()->create();

        $this->post(route('comments.store', $post), ['body' => ''])->assertSessionHasErrors('body');
        $this->post(route('comments.store', $post), ['body' => str_repeat('a', 281)])->assertSessionHasErrors('body');

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_user_can_reply_to_a_comment(): void
    {
        $this->loginAsUser();
        $parent = Comment::factory()->create();

        $this->post(route('comments.store', $parent->post_id), [
            'body' => 'Concordo',
            'parent_id' => $parent->id,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('comments', [
            'post_id' => $parent->post_id,
            'parent_id' => $parent->id,
            'body' => 'Concordo',
        ]);
    }

    public function test_cannot_reply_to_comment_from_another_post(): void
    {
        $this->loginAsUser();
        $otherPostComment = Comment::factory()->create();
        $post = Post::factory()->create();

        $this->post(route('comments.store', $post), [
            'body' => 'Resposta perdida',
            'parent_id' => $otherPostComment->id,
        ])->assertSessionHasErrors('parent_id');

        $this->assertDatabaseMissing('comments', ['body' => 'Resposta perdida']);
    }

    public function test_author_can_delete_own_comment(): void
    {
        $user = $this->loginAsUser();
        $comment = Comment::factory()->for($user)->create();

        $this->delete(route('comments.destroy', $comment))
            ->assertRedirect(route('posts.show', $comment->post_id));

        $this->assertModelMissing($comment);
    }

    public function test_user_cannot_delete_someone_elses_comment(): void
    {
        $comment = Comment::factory()->create();
        $this->loginAsUser();

        $this->delete(route('comments.destroy', $comment))->assertForbidden();

        $this->assertModelExists($comment);
    }

    public function test_admin_can_delete_any_comment(): void
    {
        $comment = Comment::factory()->create();
        $this->loginAsAdmin();

        $this->delete(route('comments.destroy', $comment))->assertRedirect();

        $this->assertModelMissing($comment);
    }

    public function test_deleting_comment_with_replies_keeps_it_as_removed(): void
    {
        $user = $this->loginAsUser();
        $parent = Comment::factory()->for($user)->create(['body' => 'Texto original']);
        $reply = Comment::factory()->replyTo($parent)->create(['body' => 'Uma resposta']);

        $this->delete(route('comments.destroy', $parent));

        $parent->refresh();
        $this->assertTrue($parent->is_deleted);
        $this->assertSame('', $parent->body);
        $this->assertNotNull($parent->removed_at);
        $this->assertModelExists($reply);

        $this->get(route('posts.show', $parent->post_id))
            ->assertSee('[comentário removido]')
            ->assertDontSee('Texto original')
            ->assertSee('Uma resposta');
    }

    public function test_removed_note_disappears_after_24_hours(): void
    {
        Carbon::setTestNow('2026-12-16 10:00:00');

        $parent = Comment::factory()->removed()->create();
        Comment::factory()->replyTo($parent)->create(['body' => 'Resposta que fica']);

        Carbon::setTestNow('2026-12-17 09:59:00');
        $this->get(route('posts.show', $parent->post_id))
            ->assertSee('[comentário removido]')
            ->assertSee('Resposta que fica');

        Carbon::setTestNow('2026-12-17 10:00:01');
        $this->get(route('posts.show', $parent->post_id))
            ->assertDontSee('[comentário removido]')
            ->assertSee('Resposta que fica');
    }

    public function test_deleting_last_reply_also_deletes_removed_parent(): void
    {
        $user = $this->loginAsUser();
        $parent = Comment::factory()->removed()->create();
        $reply = Comment::factory()->replyTo($parent)->for($user)->create();

        $this->delete(route('comments.destroy', $reply));

        $this->assertModelMissing($reply);
        $this->assertModelMissing($parent);
    }

    public function test_deleting_reply_keeps_active_parent(): void
    {
        $user = $this->loginAsUser();
        $parent = Comment::factory()->create();
        $reply = Comment::factory()->replyTo($parent)->for($user)->create();

        $this->delete(route('comments.destroy', $reply));

        $this->assertModelMissing($reply);
        $this->assertModelExists($parent);
    }

    public function test_removed_comment_is_not_counted_on_post_page(): void
    {
        $post = Post::factory()->create();
        Comment::factory()->for($post)->create();
        Comment::factory()->for($post)->removed()->create();

        $this->get(route('posts.show', $post))
            ->assertSee('<span class="count-pill">1</span>', false);
    }
}
