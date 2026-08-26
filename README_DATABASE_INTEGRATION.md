# Cablelink CI3 — Existing Database Integration

This patch keeps the existing Cablelink database as the source of truth. It does not create duplicate CMS/content tables.

## Install

1. Back up the current project and database.
2. Extract the patch over the existing Cablelink CodeIgniter 3 project and replace matching files.
3. In phpMyAdmin, run `database/2026-08-24_add_application_ref_no.sql` against the existing `cablelinkwebsite` database. The script is safe to rerun and only adds the Application Reference column/index if missing.
4. Log out of `/cadmin` and log back in once so the modern `/admin` session is established.
5. Test the public pages and admin pages listed below.

## Public pages now using existing database content

- Homepage Carousel → `carousel`
- Homepage Promos + `/promos` → `promo` + `promomechanics`
- Homepage TVCs → `tvc`
- `/offices` → `offices`
- `/faq` → `faq` + `faq_answers`
- `/advisories` → `advisory` + `advisory_text`
- `/careers` → `careers` + `jobdescription`
- `/channels` → `channelcategory` + `channels`
- `/troubleshooting` → `troubleshoot`
- Cable TV portion of `/plans` → `packages` + `channelcategory` + `channels` + `cabletv`
- Bundle channel counts on `/plans` and `/internet-plans` → `channelcategory` + `channels`
- Apply Now submission → existing `application_2`

## Application Reference Number

Only one schema field is added:

`application_2.application_ref_no VARCHAR(30)`

New submissions generate a website tracking reference after the existing database insert, using the inserted database ID as the incremental component:

`WEB-YYYYMMDD-#####`

Example: application ID 164 on 2026-08-24 → `WEB-20260824-00164`.

This is NOT the official Cablelink subscriber account number. The website does not generate subscriber account numbers.

## Admin

Modern admin entry: `/admin` (authentication still begins at `/cadmin`).

Modern admin pages included:

- `/admin/carousel`
- `/admin/promos`
- `/admin/tvc`
- `/admin/offices`
- `/admin/careers`
- `/admin/troubleshooting`
- `/admin/applications`
- `/admin/catalog`

Existing legacy database editors are kept for content they already manage correctly:

- Advisories → `/cadvisory`
- FAQ → `/cfaq`
- Channels → `/cchannel`
- Cable TV flyers → `/ccabletv`
- Troubleshooting legacy editor → `/ctroubleshoot`

Both old and modern editors point to the same existing database; there is no duplicate content store.

## Important catalog limitation in the current database

The existing `packages` table only stores `package_name` and `service_type`. It contains legacy package rows such as `basic495`, `basicplus`, `1mbps`, `1.5mbps`, `2.0mbps`, and `3.0mbps`. It has no columns for the current modern Internet plan monthly price, speed, technology/family, features, ordering, or publication state.

Therefore this patch does NOT invent a new Internet-plan schema and does NOT replace the current Supercharged/Turbocharged speed-price matrices with old 1–3 Mbps records. Cable TV plan/channel data and channel counts are database-backed; the current modern Internet speed-price tiers remain frontend-defined until Cablelink approves a proper catalog table.

## Existing media paths reused

- Carousel → `assets/img/carousel/`
- Promos → `assets/img/promo/`
- TVCs → `assets/img/tvc/`
- Advisories → `assets/img/advisory/`
- Cable TV flyers → `assets/img/cabletv/`
- Troubleshooting images/PDFs → `assets/pdf/`

## Suggested QA

1. `/` — carousel, promos, TVCs
2. `/promos`
3. `/offices`
4. `/faq`
5. `/advisories`
6. `/careers`
7. `/channels`
8. `/troubleshooting`
9. `/plans`
10. `/internet-plans`
11. `/apply` — submit a test and confirm `application_2.application_ref_no`
12. `/admin` and each admin module
