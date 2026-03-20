<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Автор
            $table->string('title'); // Заголовок
            $table->string('slug')->unique(); // URL статьи (например, moya-statya)
            $table->text('excerpt')->nullable(); // Короткое превью
            $table->longText('body'); // Сама статья
            $table->string('cover_image')->nullable(); // Картинка
            $table->boolean('is_published')->default(false); // Черновик или нет
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
