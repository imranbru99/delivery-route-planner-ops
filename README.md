# Lumenline

Penang is where Lumenline put Delivery Route Planner. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Lumenline](docs/screenshots/dashboard.svg)

Delivery Route Planner is the transport desk Lumenline runs in Penang, Malaysia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MYR. Tax is seeded as SST at 8%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lumenline
- Admin at `/admin` with a dashboard that counts every book in MYR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LUME-0454`
- Three roles: owner, lead, and floor
- Sample rows that name Lumenline and are not the rows of another app
- Chat on the public site
- Malaysia profile: MYR, SST 8%, timezone Asia/Kuala_Lumpur, locale en_MY, address 554 George Town
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lumenline uses Delivery Route Planner to keep the day's work in Penang: the main record, the people who pay, the money in MYR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, SST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LUME-0454`

This copy is seeded for Malaysia (MYR, SST 8%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lumenline only.

## Books

### Delivery Route Planner

Table `b0454_record`.

- **Stop** (`stop_name`, string)
- **Route** (`route_code`, string)
- **Sequence** (`stop_seq`, int)
- **Trip cost** (`trip_cost`, decimal)
- **Departed** (`departed_at`, datetime)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Delivery Route Planner record 1 · Hana Chen Lumenline · Lumenline · 3866.00
- Delivery Route Planner record 2 · Kenji Wong Lumenline · Lumenline · 3890.00
- Delivery Route Planner record 3 · Mei Chen Lumenline · Lumenline · 3914.00
- Delivery Route Planner record 4 · Sora Wong Lumenline · Lumenline · 3938.00

### Accounts · Delivery Route Planner

Table `b0454_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Reference** (`reference_code`, string)
- **Owner** (`owner_name`, string)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Delivery Route Planner party 1 · Minh Chen Lumenline · Lumenline · 3877.00
- Delivery Route Planner party 2 · Aya Wong Lumenline · Lumenline · 3901.00
- Delivery Route Planner party 3 · Wei Chen Lumenline · Lumenline · 3925.00
- Delivery Route Planner party 4 · Haruto Wong Lumenline · Lumenline · 3949.00

### Money · Lumenline

Table `b0454_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Delivery Route Planner cash 1 · Linh Chen Lumenline · Lumenline · 3888.00
- Delivery Route Planner cash 2 · Jiwoo Wong Lumenline · Lumenline · 3912.00
- Delivery Route Planner cash 3 · An Chen Lumenline · Lumenline · 3936.00
- Delivery Route Planner cash 4 · Riku Wong Lumenline · Lumenline · 3960.00

### Crew · Penang

Table `b0454_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)

Sample rows already loaded:

- Delivery Route Planner crew 1 · Hana Chen Lumenline · Lumenline · 3899.00
- Delivery Route Planner crew 2 · Kenji Wong Lumenline · Lumenline · 3923.00
- Delivery Route Planner crew 3 · Mei Chen Lumenline · Lumenline · 3947.00
- Delivery Route Planner crew 4 · Sora Wong Lumenline · Lumenline · 3971.00

### Suppliers · Delivery Route Planner

Table `b0454_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Delivery Route Planner supply 1 · Minh Chen Lumenline · Lumenline · 3910.00
- Delivery Route Planner supply 2 · Aya Wong Lumenline · Lumenline · 3934.00
- Delivery Route Planner supply 3 · Wei Chen Lumenline · Lumenline · 3958.00
- Delivery Route Planner supply 4 · Haruto Wong Lumenline · Lumenline · 3982.00

### Diary · Lumenline

Table `b0454_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Delivery Route Planner diary 1 · Linh Chen Lumenline · Lumenline · 3921.00
- Delivery Route Planner diary 2 · Jiwoo Wong Lumenline · Lumenline · 3945.00
- Delivery Route Planner diary 3 · An Chen Lumenline · Lumenline · 3969.00
- Delivery Route Planner diary 4 · Riku Wong Lumenline · Lumenline · 3993.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lumenline Owner | admin@example.com | password | Every book, settings, and users |
| Hana Chen Lumenline | manager@delivery-route-planner-ops.test | password | Money, crew, and suppliers |
| Kenji Wong Lumenline | staff@delivery-route-planner-ops.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Delivery Route Planner**. The first sample already there is “Delivery Route Planner record 1 · Hana Chen Lumenline · Lumenline”.
3. The lead checks **Money · Lumenline** and marks what was paid.
4. Crew changes go on **Crew · Penang**. Supplier changes go on **Suppliers · Delivery Route Planner**.
5. The day closes with a line on **Diary · Lumenline**.
6. Settings is where the owner changes the logo, the Malaysia tax, or the MYR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lumenline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lumenline uses it for the desk assistant: draft a reply, summarize **Diary · Lumenline**, or turn a transport note into a customer message in the language of Malaysia.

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

Lumenline uses it when a MYR document has to print in the script Penang actually uses. An invoice prefix `LUME-0454`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Delivery Route Planner stay readable in the local script. A post, a knowledge article, or a record title from **Delivery Route Planner** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lumenline in Penang
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in MYR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Malaysia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

