<?php

namespace App\Modules\Derslikler\Support;

use DOMDocument;
use DOMElement;
use DOMXPath;
use RuntimeException;
use ZipArchive;

/**
 * Word (.docx) faylını dərsliyə çevirir. Əlavə paket tələb etmir (ZipArchive + DOM).
 *
 * Qaydalar:
 *  - Birinci Heading1-dən əvvəlki mətn: 1-ci sətir = ad, 2-ci = alt başlıq, qalanı = təsvir.
 *  - Heading1 = yeni dərs ("Giriş…" → giriş, "Əlavə…" → əlavə, qalanı → dərs).
 *  - Heading2 = bölmə başlığı; "Xülasə" başlığından sonrakı siyahı → dərsin xülasəsi.
 *  - Tünd fonlu qısa sətir (PHP, JAVASCRIPT…) + ardınca boz fonlu sətirlər = kod bloku.
 *  - Consolas şrifti = sətir içi kod; qalın/kursiv saxlanılır; siyahılar və cədvəllər HTML olur.
 *  - Açıq mavi fonlu "Ev tapşırığı: …" → ev tapşırığı; digər mavi bloklar → qeyd qutusu.
 *  - "lüğət" adlı bölmədəki 2 sütunlu cədvəl → dərsliyin lüğəti.
 */
class DocxImporter
{
    private const W = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';

    private DOMXPath $xp;

    /** numId => 'bullet' | 'decimal' ... */
    private array $numFormats = [];

    /** @return array{title: string, subtitle: ?string, description: ?string, lessons: array, glossary: array} */
    public function parse(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('Fayl açılmadı. Düzgün .docx faylı seçin.');
        }

        $xml = $zip->getFromName('word/document.xml');
        $numbering = $zip->getFromName('word/numbering.xml');
        $zip->close();

        if ($xml === false) {
            throw new RuntimeException('Bu fayl Word (.docx) sənədi deyil.');
        }

        if ($numbering !== false) {
            $this->readNumbering($numbering);
        }

        $doc = new DOMDocument();
        $doc->loadXML($xml, LIBXML_NONET | LIBXML_COMPACT | LIBXML_PARSEHUGE);
        $this->xp = new DOMXPath($doc);
        $this->xp->registerNamespace('w', self::W);

        $body = $this->xp->query('//w:body')->item(0);

        $front = [];
        $lessons = [];
        $glossary = [];
        $cur = null;           // hazırkı dərs
        $list = null;          // ['type' => ul|ol, 'items' => []]
        $code = null;          // ['lang' => ..., 'lines' => []]
        $inSummary = false;

