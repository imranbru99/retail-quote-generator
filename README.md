# Mapleworks

Mapleworks keeps Retail Quote Generator on one screen so a retail team in London can see jobs, stock, and cash together.

![Dashboard of Mapleworks](docs/screenshots/dashboard.svg)

Retail Quote Generator is the retail desk Mapleworks runs in London, United Kingdom. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GBP. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Mapleworks
- Admin at `/admin` with a dashboard that counts every book in GBP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `MAPL-0059`
- Three roles: owner, lead, and floor
- Sample rows that name Mapleworks and are not the rows of another app
- Chat on the public site
- United Kingdom profile: GBP, VAT 20%, timezone Europe/London, locale en_GB, address 159 High Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Mapleworks uses Retail Quote Generator to keep the day's work in London: the main record, the people who pay, the money in GBP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `MAPL-0059`

This copy is seeded for United Kingdom (GBP, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Mapleworks only.

## Books

### Retail Quote Generator

Table `b0059_record`.

- **Quote number** (`quote_no`, string)
- **Prospect** (`prospect_name`, string)
- **Valid until** (`valid_until`, date)
- **Quote state** (`quote_state`, select)
- **Follow up** (`follow_up_on`, date)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Retail Quote Generator record 1 · Elena Costa Mapleworks · Mapleworks · 1161.00
- Retail Quote Generator record 2 · Jonas Moreau Mapleworks · Mapleworks · 1185.00
- Retail Quote Generator record 3 · Ines Costa Mapleworks · Mapleworks · 1209.00
- Retail Quote Generator record 4 · Hugo Moreau Mapleworks · Mapleworks · 1233.00

### Accounts · Retail Quote Generator

Table `b0059_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **City** (`city_name`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Retail Quote Generator party 1 · Greta Costa Mapleworks · Mapleworks · 1172.00
- Retail Quote Generator party 2 · Luca Moreau Mapleworks · Mapleworks · 1196.00
- Retail Quote Generator party 3 · Freya Costa Mapleworks · Mapleworks · 1220.00
- Retail Quote Generator party 4 · Mateo Moreau Mapleworks · Mapleworks · 1244.00

### Money · Mapleworks

Table `b0059_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Retail Quote Generator cash 1 · Clara Costa Mapleworks · Mapleworks · 1183.00
- Retail Quote Generator cash 2 · Soren Moreau Mapleworks · Mapleworks · 1207.00
- Retail Quote Generator cash 3 · Petra Costa Mapleworks · Mapleworks · 1231.00
- Retail Quote Generator cash 4 · Nolan Moreau Mapleworks · Mapleworks · 1255.00

### Crew · London

Table `b0059_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Retail Quote Generator crew 1 · Elena Costa Mapleworks · Mapleworks · 1194.00
- Retail Quote Generator crew 2 · Jonas Moreau Mapleworks · Mapleworks · 1218.00
- Retail Quote Generator crew 3 · Ines Costa Mapleworks · Mapleworks · 1242.00
- Retail Quote Generator crew 4 · Hugo Moreau Mapleworks · Mapleworks · 1266.00

### Suppliers · Retail Quote Generator

Table `b0059_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Retail Quote Generator supply 1 · Greta Costa Mapleworks · Mapleworks · 1205.00
- Retail Quote Generator supply 2 · Luca Moreau Mapleworks · Mapleworks · 1229.00
- Retail Quote Generator supply 3 · Freya Costa Mapleworks · Mapleworks · 1253.00
- Retail Quote Generator supply 4 · Mateo Moreau Mapleworks · Mapleworks · 1277.00

### Diary · Mapleworks

Table `b0059_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Retail Quote Generator diary 1 · Clara Costa Mapleworks · Mapleworks · 1216.00
- Retail Quote Generator diary 2 · Soren Moreau Mapleworks · Mapleworks · 1240.00
- Retail Quote Generator diary 3 · Petra Costa Mapleworks · Mapleworks · 1264.00
- Retail Quote Generator diary 4 · Nolan Moreau Mapleworks · Mapleworks · 1288.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Mapleworks Owner | admin@example.com | password | Every book, settings, and users |
| Elena Costa Mapleworks | manager@retail-quote-generator.test | password | Money, crew, and suppliers |
| Jonas Moreau Mapleworks | staff@retail-quote-generator.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Quote Generator**. The first sample already there is “Retail Quote Generator record 1 · Elena Costa Mapleworks · Mapleworks”.
3. The lead checks **Money · Mapleworks** and marks what was paid.
4. Crew changes go on **Crew · London**. Supplier changes go on **Suppliers · Retail Quote Generator**.
5. The day closes with a line on **Diary · Mapleworks**.
6. Settings is where the owner changes the logo, the United Kingdom tax, or the GBP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Mapleworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Mapleworks uses it for the desk assistant: draft a reply, summarize **Diary · Mapleworks**, or turn a retail note into a customer message in the language of United Kingdom.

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

Mapleworks uses it when a GBP document has to print in the script London actually uses. An invoice prefix `MAPL-0059`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Quote Generator stay readable in the local script. A post, a knowledge article, or a record title from **Retail Quote Generator** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Mapleworks in London
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in GBP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United Kingdom and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

