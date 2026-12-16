<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * As imagens passam a ficar no banco (base64), porque o disco do container
 * no Render é apagado a cada deploy.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->longText('image_data')->nullable()->after('body');
            $table->string('image_mime')->nullable()->after('image_data');
        });

        // Converte as imagens que já estavam salvas no disco local.
        $disk = Storage::disk('public');

        DB::table('posts')
            ->whereNotNull('image_path')
            ->orderBy('id')
            ->each(function (object $post) use ($disk) {
                if (! $disk->exists($post->image_path)) {
                    return;
                }

                DB::table('posts')->where('id', $post->id)->update([
                    'image_data' => base64_encode($disk->get($post->image_path)),
                    'image_mime' => $disk->mimeType($post->image_path) ?: 'application/octet-stream',
                ]);
            });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('body');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['image_data', 'image_mime']);
        });
    }
};
