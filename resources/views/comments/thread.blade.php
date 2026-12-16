<div class="comment @if ($comment->parent_id) reply @endif @if ($comment->is_deleted && ! $comment->showsRemovedNote()) comment--vanished @endif">
    @if ($comment->is_deleted)
        @if ($comment->showsRemovedNote())
            <p class="comment-body removed-note">[comentário removido]</p>
        @endif
    @else
        <div class="comment-header">
            <strong class="comment-author">{{ $comment->user->name }}</strong>
            <small class="comment-time">{{ $comment->created_at->format('d/m/Y H:i') }}</small>
        </div>

        <p class="comment-body">{{ $comment->body }}</p>

        @can('delete', $comment)
            <div class="comment-actions">
                <form action="{{ route('comments.destroy', $comment) }}" method="POST" data-confirm="Tem certeza que deseja apagar este comentário?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Apagar</button>
                </form>
            </div>
        @endcan

        @if (auth()->check())
            <details class="reply-box">
                <summary class="btn btn-ghost btn-sm">Responder</summary>

                <form action="{{ route('comments.store', $post) }}" method="post">
                    @csrf
                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">

                    <div class="field">
                        <label for="reply_body_{{ $comment->id }}">Sua resposta</label>
                        <textarea class="textarea" id="reply_body_{{ $comment->id }}" name="body"
                                  rows="2" placeholder="Escreva sua resposta..." data-autoresize>{{ old('parent_id') == $comment->id ? old('body') : '' }}</textarea>
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-primary" type="submit">Responder</button>
                    </div>
                </form>
            </details>
        @endif
    @endif

    @if ($comment->replies->isNotEmpty())
        <div class="replies">
            @foreach ($comment->replies as $reply)
                @include('comments.thread', ['comment' => $reply, 'post' => $post])
            @endforeach
        </div>
    @endif
</div>
