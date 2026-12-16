<?php

namespace Tests\Unit;

use App\Models\Comment;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CommentRemovedNoteTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_active_comment_does_not_show_removed_note(): void
    {
        $comment = new Comment(['is_deleted' => false]);

        $this->assertFalse($comment->showsRemovedNote());
    }

    public function test_removed_comment_without_date_does_not_show_note(): void
    {
        $comment = new Comment(['is_deleted' => true]);

        $this->assertFalse($comment->showsRemovedNote());
    }

    public function test_removed_note_is_shown_only_within_24_hours(): void
    {
        Carbon::setTestNow('2026-12-16 10:00:00');

        $comment = new Comment(['is_deleted' => true]);
        $comment->removed_at = now();

        Carbon::setTestNow('2026-12-17 09:59:59');
        $this->assertTrue($comment->showsRemovedNote());

        Carbon::setTestNow('2026-12-17 10:00:01');
        $this->assertFalse($comment->showsRemovedNote());
    }
}
