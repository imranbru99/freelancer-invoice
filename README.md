# Yarrowgate

In Austin, Yarrowgate runs Freelancer Invoice as the daily book of the office, from the first quote to the paid invoice.

![Dashboard of Yarrowgate](docs/screenshots/dashboard.svg)

Freelancer Invoice is the professional services desk Yarrowgate runs in Austin, United States. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in USD. Tax is seeded as Sales tax at 8.25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Yarrowgate
- Admin at `/admin` with a dashboard that counts every book in USD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `YARR-0650`
- Three roles: owner, lead, and floor
- Sample rows that name Yarrowgate and are not the rows of another app
- Chat on the public site
- United States profile: USD, Sales tax 8.25%, timezone America/Chicago, locale en_US, address 750 Congress Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Yarrowgate uses Freelancer Invoice to keep the day's work in Austin: the main record, the people who pay, the money in USD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Sales tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `YARR-0650`

This copy is seeded for United States (USD, Sales tax 8.25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Yarrowgate only.

## Books

### Freelancer Invoice

Table `b0650_record`.

- **Invoice number** (`invoice_no`, string)
- **Bill to** (`bill_to`, string)
- **Tax** (`tax_amount`, decimal)
- **Opened** (`opened_on`, date)
- **Priority** (`priority_band`, select)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Freelancer Invoice record 1 · Mateo Cunha Yarrowgate · Yarrowgate · 2790.00
- Freelancer Invoice record 2 · Sofia Duarte Yarrowgate · Yarrowgate · 2814.00
- Freelancer Invoice record 3 · Camila Cunha Yarrowgate · Yarrowgate · 2838.00
- Freelancer Invoice record 4 · Andre Duarte Yarrowgate · Yarrowgate · 2862.00

### Accounts · Freelancer Invoice

Table `b0650_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Opened** (`opened_on`, date)
- **Handler** (`handler_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Freelancer Invoice party 1 · Lucia Cunha Yarrowgate · Yarrowgate · 2801.00
- Freelancer Invoice party 2 · Diego Duarte Yarrowgate · Yarrowgate · 2825.00
- Freelancer Invoice party 3 · Valentina Cunha Yarrowgate · Yarrowgate · 2849.00
- Freelancer Invoice party 4 · Noah Duarte Yarrowgate · Yarrowgate · 2873.00

### Money · Yarrowgate

Table `b0650_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Freelancer Invoice cash 1 · Isabella Cunha Yarrowgate · Yarrowgate · 2812.00
- Freelancer Invoice cash 2 · Leo Duarte Yarrowgate · Yarrowgate · 2836.00
- Freelancer Invoice cash 3 · Maya Cunha Yarrowgate · Yarrowgate · 2860.00
- Freelancer Invoice cash 4 · Owen Duarte Yarrowgate · Yarrowgate · 2884.00

### Crew · Austin

Table `b0650_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Freelancer Invoice crew 1 · Mateo Cunha Yarrowgate · Yarrowgate · 2823.00
- Freelancer Invoice crew 2 · Sofia Duarte Yarrowgate · Yarrowgate · 2847.00
- Freelancer Invoice crew 3 · Camila Cunha Yarrowgate · Yarrowgate · 2871.00
- Freelancer Invoice crew 4 · Andre Duarte Yarrowgate · Yarrowgate · 2895.00

### Suppliers · Freelancer Invoice

Table `b0650_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Freelancer Invoice supply 1 · Lucia Cunha Yarrowgate · Yarrowgate · 2834.00
- Freelancer Invoice supply 2 · Diego Duarte Yarrowgate · Yarrowgate · 2858.00
- Freelancer Invoice supply 3 · Valentina Cunha Yarrowgate · Yarrowgate · 2882.00
- Freelancer Invoice supply 4 · Noah Duarte Yarrowgate · Yarrowgate · 2906.00

### Diary · Yarrowgate

Table `b0650_diary`.

- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Freelancer Invoice diary 1 · Isabella Cunha Yarrowgate · Yarrowgate · 2845.00
- Freelancer Invoice diary 2 · Leo Duarte Yarrowgate · Yarrowgate · 2869.00
- Freelancer Invoice diary 3 · Maya Cunha Yarrowgate · Yarrowgate · 2893.00
- Freelancer Invoice diary 4 · Owen Duarte Yarrowgate · Yarrowgate · 2917.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Yarrowgate Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Cunha Yarrowgate | manager@freelancer-invoice.test | password | Money, crew, and suppliers |
| Sofia Duarte Yarrowgate | staff@freelancer-invoice.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Freelancer Invoice**. The first sample already there is “Freelancer Invoice record 1 · Mateo Cunha Yarrowgate · Yarrowgate”.
3. The lead checks **Money · Yarrowgate** and marks what was paid.
4. Crew changes go on **Crew · Austin**. Supplier changes go on **Suppliers · Freelancer Invoice**.
5. The day closes with a line on **Diary · Yarrowgate**.
6. Settings is where the owner changes the logo, the United States tax, or the USD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Yarrowgate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Yarrowgate uses it for the desk assistant: draft a reply, summarize **Diary · Yarrowgate**, or turn a professional services note into a customer message in the language of United States.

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

Yarrowgate uses it when a USD document has to print in the script Austin actually uses. An invoice prefix `YARR-0650`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Freelancer Invoice stay readable in the local script. A post, a knowledge article, or a record title from **Freelancer Invoice** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Yarrowgate in Austin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in USD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United States and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

