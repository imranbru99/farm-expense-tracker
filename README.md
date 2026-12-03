# Lumenpost

For agriculture in Manila, Lumenpost uses Farm Expense Tracker instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Lumenpost](docs/screenshots/dashboard.svg)

Farm Expense Tracker is the agriculture desk Lumenpost runs in Manila, Philippines. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PHP. Tax is seeded as VAT at 12%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lumenpost
- Admin at `/admin` with a dashboard that counts every book in PHP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LUME-0504`
- Three roles: owner, lead, and floor
- Sample rows that name Lumenpost and are not the rows of another app
- Chat on the public site
- Philippines profile: PHP, VAT 12%, timezone Asia/Manila, locale en_PH, address 604 Ayala Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lumenpost uses Farm Expense Tracker to keep the day's work in Manila: the main record, the people who pay, the money in PHP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LUME-0504`

This copy is seeded for Philippines (PHP, VAT 12%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lumenpost only.

## Books

### Farm Expense Tracker

Table `b0504_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Irrigated** (`irrigated`, bool)
- **Channel** (`channel_name`, string)
- **Handler** (`handler_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Farm Expense Tracker record 1 · Hana Chen Lumenpost · Lumenpost · 4816.00
- Farm Expense Tracker record 2 · Kenji Wong Lumenpost · Lumenpost · 4840.00
- Farm Expense Tracker record 3 · Mei Chen Lumenpost · Lumenpost · 64.00
- Farm Expense Tracker record 4 · Sora Wong Lumenpost · Lumenpost · 88.00

### Accounts · Farm Expense Tracker

Table `b0504_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Quantity** (`quantity_count`, int)
- **Amount** (`money_amount`, decimal)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Farm Expense Tracker party 1 · Minh Chen Lumenpost · Lumenpost · 4827.00
- Farm Expense Tracker party 2 · Aya Wong Lumenpost · Lumenpost · 51.00
- Farm Expense Tracker party 3 · Wei Chen Lumenpost · Lumenpost · 75.00
- Farm Expense Tracker party 4 · Haruto Wong Lumenpost · Lumenpost · 99.00

### Money · Lumenpost

Table `b0504_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Farm Expense Tracker cash 1 · Linh Chen Lumenpost · Lumenpost · 4838.00
- Farm Expense Tracker cash 2 · Jiwoo Wong Lumenpost · Lumenpost · 62.00
- Farm Expense Tracker cash 3 · An Chen Lumenpost · Lumenpost · 86.00
- Farm Expense Tracker cash 4 · Riku Wong Lumenpost · Lumenpost · 110.00

### Crew · Manila

Table `b0504_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Farm Expense Tracker crew 1 · Hana Chen Lumenpost · Lumenpost · 49.00
- Farm Expense Tracker crew 2 · Kenji Wong Lumenpost · Lumenpost · 73.00
- Farm Expense Tracker crew 3 · Mei Chen Lumenpost · Lumenpost · 97.00
- Farm Expense Tracker crew 4 · Sora Wong Lumenpost · Lumenpost · 121.00

### Suppliers · Farm Expense Tracker

Table `b0504_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Farm Expense Tracker supply 1 · Minh Chen Lumenpost · Lumenpost · 60.00
- Farm Expense Tracker supply 2 · Aya Wong Lumenpost · Lumenpost · 84.00
- Farm Expense Tracker supply 3 · Wei Chen Lumenpost · Lumenpost · 108.00
- Farm Expense Tracker supply 4 · Haruto Wong Lumenpost · Lumenpost · 132.00

### Diary · Lumenpost

Table `b0504_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Farm Expense Tracker diary 1 · Linh Chen Lumenpost · Lumenpost · 71.00
- Farm Expense Tracker diary 2 · Jiwoo Wong Lumenpost · Lumenpost · 95.00
- Farm Expense Tracker diary 3 · An Chen Lumenpost · Lumenpost · 119.00
- Farm Expense Tracker diary 4 · Riku Wong Lumenpost · Lumenpost · 143.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lumenpost Owner | admin@example.com | password | Every book, settings, and users |
| Hana Chen Lumenpost | manager@farm-expense-tracker.test | password | Money, crew, and suppliers |
| Kenji Wong Lumenpost | staff@farm-expense-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Farm Expense Tracker**. The first sample already there is “Farm Expense Tracker record 1 · Hana Chen Lumenpost · Lumenpost”.
3. The lead checks **Money · Lumenpost** and marks what was paid.
4. Crew changes go on **Crew · Manila**. Supplier changes go on **Suppliers · Farm Expense Tracker**.
5. The day closes with a line on **Diary · Lumenpost**.
6. Settings is where the owner changes the logo, the Philippines tax, or the PHP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lumenpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lumenpost uses it for the desk assistant: draft a reply, summarize **Diary · Lumenpost**, or turn a agriculture note into a customer message in the language of Philippines.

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

Lumenpost uses it when a PHP document has to print in the script Manila actually uses. An invoice prefix `LUME-0504`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Farm Expense Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Farm Expense Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lumenpost in Manila
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in PHP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Philippines and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

