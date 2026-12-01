# isayev — layihə qeydləri

İstifadəçi ilə **Azərbaycan dilində** danışılır. İşi addım-addım aparmağı sevir — hamısını birdən yazma, bir addım ver, cavab gözlə. Bəzi işləri (məs. proqram quraşdırmaq) özü etmək istəyir; soruşmadan onun yerinə etmə.

## Layihə nədir

Şəxsi iş saytı: planlar, dərsliklər, gündəlik plan və s. (bölmələrin tam siyahısını istifadəçi hələ yazır).

- İlk səhifə: **giriş + kod** — girişdən əvvəl heç nə görünmür.
- Daxildə: **ERP / admin panel məntiqi** — sol menyu, hər bölmədə siyahı + əlavə et / redaktə / bax, eyni səhifədə.
- Çox bölmə olacaq → yeni bölmə əlavə etmək asan olmalıdır.

Təklif olunan stack (hələ təsdiqlənməyib): **Laravel + MySQL**, admin panel üçün **Filament**.

## Mühit

- Windows 11, Laragon: `C:\laragon`
- Layihə qovluğu: `C:\laragon\www\isayev` (lokal: `isayev.test`)
- PHP **8.5.13** (VS17 x64 Thread Safe) — `C:\laragon\bin\php\php-8.5.13-Win32-vs17-x64`
- MySQL 8.4, Apache 2.4.66, Composer, Node.js
- GitHub (private): https://github.com/ISAYEV89/isayev_az.git, branch `master`

## Söhbət tarixçəsi

Keçmiş söhbətlərin yazısı: `docs/sohbet/` (tarixə görə). Yeni söhbətə başlayanda sonuncunu oxu. Hər söhbətin sonunda yeni fayl əlavə et və ya mövcudunu yenilə ki, başqa kompüterdə davam etmək olsun.

## Açıq suallar

- "Giriş və kod": login + şifrə, yoxsa üstəlik PIN?
- Tək istifadəçi, yoxsa rollar?
- Bölmələr və hər birində hansı sahələr?
- Fayl yükləmə (PDF, şəkil)?
- Yalnız lokal, yoxsa `isayev.az` domenində internetdə?
