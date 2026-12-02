# Fieldlane

For retail in Mexico City, Fieldlane uses Store Dashboard instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Fieldlane](docs/screenshots/dashboard.svg)

Store Dashboard is the retail desk Fieldlane runs in Mexico City, Mexico. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MXN. Tax is seeded as IVA at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fieldlane
- Admin at `/admin` with a dashboard that counts every book in MXN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FIEL-0008`
- Three roles: owner, lead, and floor
- Sample rows that name Fieldlane and are not the rows of another app
- Chat on the public site
- Mexico profile: MXN, IVA 16%, timezone America/Mexico_City, locale es_MX, address 108 Avenida Reforma
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fieldlane uses Store Dashboard to keep the day's work in Mexico City: the main record, the people who pay, the money in MXN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FIEL-0008`

This copy is seeded for Mexico (MXN, IVA 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fieldlane only.

## Books

### Store Dashboard

Table `b0008_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **On hand** (`on_hand`, int)
- **Owner** (`owner_name`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Store Dashboard record 1 · Mateo Fernandes · Fieldlane · 192.00
- Store Dashboard record 2 · Sofia Ibarra · Fieldlane · 216.00
- Store Dashboard record 3 · Camila Fernandes · Fieldlane · 240.00
- Store Dashboard record 4 · Andre Ibarra · Fieldlane · 264.00

### Accounts · Store Dashboard

Table `b0008_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Spend** (`lifetime_spend`, decimal)
- **Customer since** (`since_on`, date)
- **Channel** (`channel_name`, string)

Sample rows already loaded:

- Store Dashboard party 1 · Lucia Fernandes · Fieldlane · 203.00
- Store Dashboard party 2 · Diego Ibarra · Fieldlane · 227.00
- Store Dashboard party 3 · Valentina Fernandes · Fieldlane · 251.00
- Store Dashboard party 4 · Noah Ibarra · Fieldlane · 275.00

### Money · Fieldlane

Table `b0008_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Store Dashboard cash 1 · Isabella Fernandes · Fieldlane · 214.00
- Store Dashboard cash 2 · Leo Ibarra · Fieldlane · 238.00
- Store Dashboard cash 3 · Maya Fernandes · Fieldlane · 262.00
- Store Dashboard cash 4 · Owen Ibarra · Fieldlane · 286.00

### Crew · Mexico City

Table `b0008_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Store Dashboard crew 1 · Mateo Fernandes Fieldlane · Fieldlane · 225.00
- Store Dashboard crew 2 · Sofia Ibarra Fieldlane · Fieldlane · 249.00
- Store Dashboard crew 3 · Camila Fernandes Fieldlane · Fieldlane · 273.00
- Store Dashboard crew 4 · Andre Ibarra Fieldlane · Fieldlane · 297.00

### Suppliers · Store Dashboard

Table `b0008_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Store Dashboard supply 1 · Lucia Fernandes Fieldlane · Fieldlane · 236.00
- Store Dashboard supply 2 · Diego Ibarra Fieldlane · Fieldlane · 260.00
- Store Dashboard supply 3 · Valentina Fernandes Fieldlane · Fieldlane · 284.00
- Store Dashboard supply 4 · Noah Ibarra Fieldlane · Fieldlane · 308.00

### Diary · Fieldlane

Table `b0008_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Follow up** (`follow_up_on`, date)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Store Dashboard diary 1 · Isabella Fernandes Fieldlane · Fieldlane · 247.00
- Store Dashboard diary 2 · Leo Ibarra Fieldlane · Fieldlane · 271.00
- Store Dashboard diary 3 · Maya Fernandes Fieldlane · Fieldlane · 295.00
- Store Dashboard diary 4 · Owen Ibarra Fieldlane · Fieldlane · 319.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fieldlane Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Fernandes Fieldlane | manager@store-dashboard.test | password | Money, crew, and suppliers |
| Sofia Ibarra Fieldlane | staff@store-dashboard.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Store Dashboard**. The first sample already there is “Store Dashboard record 1 · Mateo Fernandes · Fieldlane”.
3. The lead checks **Money · Fieldlane** and marks what was paid.
4. Crew changes go on **Crew · Mexico City**. Supplier changes go on **Suppliers · Store Dashboard**.
5. The day closes with a line on **Diary · Fieldlane**.
6. Settings is where the owner changes the logo, the Mexico tax, or the MXN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fieldlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fieldlane uses it for the desk assistant: draft a reply, summarize **Diary · Fieldlane**, or turn a retail note into a customer message in the language of Mexico.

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

Fieldlane uses it when a MXN document has to print in the script Mexico City actually uses. An invoice prefix `FIEL-0008`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Store Dashboard stay readable in the local script. A post, a knowledge article, or a record title from **Store Dashboard** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fieldlane in Mexico City
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in MXN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Mexico and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

