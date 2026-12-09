<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Derslikler\Filament\Resources\Textbooks\Pages\ListTextbooks;
use App\Modules\Derslikler\Filament\Resources\Textbooks\Pages\ReadLesson;
use App\Modules\Derslikler\Filament\Resources\Textbooks\Pages\TakeQuiz;
use App\Modules\Derslikler\Filament\Resources\Textbooks\Pages\ViewTextbook;
use App\Modules\Derslikler\Models\Textbook;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use Tests\TestCase;
use ZipArchive;

/**
 * Dərsliklər modulu: Word import, oxu səhifəsi, test.
 * İşlətmək: php artisan test --filter=DersliklerTest
 */
class DersliklerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    /** Kiçik, amma real quruluşlu .docx faylı yaradır */
    private function makeDocx(): string
    {
        $p = fn (string $text, string $style = '', string $shade = '', bool $code = false) =>
            '<w:p><w:pPr>' . ($style ? "<w:pStyle w:val=\"{$style}\"/>" : '') . ($shade ? "<w:shd w:val=\"clear\" w:fill=\"{$shade}\"/>" : '') . '</w:pPr>'
            . '<w:r>' . ($code ? '<w:rPr><w:rFonts w:ascii="Consolas"/></w:rPr>' : '') . '<w:t xml:space="preserve">' . htmlspecialchars($text) . '</w:t></w:r></w:p>';

        $body = $p('Test dərsliyi') . $p('Alt başlıq')
            . $p('Giriş', 'Heading1') . $p('Salam.')
            . $p('Dərs 1. Əsaslar', 'Heading1') . $p('1.1. Bölmə', 'Heading2') . $p('Mətn.')
            . $p('PHP', '', '2B2B2B') . $p('<?php echo 1;', '', 'F3F3F3', true)
            . $p('Xülasə', 'Heading2') . $p('Birinci fikir', 'ListParagraph')
            . $p('Ev tapşırığı: kodu işlədin.', '', 'E8F1FA')
            . $p('Əlavə B. Terminlər lüğəti', 'Heading1')
            . '<w:tbl><w:tr><w:tc><w:p><w:r><w:t>Termin</w:t></w:r></w:p></w:tc><w:tc><w:p><w:r><w:t>İzah</w:t></w:r></w:p></w:tc></w:tr>'
            . '<w:tr><w:tc><w:p><w:r><w:t>Frame</w:t></w:r></w:p></w:tc><w:tc><w:p><w:r><w:t>Mesaj hissəsi</w:t></w:r></w:p></w:tc></w:tr></w:tbl>';

        $path = tempnam(sys_get_temp_dir(), 'docx') . '.docx';
        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::CREATE);
        $zip->addFromString('word/document.xml', '<?xml version="1.0" encoding="UTF-8"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>' . $body . '</w:body></w:document>');
        $zip->close();

        return $path;
    }

    public function test_word_import_creates_textbook_lessons_and_glossary(): void
    {
        $file = UploadedFile::fake()->createWithContent('test.docx', file_get_contents($this->makeDocx()))->mimeType('application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        Livewire::test(ListTextbooks::class)
            ->callAction('import', data: ['file' => $file])
            ->assertHasNoActionErrors();

        $tb = Textbook::where('title', 'Test dərsliyi')->firstOrFail();
        $this->assertSame('Alt başlıq', $tb->subtitle);
        $this->assertSame(['intro', 'lesson', 'appendix'], $tb->lessons->pluck('kind')->all());

        $lesson = $tb->lessons[1];
        $this->assertStringContainsString('<h2>1.1. Bölmə</h2>', $lesson->content);
        $this->assertStringContainsString('<pre data-label="PHP"><code class="language-php">&lt;?php echo 1;</code></pre>', $lesson->content);
        $this->assertSame('Birinci fikir', $lesson->summary);
        $this->assertSame('Kodu işlədin.', $lesson->homework);
        $this->assertSame(['Frame'], $tb->glossary->pluck('term')->all());
    }

    public function test_reading_and_quiz_flow(): void
    {
        $tb = Textbook::create(['title' => 'T']);
        $l1 = $tb->lessons()->create(['title' => 'Dərs 1', 'sort' => 1, 'content' => '<p>Mətn</p>']);
        $l2 = $tb->lessons()->create(['title' => 'Dərs 2', 'sort' => 2]);
        $q = $tb->questions()->create(['lesson_id' => $l1->id, 'question' => '1+1?', 'options' => ['1', '2'], 'correct_option' => 1]);
        $tb->questions()->create(['question' => 'Yekun?', 'options' => ['a', 'b'], 'correct_option' => 0]);

        Livewire::test(ViewTextbook::class, ['record' => $tb->id])->assertSee('Dərs 1')->assertSee('Yekun test');

        Livewire::test(ReadLesson::class, ['record' => $tb->id, 'lesson' => $l1->id])
            ->assertSee('Mətn')
            ->set('note', 'qeydim')
            ->call('saveNote')
            ->call('finish')
            ->assertRedirect(\App\Modules\Derslikler\Filament\Resources\Textbooks\TextbookResource::getUrl('quiz', ['record' => $tb, 'lesson' => $l1]));

        $this->assertSame('qeydim', $l1->fresh()->note);
        $this->assertTrue($l1->fresh()->isRead());

        Livewire::test(TakeQuiz::class, ['record' => $tb->id, 'lesson' => $l1->id])
            ->call('choose', 0)
            ->call('nextQuestion')
            ->assertSet('finished', true)
            ->assertSee('0 / 1')
            ->assertSee('düzgün');

        $this->assertSame(0, $tb->attempts()->first()->score);

        Livewire::test(TakeQuiz::class, ['record' => $tb->id, 'lesson' => 'yekun'])
            ->call('choose', 0)
            ->call('nextQuestion')
            ->assertSee('1 / 1');
    }
}
