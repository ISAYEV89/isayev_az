# isayev — layihə qeydləri

İstifadəçi ilə **Azərbaycan dilində** danışılır. İşi addım-addım aparmağı sevir — hamısını birdən yazma, bir addım ver, cavab gözlə. Bəzi işləri (məs. proqram quraşdırmaq) özü etmək istəyir; soruşmadan onun yerinə etmə.
**Git commit / push-u istifadəçi özü edir** — faylları hazırla, əmrləri yaz, özün commit/push etmə.

## Layihə nədir

Şəxsi iş saytı: planlar, dərsliklər, gündəlik plan və s. (bölmələrin tam siyahısını istifadəçi hələ yazır).

- İlk səhifə: **giriş + kod** — girişdən əvvəl heç nə görünmür.
- Daxildə: **ERP / admin panel məntiqi** — sol menyu, hər bölmədə siyahı + əlavə et / redaktə / bax, eyni səhifədə.
- Çox bölmə olacaq → yeni bölmə əlavə etmək asan olmalıdır.

Stack: **Laravel 13 + MySQL + Filament 5** (quruldu).

### Giriş
- **Tək istifadəçi** (sayt şəxsi istifadə üçündür). Qeydiyyat səhifəsi **olmayacaq** — istifadəçini özü (konsoldan/seeder ilə) yaradır.
- Giriş: istifadəçi adı/e-poçt + şifrə.

### Təsdiqlənmiş bölmələr
- **Kitablar / Məqalələr arxivi** — oxuduğu kitablar və məqalələr, səliqəli arxiv kimi. Sahələr (təsdiqlənib):
  növ (kitab/məqalə), ad, müəllif, kateqoriya/mövzu, dil, status (oxumaq istəyirəm / oxuyuram / oxudum), başlama və bitirmə tarixi, qiymət (1–5 ulduz), qeydlər/xülasə, sitatlar, fayl linki (Google Drive), mənbə linki, etiketlər (tag).

- **Dərsliklər (İLK MODUL, dizayn təsdiqlənib 2026-12-02)** — nümunə: `WebSocket_dersliyi.docx` (1 dərslik → Giriş + 6 dərs + Əlavə A/B; dərsdə 1.1, 1.2… bölmələr, kod blokları (PHP/JS/BASH/TEXT), cədvəllər, xülasə, ev tapşırığı).
  - Ekranlar: (1) dərsliklər kartları + irəliləyiş %, "Word-dan import", "Yeni dərslik"; (2) dərslik içi — dərslərin siyahısı, ✓ oxundu, test balı, "davam et", yekun test; (3) dərs oxu — mətn, rəngli kod + "Kopyala", öz qeydim, əvvəlki/növbəti, "Oxudum, testə keç"; (4) test — çoxseçimli, sual-sual, nəticə saxlanır, səhvlər düzgün cavabla göstərilir, təkrar etmək olur.
  - Əlavələr: Word (.docx) import (Heading1 = dərs, Heading2 = bölmə, kod blokları), dərsə öz qeydlər, dərslik lüğəti, ev tapşırığı "etdim". Test suallarını Claude hazırlayır, istifadəçi düzəldir.
- **Gündəlik plan** — günün işləri, saatlarla.
- **Tapşırıqlar (To-do)** — ediləcək işlər, status, son tarix.
- **Dərsliklər** — dərs materialları, fənn və sinfə görə.
- **Qeyd dəftəri** — sərbəst qeydlər.

- **İngilis dili öyrənmək** — geniş bölmə olacaq (sözlər, qrammatika, dərslər və s. — dəqiqləşdiriləcək).

- **Kitab yazma (müəllif iş otağı)** — ayrıca modul. Öz kitab/məqalələrini yazmaq: hissələrə (fəsillərə) bölünür, şəkil əlavə olunur; yanında qeydlər, şəkillər, istifadə olunan qaynaqlar və s. — hamısı bir layihənin içində, bir yerdə baxmaq/idarə etmək üçün. Detalları sonra danışılacaq.

- **Poçt markaları kolleksiyası** — Azərbaycan poçt markaları kolleksiyası. Ayrıca modul. Detalları sonra danışılacaq.
- **Şəcərə** — ailə şəcərə ağacı səhifəsi. Ayrıca modul. **Ən sona saxlanılır** (sonuncu qurulacaq).

