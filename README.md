# CGA Myanmar — association website

Website for the **Commerce Graduates' Association (Myanmar)** — public site in
Burmese and English, plus a small admin panel for seminars, news, members,
galleries, membership applications, contact messages and site settings.

Built with Laravel 13, Blade, Tailwind CSS 4 and Alpine.js. Data lives in MySQL
(`cgamyanmar_site`).

## Requirements

| Tool    | Version     | Notes |
|---------|-------------|-------|
| PHP     | **8.4+**    | Laravel 13 requires 8.4.1 or newer. This machine: `C:\Users\DELL\AppData\Local\Programs\PHP\current\php.exe` |
| MySQL   | 8 / MariaDB | Started with XAMPP (`mysqld`) |
| Node.js | 22+         | Only needed to rebuild CSS/JS |

Check that PHP is on `PATH`:

```sh
php -v
```

If the command fails, add `C:\Users\DELL\AppData\Local\Programs\PHP\current` to
your user `PATH` and open a new terminal.

## Run the site

Double-click **`start.cmd`**, or run:

```sh
php artisan serve
```

Then open <http://127.0.0.1:8000>.

Live site: <https://cgamyanmar.org> (see `deploy/README.md`).

For hot-reloading assets during development:

```sh
composer dev
```

## Admin panel

- URL: <http://127.0.0.1:8000/admin>
- Credentials are configured in `.env` (`CGA_ADMIN_EMAIL`, `CGA_ADMIN_PASSWORD`).
  The defaults are set for local development only — change them in production.

## First-time / database reset

```sh
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

`CgaSeeder` loads the association facts from the 2026 annual report: settings,
patrons, executive committee, committee members, the 2026 seminar series and the
milestone timeline.

## Project layout

```
app/Http/Controllers        public controllers
app/Http/Controllers/Admin  admin panel controllers
app/Models                  Eloquent models (bilingual `_my` / `_en` columns)
resources/views/public      public pages (about, committee, seminars, news,
                            gallery, membership, contact, annual report, pages)
resources/views/admin       admin pages
resources/views/layouts     public + admin layouts
lang/my, lang/en            UI strings (Burmese / English)
database/seeders            association content from the 2026 annual report
config/cga.php              CPD links, admin login, locales
storage/app/public/reports  annual report PDF downloads
```

## Content published from the 2026 annual report

- **Annual report** — `/annual-report` and `/annual-report/2026`, with the PDF
  download (also managed under *Admin → Annual reports*).
- **Pages** — history, objectives, key achievements, governance and finance,
  plans for 2027 (also managed under *Admin → Pages*).
- **News** — the AGM, the Auditor General's 90th anniversary record, the MIEGA
  donation, the 2026 seminar series and the annual report presentation.
- **Committee, patrons, seminars, milestones and organisation facts** are loaded
  by `CgaSeeder`.

## Notes

- Every user-visible string is stored twice (`_my` and `_en`) and resolved with
  `HasTranslations`.
- Seminar listings link out to the separate CPD system (`CGA_CPD_URL`).
- Uploaded images are stored on the `public` disk (`storage/app/public`).
