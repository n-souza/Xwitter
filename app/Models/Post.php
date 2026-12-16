<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['body', 'user_id', 'image_data', 'image_mime'])]
#[Hidden(['image_data'])]
class Post extends Model
{
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function hasImage(): bool
    {
        return $this->image_mime !== null;
    }

    /**
     * URL da rota que serve a imagem guardada no banco.
     * Usa só `image_mime`, então funciona mesmo quando `image_data` não foi carregado.
     */
    public function imageUrl(): ?string
    {
        if (! $this->hasImage()) {
            return null;
        }

        return route('posts.image', [
            'post' => $this,
            'v' => $this->updated_at?->timestamp,
        ]);
    }
}