**Modul quruluşu (həyata keçirilib):** `app/Modules/<Ad>/` → `<Ad>ServiceProvider.php` (migrasiyaları yükləyir; `bootstrap/providers.php`-də qeyd olunur), `<Ad>Plugin.php` (Filament plugin; `AdminPanelProvider::plugins()`-də qeyd olunur, resurs/səhifələri öz qovluğundan tapır), `Models/`, `Database/Migrations/`, `Filament/Resources/`. Resurs yaratmaq: `php artisan make:filament-resource <Model> --model-namespace="App\Modules\<Ad>\Models" --resource-namespace="App\Modules\<Ad>\Filament\Resources" --panel=admin --not-embedded`.
- **Dərsliklər — tam hazır (2026-12-09):** cədvəllər `textbooks`, `lessons`, `lesson_questions`, `quiz_attempts`, `glossary_terms`. Səhifələr (`TextbookResource`): siyahı kartlar `/derslikler` → karta basanda **dərslik içi** `/derslikler/{id}` (`ViewTextbook`: dərslər ✓, test balı, "davam et/başla", yekun test, lüğət) → **dərs oxu** `/derslikler/{id}/ders/{lesson}` (`ReadLesson`: rəngli kod + "Kopyala", xülasə, ev tapşırığı "Etdim", öz qeydim, əvvəlki/növbəti, "Oxudum, testə keç") → **test** `/derslikler/{id}/test/{lesson|yekun}` (`TakeQuiz`: sual-sual, nəticə saxlanır, səhvlər düzgün cavab + izahla, "Yenidən"). Redaktə səhifəsində 3 tab: Dərslər, Test sualları (+ **"JSON-dan əlavə et"** — Claude-un hazırladığı sualları yapışdırmaq; `"lesson"` = siyahıdakı sıra, Giriş də sayılır; null = yekun), Lüğət. **Word import**: `Support/DocxImporter.php` (əlavə paket yox; Heading1 = dərs, Heading2 = bölmə, tünd fonlu etiket + boz sətirlər = kod, Consolas = sətir içi kod, "Xülasə" siyahısı → xülasə, mavi "Ev tapşırığı:" → ev tapşırığı, "lüğət" bölməsinin cədvəli → lüğət). Kod rəngləmə: `public/js/isayev.js` (highlight.js CDN-dən lazım olanda yüklənir). WebSocket dərsliyi import olunub + 31 sual (`docs/derslikler/websocket-suallar.json`). Testlər: `php artisan test` (`tests/Feature/DersliklerTest.php`). Word-dakı şəkillər hələ import olunmur.

- **Görünüş (2026-12-02):** istifadəçi tünd mockup-ı bəyəndi. Default tünd rejim, primary Blue, gray Zinc, Inter şrifti. Öz CSS: `public/css/isayev.css` (build yoxdur, `isy-` prefiksli siniflər, HEAD_END render hook ilə qoşulur). Modullar siyahısı bir yerdə: `app/Support/Modules.php` (menyu "tezliklə" elementləri + panel kartları). İdarəetmə paneli: `app/Filament/Widgets/ModulesWidget.php` (xoş gəldin, "davam et", modul kartları). Dərsliklər siyahısı kart şəbəkəsidir (`contentGrid` + `derslikler::textbook-card` view).

**Arxitektura qərarı:** hər bölmə geniş olacaq → **modul strukturu**. Hər bölmə öz qovluğunda (modeli, cədvəlləri, səhifələri, ayarları ayrı), menyuda öz qrupu. Bölmələr bir-birinə qarışmır, hər biri ayrıca böyüyür.

(Kitablardan başqa bölmələrin sahələri hələ dəqiqləşdirilməyib. Dizaynı istifadəçi sayt qurulduqca deyəcək. Başlamaq üçün istifadəçinin "başla" deməsini gözlə.)