        $flushList = function () use (&$list, &$cur) {
            if ($list && $cur) {
                $cur['html'] .= "<{$list['type']}>" . implode('', array_map(fn ($i) => "<li>{$i}</li>", $list['items'])) . "</{$list['type']}>\n";
            }
            $list = null;
        };
        $flushCode = function () use (&$code, &$cur) {
            if ($code && $cur) {
                $lang = $code['lang'];
                $text = htmlspecialchars(implode("\n", $code['lines']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $label = $code['label'] !== '' ? ' data-label="' . htmlspecialchars($code['label']) . '"' : '';
                $cur['html'] .= "<pre{$label}><code class=\"language-{$lang}\">{$text}</code></pre>\n";
            }
            $code = null;
        };

        foreach ($body->childNodes as $el) {
            if (! $el instanceof DOMElement) {
                continue;
            }

            // ---- Cədvəl ----
            if ($el->localName === 'tbl') {
                $flushList();
                $flushCode();
                $inSummary = false;
                if (! $cur) {
                    continue;
                }
                [$html, $rows] = $this->table($el);
                $cur['html'] .= $html;

                if (mb_stripos($cur['title'], 'lüğət') !== false && $rows && count($rows[0]) === 2) {
                    foreach (array_slice($rows, 1) as $r) {
                        if (trim($r[0]) !== '') {
                            $glossary[] = ['term' => trim($r[0]), 'definition' => trim($r[1]) ?: null];
                        }
                    }
                }

                continue;
            }

            if ($el->localName !== 'p') {
                continue;
            }

            $style = $this->attr('w:pPr/w:pStyle', $el);
            $shade = strtoupper((string) $this->attr('w:pPr/w:shd', $el, 'fill'));
            $plain = $this->plainText($el);

            // ---- Heading1: yeni dərs ----
            if ($style === 'Heading1' || $style === 'Title' && $cur) {
                $flushList();
                $flushCode();
                $inSummary = false;
                if ($cur) {
                    $lessons[] = $cur;
                }
                $title = trim($plain);
                $cur = [
                    'title' => $title,
                    'kind' => $this->kindOf($title),
                    'html' => '',
                    'summary' => [],
                    'homework' => null,
                ];

                continue;
            }

            // ---- Titul səhifəsi (birinci dərsdən əvvəl) ----
            if (! $cur) {
                if (trim($plain) !== '') {
                    $front[] = trim($plain);
                }

                continue;
            }

            // ---- Kod bloku ----
            if ($shade === '2B2B2B' && mb_strlen(trim($plain)) <= 20) {
                $flushList();
                $flushCode();
                $code = ['lang' => $this->langOf(trim($plain)), 'label' => trim($plain), 'lines' => []];

                continue;
            }
            if ($shade === 'F3F3F3') {
                $flushList();
                $code ??= ['lang' => 'plaintext', 'label' => '', 'lines' => []];
                $code['lines'][] = $plain;

                continue;
            }
            $flushCode();

            // ---- Heading2: bölmə ----
            if ($style === 'Heading2' || $style === 'Heading3') {
                $flushList();
                $text = trim($plain);
                $inSummary = mb_strtolower($text) === 'xülasə';
                if (! $inSummary) {
                    $tag = $style === 'Heading2' ? 'h2' : 'h3';
                    $cur['html'] .= "<{$tag}>" . $this->esc($text) . "</{$tag}>\n";
                }

                continue;
            }

            if (trim($plain) === '') {
                $flushList();

                continue;
            }

            // ---- Mavi qutu: ev tapşırığı və ya qeyd ----
            if (in_array($shade, ['E8F1FA', 'F2F6FA', 'DEEAF6', 'E7F0F9'], true)) {
                $flushList();
                $inSummary = false;
                if (preg_match('/^\s*Ev tapşırığı\s*:\s*(.*)$/isu', $plain, $m)) {
                    $task = trim($m[1]);
                    $task = mb_strtoupper(mb_substr($task, 0, 1)) . mb_substr($task, 1);
                    $cur['homework'] = trim(($cur['homework'] ? $cur['homework'] . "\n" : '') . $task);
                } else {
                    $cur['html'] .= '<blockquote>' . $this->inline($el) . "</blockquote>\n";
                }

                continue;
            }

            // ---- Siyahı ----
            $numId = $this->attr('w:pPr/w:numPr/w:numId', $el);
            if ($numId !== null || $style === 'ListParagraph') {
                if ($inSummary) {
                    $cur['summary'][] = trim($plain);

                    continue;
                }
                $type = ($this->numFormats[$numId] ?? 'bullet') === 'bullet' ? 'ul' : 'ol';
                if ($list && $list['type'] !== $type) {
                    $flushList();
                }
                $list ??= ['type' => $type, 'items' => []];
                $list['items'][] = $this->inline($el);

                continue;
            }

            // ---- Adi abzas ----
            $flushList();
            if ($inSummary) {
                $cur['summary'][] = trim($plain);

                continue;
            }
            $cur['html'] .= '<p>' . $this->inline($el) . "</p>\n";
        }

        $flushList();
        $flushCode();
        if ($cur) {
            $lessons[] = $cur;
        }

        if (! $lessons) {
            throw new RuntimeException('Sənəddə "Başlıq 1" (Heading 1) üslubunda başlıq tapılmadı — dərslər buna görə ayrılır.');
        }

        return [
            'title' => $front[0] ?? $lessons[0]['title'],
            'subtitle' => $front[1] ?? null,
            'description' => count($front) > 2 ? implode("\n", array_slice($front, 2)) : null,
            'lessons' => array_map(fn ($l) => [
                'title' => $l['title'],
                'kind' => $l['kind'],
                'content' => trim($l['html']),
                'summary' => $l['summary'] ? implode("\n", $l['summary']) : null,
                'homework' => $l['homework'],
            ], $lessons),
            'glossary' => $glossary,
        ];
    }

    private function kindOf(string $title): string
    {
        $t = mb_strtolower($title);

        return match (true) {
            str_starts_with($t, 'giriş') || str_starts_with($t, 'ön söz') || str_starts_with($t, 'mündəricat') => 'intro',
            str_starts_with($t, 'əlavə') => 'appendix',
            default => 'lesson',
        };
    }

    private function langOf(string $label): string
    {
        $l = mb_strtolower($label);

        return match ($l) {
            'js', 'javascript' => 'javascript',
            'ts', 'typescript' => 'typescript',
            'sh', 'bash', 'shell', 'terminal' => 'bash',
            'text', 'txt', '' => 'plaintext',
            'conf', 'nginx' => 'nginx',
            default => preg_replace('/[^a-z0-9]+/', '', $l) ?: 'plaintext',
        };
    }

    private function readNumbering(string $xml): void
    {
        $doc = new DOMDocument();
        $doc->loadXML($xml, LIBXML_NONET);
        $xp = new DOMXPath($doc);
        $xp->registerNamespace('w', self::W);

        $abstract = [];
        foreach ($xp->query('//w:abstractNum') as $a) {
            $fmt = $xp->query('w:lvl[@w:ilvl="0"]/w:numFmt', $a)->item(0);
            $abstract[$a->getAttributeNS(self::W, 'abstractNumId')] = $fmt?->getAttributeNS(self::W, 'val') ?? 'bullet';
        }
        foreach ($xp->query('//w:num') as $n) {
            $aid = $xp->query('w:abstractNumId', $n)->item(0)?->getAttributeNS(self::W, 'val');
            $this->numFormats[$n->getAttributeNS(self::W, 'numId')] = $abstract[$aid] ?? 'bullet';
        }
    }

    private function attr(string $path, DOMElement $ctx, string $name = 'val'): ?string
    {
        $node = $this->xp->query($path, $ctx)->item(0);

        return $node instanceof DOMElement && $node->hasAttributeNS(self::W, $name)
            ? $node->getAttributeNS(self::W, $name)
            : null;
    }

    /** Abzasın sadə mətni (tab və sətir keçidləri ilə) */
    private function plainText(DOMElement $p): string
    {
        $out = '';
        foreach ($this->xp->query('.//w:t | .//w:tab | .//w:br', $p) as $n) {
            $out .= match ($n->localName) {
                't' => $n->textContent,
                'tab' => "\t",
                'br' => "\n",
            };
        }

        return $out;
    }

    /** Abzasın HTML-i: qalın, kursiv, sətir içi kod, linklər */
    private function inline(DOMElement $p): string
    {
        $html = '';
        $open = null; // açıq <code> birləşdirmək üçün

        foreach ($this->xp->query('.//w:r', $p) as $r) {
            $text = '';
            foreach ($this->xp->query('w:t | w:tab | w:br', $r) as $n) {
                $text .= match ($n->localName) {
                    't' => $n->textContent,
                    'tab' => ' ',
                    'br' => "\n",
                };
            }
            if ($text === '') {
                continue;
            }

            $font = $this->attr('w:rPr/w:rFonts', $r, 'ascii');
            $isCode = $font && preg_match('/consolas|courier|mono/i', $font);
            $bold = $this->on('w:rPr/w:b', $r);
            $italic = $this->on('w:rPr/w:i', $r);

            $piece = nl2br($this->esc($text), false);
            if ($isCode) {
                // Ardıcıl kod parçalarını bir <code>-a yığ
                $html .= $open === 'code' ? $piece : '<code>' . $piece;
                $open = 'code';

                continue;
            }
            if ($open === 'code') {
                $html .= '</code>';
                $open = null;
            }
            if ($bold) {
                $piece = "<strong>{$piece}</strong>";
            }
            if ($italic) {
                $piece = "<em>{$piece}</em>";
            }
            $html .= $piece;
        }

        if ($open === 'code') {
            $html .= '</code>';
        }

        return str_replace('</strong><strong>', '', $html);
    }

    private function on(string $path, DOMElement $r): bool
    {
        $node = $this->xp->query($path, $r)->item(0);
        if (! $node instanceof DOMElement) {
            return false;
        }
        $val = $node->getAttributeNS(self::W, 'val');

        return ! in_array($val, ['0', 'false', 'none'], true);
    }

    /** @return array{0: string, 1: array<int, array<int, string>>} */
    private function table(DOMElement $tbl): array
    {
        $rows = [];
        $html = "<table>\n";
        foreach ($this->xp->query('w:tr', $tbl) as $ri => $tr) {
            $cells = [];
            $html .= '<tr>';
            foreach ($this->xp->query('w:tc', $tr) as $tc) {
                $parts = [];
                $plain = [];
                foreach ($this->xp->query('w:p', $tc) as $p) {
                    if (trim($this->plainText($p)) !== '') {
                        $parts[] = $this->inline($p);
                        $plain[] = trim($this->plainText($p));
                    }
                }
                $cells[] = implode("\n", $plain);
                $tag = $ri === 0 ? 'th' : 'td';
                $html .= "<{$tag}>" . implode('<br>', $parts) . "</{$tag}>";
            }
            $rows[] = $cells;
            $html .= "</tr>\n";
        }
        $html .= "</table>\n";

        return [$html, $rows];
    }

    private function esc(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
