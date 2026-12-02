<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Dərsliklər modulunun cədvəlləri.
 * Sayt tək istifadəçi üçündür, ona görə irəliləyiş (oxundu, ev tapşırığı, qeyd)
 * birbaşa dərsin öz sətrində saxlanır.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Dərsliklər (məs. "WebSocket")
        Schema::create('textbooks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('category')->nullable();
            $table->string('cover')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        // Dərslər (Giriş, Dərs 1..N, Əlavələr)
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('textbook_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sort')->default(0);
            $table->string('kind', 20)->default('lesson'); // intro | lesson | appendix
            $table->string('title');
            $table->longText('content')->nullable();        // dərsin mətni (HTML)
            $table->text('summary')->nullable();            // xülasə
            $table->text('homework')->nullable();           // ev tapşırığı
            $table->text('note')->nullable();               // mənim qeydim
            $table->timestamp('read_at')->nullable();       // oxundu
            $table->timestamp('homework_done_at')->nullable();
            $table->timestamps();

            $table->index(['textbook_id', 'sort']);
        });

        // Test sualları (dərsə aid; lesson_id boşdursa — dərsliyin yekun testi)
        Schema::create('lesson_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('textbook_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sort')->default(0);
            $table->text('question');
            $table->json('options');                        // ["variant 1", "variant 2", ...]
            $table->unsignedTinyInteger('correct_option');  // düzgün variantın indeksi (0-dan)
            $table->text('explanation')->nullable();        // niyə belədir
            $table->timestamps();
        });

        // Test nəticələri
        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('textbook_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('score');
            $table->unsignedSmallInteger('total');
            $table->json('answers');                        // {question_id: seçilən indeks}
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
        Schema::dropIfExists('lesson_questions');
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('textbooks');
    }
};