### Saxlama və hosting
- Baza Google Drive-da ola bilməz. Plan: **böyük fayllar (PDF və s.) Google Drive-da**, saytın bazasında yalnız məlumat + Drive linki.
- Domen `isayev.az` var. Köhnə hosting problemli idi.
- **Yeni hosting: Hostinger Unlimited, 12 ay** ($33.48, 2026-12-01 alınıb). Limitsiz sayt, gündəlik backup, SSH, Git, PHP 8.2–8.5, Composer (`composer2`). Auto-renewal söndürüldü (hosting + hədiyyə gələn "Ecommerce Growth") — hər ikisi **2027-12-01** bitir. 2027 noyabrda əl ilə uzatmaq və ya köçmək lazımdır (yeniləmə $203.88/il). Pulsuz domen/e-poçt götürülmədi.
- Hostinger-də ilk sayt yaradıldı (Start empty, PHP/HTML, server: Frankfurt). Müvəqqəti domen: `glorious-lightgreen-salamander-89.hostingersite.com`. `isayev.az` hələ köhnə hostingdədir və **Cloudflare** üzərindən qurulub — sonra köçürüləcək (DNS Cloudflare-də dəyişiləcək).
- Hostinger PHP (yoxlanıb, 2026-12-01): **8.5 aktiv**; Laravel extension-ları hamısı açıq (zip, intl, gd, bcmath, pdo_mysql və s.); memory 512M, upload 256M. Sonra dəyişmək təklifi: `opcache.enable` aç, `date.timezone` → Asia/Baku. Web PHP-də `exec`, `proc_open`, `symlink` bağlıdır — artisan əmrlərini SSH-dan işlət.
- **isayev.az köçürüldü (2026-12-02, HAZIR):** sadə HTML, Hostinger `public_html`-də. Hostinger server IP **82.198.228.16**. Cloudflare-də `isayev.az` və `www` A → 82.198.228.16 (Proxied); SSL/TLS rejimi **Full (strict)** (Hostinger Let's Encrypt sertifikatı, avtomatik yenilənir). Hostinger CDN **sönülü qalsın** (Cloudflare var). `map` və `kargo` subdomenləri lazımsız idi — silindi. E-poçt MX: `isayev.az` → **mx.yandex.net** (SPF: yandex + beget) — MX/TXT-yə **toxunma**; TXT-lərdəki sarı ⚠ (dırnaq yoxdur) zərərsizdir. Qalıb: Cloudflare-dəki Beget qalıqları (`autoconfig`/`autodiscover` CNAME, `www` MX/SPF → beget) barədə qərar, sonra Beget-də isayev.az-ı bağlamaq (istifadəçi özü silir; Beget hesabı hələ qalır).
- **isayev.de köçürüldü (2026-12-03, HAZIR):** Beget-də boş idi (yalnız domen bağlı). Hostinger-də ayrıca boş PHP/HTML sayt, CDN sönülü. Cloudflare A (`isayev.de`, `www`) → 82.198.228.16 Proxied, SSL **Full (strict)**. E-poçt: gələn — Cloudflare Email Routing (MX `route*.mx.cloudflare.net`), göndərən — Resend (`rsend`/`send` CNAME, `resend._domainkey`, `_dmarc`) — **toxunma**. Dərs: Proxied açıq olanda Hostinger SSL "Installing"-də ilişdi → A qeydlərini müvəqqəti **DNS only** edəndə dərhal verildi, sonra yenə Proxied.
- **metod.az köçürüldü (2026-12-03, HAZIR):** Laravel 13 + SQLite, kod `C:\laragon\www\metod` (GitHub `ISAYEV89/metod`). Cloudflare A (`metod.az`, `www`) → 82.198.228.16 Proxied, SSL Full (strict); e-poçt qeydlərinə (Cloudflare Email Routing MX, Resend) **toxunma**. Hostinger SSH: `u199092333@82.198.228.16`, port **65002** (bütün saytlar üçün eyni hesab). Qovluq `/home/u199092333/domains/metod.az` (içində `public_html` = Laravel `public/`). PHP: hPanel-də sayt üçün **8.5** seçildi (yeni sayt default köhnə PHP ilə gəlir → "Composer requires >= 8.4.1" xətası); CLI `/opt/alt/php85/usr/bin/php`. Deploy: `v*` tag push → GitHub Actions → rsync+SSH (secret `HOSTINGER_SSH_PRIVATE_KEY`, lokal açar `~/.ssh/metod_hostinger`, hPanel-də `metod-deploy`). Köhnə məlumat köçürülmədi — baza yeni (migrate + seed). `.env` serverdə əl ilə yaradıldı; `MAIL_PASSWORD` = Resend API key `metod-hostinger` (Sending access, metod.az), test məktubu göndərildi. Admin istifadəçi yaradıldı. Qalıb: Beget-də metod.az-ı bağlamaq, `BEGET_SSH_PRIVATE_KEY` secret-ini silmək. **method.az** alındı (2026-12-04, təsdiq gözləyir, bitmə 2027-12-04): sonra Cloudflare → 301 `metod.az` + Email Routing.
- **setprofessionals.com** (növbəti köçürmə namizədi): Beget-də deyil — server Netinternet (Türkiyə, 89.252.139.115, nginx), DNS **GoDaddy** (domaincontrol.com), e-poçt Yandex MX. Köçürmək üçün o serverə giriş lazımdır.
- Gələcək layihə üçün: çox domenə hər birinə ayrı HTML — Hostinger "parked domain" əsas saytın güzgüsüdür; ya ayrıca sayt, ya parking + `HTTP_HOST`-a baxan `index.php`.
- İstifadəçinin ~5 saytı var (Laravel və sadə PHP, WordPress yox) — hamısı Hostinger-ə köçürüləcək (özümüz köçürürük, Hostinger-in pullu köçürməsi yox).
- Əvvəlcə bu sayt Laragon-da qurulur, sonra hostinqə çıxarılır.

## Mühit

- Windows 11, Laragon: `C:\laragon`
- Layihə qovluğu: `C:\laragon\www\isayev` (lokal: `isayev.test`)
- PHP **8.5.13** (VS17 x64 Thread Safe) — `C:\laragon\bin\php\php-8.5.13-Win32-vs17-x64`
- MySQL 8.4, Apache 2.4.66, Composer, Node.js
- GitHub (private): https://github.com/ISAYEV89/isayev_az.git, branch `master`

## Söhbət tarixçəsi

Keçmiş söhbətlərin yazısı: `docs/sohbet/` (tarixə görə). Yeni söhbətə başlayanda sonuncunu oxu. Hər söhbətin sonunda yeni fayl əlavə et və ya mövcudunu yenilə ki, başqa kompüterdə davam etmək olsun.

## Harada qaldıq (2026-12-01)

- Hazırdır: PHP 8.5 (Laragon), GitHub, Hostinger (PHP 8.5 + extension-lar), bölmələrin siyahısı, Kitablar sahələri.
- **Laravel 13.45 quraşdırıldı** (2026-12-02), `isayev.test`-də açılır. Laravel-in öz CLAUDE.md/AGENTS.md faylları götürülmədi. Qeyd: Laragon mövcud vhost faylını yeniləmir — `public` problemi olsa `C:\laragon\etc\apache2\sites-enabled\auto.<ad>.test.conf` silinib Laragon yenidən başladılır.
- **MySQL** baza `isayev` (root, şifrəsiz, lokal). **Filament 5.12** (Livewire 4) quruldu: panel `path('')` — sayt açılan kimi `/login`; qeydiyyat yox; `User` → `FilamentUser::canAccessPanel()` (hostinq üçün vacib). İstifadəçi `make:filament-user` ilə yaradılıb, giriş işləyir, interfeys az dilində.
- **İlk modul: Dərsliklər** (Kitablar yox — istifadəçi dəyişdi, 2026-12-02). Əvvəlcə onun necə olacağını müzakirə edirik, sonra qururuq.
- Hər şeyi birdən etmə, birdən izah etmə — bir mövzu, bir sual.
- 2026-12-02: sayt işi dayandırıldı, saytlar Hostinger-ə köçürüldü (isayev.az, isayev.de, metod.az, reqem.az; giveaway(s).az — nameserver online.az-da Hostinger-ə dəyişdirildi).
- **2026-12-09: Dərsliklər modulu tamamlandı** (Word import, oxu, test, lüğət, qeyd, ev tapşırığı). İstifadəçi baxıb düzəlişləri deyəcək. Tünd tema qəsdəndir (Filament `ThemeMode::Dark`); istifadəçi avatar menyusundan dəyişə bilər.

## Açıq suallar

- Stack təsdiqi: Laravel + Filament (təklif olunub, etiraz olmayıb).
- Kitablardan başqa bölmələrin sahələri.
- Kitablar üçün fayllar: yalnız Google Drive linki, yoxsa sayta da şəkil/fayl yükləmə? (Kitab yazma və markalar üçün şəkil yükləmə lazım olacaq.)
