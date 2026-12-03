# Stonehall

Addis Ababa is where Stonehall put Driving School. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Stonehall](docs/screenshots/dashboard.svg)

Driving School is the local business desk Stonehall runs in Addis Ababa, Ethiopia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ETB. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Stonehall
- Admin at `/admin` with a dashboard that counts every book in ETB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `STON-0862`
- Three roles: owner, lead, and floor
- Sample rows that name Stonehall and are not the rows of another app
- Chat on the public site
- Ethiopia profile: ETB, VAT 15%, timezone Africa/Addis_Ababa, locale en_ET, address 962 Bole Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Stonehall uses Driving School to keep the day's work in Addis Ababa: the main record, the people who pay, the money in ETB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `STON-0862`

This copy is seeded for Ethiopia (ETB, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Stonehall only.

## Books

### Driving School

Table `b0862_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Finished** (`finished`, bool)
- **Desk note** (`desk_note`, text)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Driving School record 1 · Amara Mensah Stonehall · Stonehall · 2018.00
- Driving School record 2 · Chika Nkrumah Stonehall · Stonehall · 2042.00
- Driving School record 3 · Kwame Mensah Stonehall · Stonehall · 2066.00
- Driving School record 4 · Amina Nkrumah Stonehall · Stonehall · 2090.00

### Accounts · Driving School

Table `b0862_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Window start** (`window_start`, datetime)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Driving School party 1 · Jelani Mensah Stonehall · Stonehall · 2029.00
- Driving School party 2 · Zuri Nkrumah Stonehall · Stonehall · 2053.00
- Driving School party 3 · Kofi Mensah Stonehall · Stonehall · 2077.00
- Driving School party 4 · Ayo Nkrumah Stonehall · Stonehall · 2101.00

### Money · Stonehall

Table `b0862_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Approved** (`approved_flag`, bool)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Driving School cash 1 · Imani Mensah Stonehall · Stonehall · 2040.00
- Driving School cash 2 · Thabo Nkrumah Stonehall · Stonehall · 2064.00
- Driving School cash 3 · Nia Mensah Stonehall · Stonehall · 2088.00
- Driving School cash 4 · Sefu Nkrumah Stonehall · Stonehall · 2112.00

### Crew · Addis Ababa

Table `b0862_crew`.

- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Driving School crew 1 · Amara Mensah Stonehall · Stonehall · 2051.00
- Driving School crew 2 · Chika Nkrumah Stonehall · Stonehall · 2075.00
- Driving School crew 3 · Kwame Mensah Stonehall · Stonehall · 2099.00
- Driving School crew 4 · Amina Nkrumah Stonehall · Stonehall · 2123.00

### Suppliers · Driving School

Table `b0862_supply`.

- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Driving School supply 1 · Jelani Mensah Stonehall · Stonehall · 2062.00
- Driving School supply 2 · Zuri Nkrumah Stonehall · Stonehall · 2086.00
- Driving School supply 3 · Kofi Mensah Stonehall · Stonehall · 2110.00
- Driving School supply 4 · Ayo Nkrumah Stonehall · Stonehall · 2134.00

### Diary · Stonehall

Table `b0862_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Driving School diary 1 · Imani Mensah Stonehall · Stonehall · 2073.00
- Driving School diary 2 · Thabo Nkrumah Stonehall · Stonehall · 2097.00
- Driving School diary 3 · Nia Mensah Stonehall · Stonehall · 2121.00
- Driving School diary 4 · Sefu Nkrumah Stonehall · Stonehall · 2145.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Stonehall Owner | admin@example.com | password | Every book, settings, and users |
| Amara Mensah Stonehall | manager@driving-school-ops.test | password | Money, crew, and suppliers |
| Chika Nkrumah Stonehall | staff@driving-school-ops.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Driving School**. The first sample already there is “Driving School record 1 · Amara Mensah Stonehall · Stonehall”.
3. The lead checks **Money · Stonehall** and marks what was paid.
4. Crew changes go on **Crew · Addis Ababa**. Supplier changes go on **Suppliers · Driving School**.
5. The day closes with a line on **Diary · Stonehall**.
6. Settings is where the owner changes the logo, the Ethiopia tax, or the ETB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Stonehall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Stonehall uses it for the desk assistant: draft a reply, summarize **Diary · Stonehall**, or turn a local business note into a customer message in the language of Ethiopia.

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

Stonehall uses it when a ETB document has to print in the script Addis Ababa actually uses. An invoice prefix `STON-0862`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Driving School stay readable in the local script. A post, a knowledge article, or a record title from **Driving School** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Stonehall in Addis Ababa
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in ETB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ethiopia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

