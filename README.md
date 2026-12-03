# Driftfield

Driftfield in Busan: For professional services in Busan, Driftfield uses Professional Business Hub instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Driftfield](docs/screenshots/dashboard.svg)

Professional Business Hub is the professional services desk Driftfield runs in Busan, South Korea. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KRW. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Driftfield
- Admin at `/admin` with a dashboard that counts every book in KRW
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `DRIF-0680`
- Three roles: owner, lead, and floor
- Sample rows that name Driftfield and are not the rows of another app
- Chat on the public site
- South Korea profile: KRW, VAT 10%, timezone Asia/Seoul, locale ko_KR, address 780 Haeundae Beach Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Driftfield uses Professional Business Hub to keep the day's work in Busan: the main record, the people who pay, the money in KRW, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `DRIF-0680`

This copy is seeded for South Korea (KRW, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Driftfield only.

## Books

### Professional Business Hub

Table `b0680_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Owner** (`owner_name`, string)
- **Amount** (`money_amount`, decimal)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Professional Business Hub record 1 · Hana Pham Driftfield · Driftfield · 3360.00
- Professional Business Hub record 2 · Kenji Tan Driftfield · Driftfield · 3384.00
- Professional Business Hub record 3 · Mei Pham Driftfield · Driftfield · 3408.00
- Professional Business Hub record 4 · Sora Tan Driftfield · Driftfield · 3432.00

### Accounts · Professional Business Hub

Table `b0680_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Amount** (`money_amount`, decimal)
- **Handler** (`handler_name`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Professional Business Hub party 1 · Minh Pham Driftfield · Driftfield · 3371.00
- Professional Business Hub party 2 · Aya Tan Driftfield · Driftfield · 3395.00
- Professional Business Hub party 3 · Wei Pham Driftfield · Driftfield · 3419.00
- Professional Business Hub party 4 · Haruto Tan Driftfield · Driftfield · 3443.00

### Money · Driftfield

Table `b0680_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Professional Business Hub cash 1 · Linh Pham Driftfield · Driftfield · 3382.00
- Professional Business Hub cash 2 · Jiwoo Tan Driftfield · Driftfield · 3406.00
- Professional Business Hub cash 3 · An Pham Driftfield · Driftfield · 3430.00
- Professional Business Hub cash 4 · Riku Tan Driftfield · Driftfield · 3454.00

### Crew · Busan

Table `b0680_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Professional Business Hub crew 1 · Hana Pham Driftfield · Driftfield · 3393.00
- Professional Business Hub crew 2 · Kenji Tan Driftfield · Driftfield · 3417.00
- Professional Business Hub crew 3 · Mei Pham Driftfield · Driftfield · 3441.00
- Professional Business Hub crew 4 · Sora Tan Driftfield · Driftfield · 3465.00

### Suppliers · Professional Business Hub

Table `b0680_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Professional Business Hub supply 1 · Minh Pham Driftfield · Driftfield · 3404.00
- Professional Business Hub supply 2 · Aya Tan Driftfield · Driftfield · 3428.00
- Professional Business Hub supply 3 · Wei Pham Driftfield · Driftfield · 3452.00
- Professional Business Hub supply 4 · Haruto Tan Driftfield · Driftfield · 3476.00

### Diary · Driftfield

Table `b0680_diary`.

- **Owner** (`owner_name`, string)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Professional Business Hub diary 1 · Linh Pham Driftfield · Driftfield · 3415.00
- Professional Business Hub diary 2 · Jiwoo Tan Driftfield · Driftfield · 3439.00
- Professional Business Hub diary 3 · An Pham Driftfield · Driftfield · 3463.00
- Professional Business Hub diary 4 · Riku Tan Driftfield · Driftfield · 3487.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Driftfield Owner | admin@example.com | password | Every book, settings, and users |
| Hana Pham Driftfield | manager@professional-business-hub.test | password | Money, crew, and suppliers |
| Kenji Tan Driftfield | staff@professional-business-hub.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional Business Hub**. The first sample already there is “Professional Business Hub record 1 · Hana Pham Driftfield · Driftfield”.
3. The lead checks **Money · Driftfield** and marks what was paid.
4. Crew changes go on **Crew · Busan**. Supplier changes go on **Suppliers · Professional Business Hub**.
5. The day closes with a line on **Diary · Driftfield**.
6. Settings is where the owner changes the logo, the South Korea tax, or the KRW label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Driftfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Driftfield uses it for the desk assistant: draft a reply, summarize **Diary · Driftfield**, or turn a professional services note into a customer message in the language of South Korea.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Driftfield uses it when a KRW document has to print in the script Busan actually uses. An invoice prefix `DRIF-0680`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional Business Hub stay readable in the local script. A post, a knowledge article, or a record title from **Professional Business Hub** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Driftfield in Busan
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in KRW
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Korea and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

