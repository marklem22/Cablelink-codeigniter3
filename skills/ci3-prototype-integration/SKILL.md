---
name: ci3-prototype-integration
description: >
  Integrate an updated static HTML/CSS/JS website prototype into an existing
  CodeIgniter 3 project while preserving the existing backend, database,
  routes, CMS logic, uploads, and production-sensitive configuration.
  Use this skill whenever a newer frontend prototype must be applied to the
  existing Cablelink CI3 website.
---

# CI3 Prototype Integration Skill

## Purpose

Use this skill to apply a newer HTML/CSS/JS website prototype to an existing
CodeIgniter 3 application without rebuilding the project from scratch.

The current CI3 repository is always the authoritative backend baseline.

The prototype is a frontend/design source only.

The goal is to:

- preserve working CI3 controllers and models
- preserve existing database integrations
- preserve CMS-managed content
- update views, assets, CSS, and JavaScript
- map static prototype content into dynamic CI3 data
- preserve forms and backend actions
- return only the files that actually changed
- avoid breaking production-specific configuration

---

# Required Inputs

Before beginning, identify all available inputs.

Typical inputs:

1. Current CodeIgniter 3 project
2. Updated HTML prototype
3. Updated assets
4. Current database or database dump
5. CMS requirements or client notes
6. Existing implementation notes, if available

Do not ask the user to resend something that is already present and usable.

If a required input is missing and the task cannot be completed safely without it,
state exactly what is missing.

---

# Core Rule

## Inspect before editing

Never assume the current CI3 project matches a previous version or previous
conversation.

Before changing anything:

1. inspect the current repository
2. inspect the relevant prototype files
3. compare current CI3 implementation against the new prototype
4. identify exact differences
5. inspect related database tables
6. inspect related controllers/models
7. inspect existing asset paths
8. only then modify files

Do not rebuild the application from scratch.

---

# Project Architecture

The Cablelink project is an existing CodeIgniter 3 application.

Primary modern frontend:

`application/views/modern/`

Primary modern admin:

`application/views/modern_admin/`

Important controllers commonly include:

`application/controllers/Modern.php`

`application/controllers/Modern_admin.php`

`application/controllers/Apply_Now.php`

Important models commonly include:

`application/models/Modern_content_model.php`

`application/models/Modern_admin_model.php`

`application/models/Subscribe_model.php`

Treat the actual current repository as authoritative if file names differ.

---

# Prototype Comparison Workflow

When a new prototype is supplied:

## Step 1 — Inventory prototype pages

List all HTML pages in the prototype.

Example:

- home
- services
- plans
- internet plans
- apply
- promos
- payment
- faq
- advisories
- careers
- channels
- offices
- contact
- about
- privacy
- terms
- troubleshooting

Do not assume every prototype page changed.

---

## Step 2 — Compare against current CI3 views

Map each prototype HTML page to the corresponding CI3 view.

Example:

`index.html`
→ `application/views/modern/pages/home.php`

`cablelink_promos.html`
→ `application/views/modern/pages/promos.php`

Compare:

- content
- headings
- text
- cards
- sections
- ordering
- buttons
- URLs
- images
- classes
- responsive structure
- JavaScript behavior
- modals
- forms

Only modify files whose implementation differs.

---

## Step 3 — Compare assets

Compare prototype assets against the current CI3 assets.

Common locations:

`assets/modern/`

`assets/img/`

`assets/img/tvc/`

`assets/img/promo/`

`assets/img/carousel/`

Do not duplicate unchanged assets.

Do not include large TVC MP4 files in generated patches unless explicitly required.

Existing TVCs should normally remain under:

`assets/img/tvc/`

---

# CI3 Conversion Rules

Static prototype URLs must not remain as `.html` links.

Convert internal links to CodeIgniter URLs.

Use:

```php
site_url('plans')