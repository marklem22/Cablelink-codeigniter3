# Cablelink Admin UI Refactor Prompt

Read `AGENTS.md` first and follow the existing Cablelink CI3 architecture and Tailwind admin conventions.

## Goal

Perform a full **UI consistency, spacing, typography, pagination, and performance refactor across ALL modern Cablelink admin pages**.

The admin already uses Tailwind CSS and Local Heroicons, but the pages are visually inconsistent. Problems include inconsistent margins/padding, cards touching each other, inconsistent font hierarchy, inconsistent controls/buttons/tables, permanent add forms taking too much space, missing pagination, and pages rendering too many records at once.

The result should feel like **one professional enterprise CMS**, not separate CRUD screens.

## 1. Audit first

Inspect:

```text
application/views/modern_admin/
application/controllers/Modern_admin.php
application/models/Modern_admin_model.php
application/config/routes.php
assets/modern/admin/
```

Also inspect shared templates/partials and the Tailwind setup.

Identify:
- all admin pages
- shared layouts
- duplicated CSS/classes
- inline styles
- inconsistent page containers
- inconsistent forms, cards, tables, typography, buttons, and spacing
- pages loading large datasets without server-side pagination

Do not modify the public Cablelink website.

## 2. Create one shared admin design system

Standardize:
- page layout
- typography
- cards
- buttons
- inputs
- selects/dropdowns
- textareas
- checkboxes/toggles
- tables
- badges
- search/filter toolbars
- modals/drawers
- empty/loading states
- pagination
- responsive behavior

Do not style each page independently.

Prefer reusable CI3 partials and shared Tailwind component classes.

## 3. Page spacing and layout

Every admin page should follow:

```text
Admin shell
├── Sidebar
├── Topbar
└── Main
    ├── Page header
    ├── Toolbar / filters when needed
    └── Content
```

Use consistent content padding:

```text
Mobile:  px-4 py-5
Tablet:  px-6 py-6
Desktop: px-6/8 py-6/8
```

Use consistent section spacing such as:

```text
space-y-6
gap-6
```

Cards must never touch each other. Every grid/list must have an explicit consistent gap.

Avoid arbitrary values such as `mt-[17px]` or `p-[23px]` unless truly necessary.

Use sensible content widths. Forms should not stretch unnecessarily across very wide screens.

## 4. Typography

Establish one hierarchy:

```text
Eyebrow/context:
text-xs uppercase tracking-wide font-semibold

Page title:
text-2xl lg:text-3xl font-semibold/bold

Section title:
text-lg font-semibold

Card title:
text-sm/base font-semibold

Body:
text-sm

Form label:
text-sm font-medium

Helper text:
text-xs text-slate-500

Table header:
text-xs font-semibold

Table body:
text-sm
```

Apply it consistently to every admin page.

## 5. Cards

Use one card pattern, for example:

```text
bg-white
border border-slate-200
rounded-xl
shadow-sm
p-4 sm:p-5 lg:p-6
```

Use consistent gaps between cards, normally `gap-4`, `gap-5`, or `gap-6`.

## 6. Forms and dropdowns

Standardize:
- input height
- border radius
- padding
- border colors
- focus states
- placeholder styling
- disabled state
- validation/error state
- helper text spacing

Normal controls should generally use `h-10` or `h-11`.

Use:

```text
Label
Control
Helper/error text
```

with consistent spacing.

Standardize selects/dropdowns and use Local Heroicons for chevrons where appropriate while preserving keyboard accessibility.

Convert internal values like:

```text
basic495
```

to UI labels like:

```text
Basic 495
```

without changing stored DB values.

## 7. Buttons and icons

Standardize:

```text
Primary
Secondary
Ghost
Danger
Icon-only
```

Keep consistent heights, padding, radius, typography, and Heroicon sizes.

Do not mix icon systems.

Use Local Heroicons throughout.

## 8. Page headers

Every admin page should use the same structure:

```text
CABLELINK WEBSITE CMS
Page Title
Short description

                                [+ Add ...]
```

Do not keep permanent create forms on the left unless there is a strong usability reason.

Prefer **Add** buttons that open a shared modal or right-side drawer.

## 9. CRUD/list-page pattern

Use this pattern:

```text
Page header
↓
Search / filters / primary action
↓
Records
↓
Pagination
```

For Add/Edit:
- use shared modal or right drawer
- larger forms should use a drawer
- mobile drawers should use most/all viewport width

## 10. Tables

Create one shared table style.

Standardize:
- header typography
- row padding
- borders
- hover state
- badges
- action placement
- pagination

Do not render giant tables with hundreds of rows.

On mobile use horizontal scrolling instead of crushing columns:

```text
overflow-x-auto
```

## 11. Status badges

Use one badge system for values like:

```text
Active
Hidden
Live
Draft
Featured
New
Expired
Available
Limited areas
```

Keep badge size, padding, radius, and semantic color behavior consistent.

## 12. Pagination on all large collections

Audit all admin record pages, including:

- Applications
- Inquiries / Leads
- Channels
- Channel categories
- Promotions
- Carousel
- TVCs
- Advisories
- FAQ
- Offices
- Careers
- Service Areas
- Plans
- Cable TV packages
- Payment Partners
- Troubleshooting

If a dataset can grow significantly, it must use pagination.

Small guaranteed datasets may remain unpaginated.

## 13. Server-side pagination required

Do NOT fetch all records and paginate only in JavaScript.

Use database/controller-level pagination:

```php
$this->db->limit($limit, $offset);
```

or equivalent `LIMIT/OFFSET`.

Use an efficient count query when required.

Default page size should normally be 10 or 20.

Where appropriate offer:

```text
10
25
50
```

Preserve query state through pagination:

```text
/admin/channels?page=3&search=hbo&type=basic495&per_page=25
```

Changing page must not reset filters or search.

## 14. Shared pagination UI

Create one reusable pagination pattern:

```text
Showing 21–40 of 169 records

‹ Previous   1  2  3 ... 9   Next ›

20 / page ▼
```

Use the same component throughout the admin.

## 15. Performance / lazy loading

Optimize for low-end computers.

### Database records
Use server-side pagination. Never render hundreds/thousands of unnecessary DOM rows/cards.

### Images
Use:

```html
loading="lazy"
decoding="async"
```

for non-critical images.

Do not lazy-load tiny UI icons.

### TVCs/videos
Do not automatically load or autoplay large videos in admin lists.
Use lightweight poster/thumbnail previews and load the video only when requested.

### JavaScript
Avoid:
- huge client-side arrays
- unnecessary observers/listeners
- heavy frontend frameworks

Prefer lightweight vanilla JS.

### Search
If live search is used, debounce requests approximately 250–400ms.
Traditional submit-based search is also acceptable.

### Queries
Avoid:
- loading all rows and filtering in PHP
- N+1 queries
- selecting unused large fields
- unnecessary repeated count queries

## 16. No infinite scroll for CRUD tables

Do not use infinite scrolling for primary admin tables.

Use traditional pagination for predictable admin navigation.

Lazy loading is mainly for media/resource optimization.

## 17. Loading and empty states

For async actions, provide subtle states such as:
- spinner
- skeleton
- disabled submit button
- `Saving...`

Prevent duplicate form submission while processing.

Use consistent empty states, e.g.:

```text
No service areas found
Try changing your filters or add a service area.

[+ Add service area]
```

## 18. Responsive behavior

Mobile:
- smaller page padding
- stacked page-header actions
- stacked filters where needed
- single-column cards
- horizontally scrollable tables
- full-width/near-full-width drawers
- comfortable tap targets

Desktop:
- consistent breathing room
- responsive grids
- no unnecessary giant empty areas

## 19. Sidebar/topbar

Preserve:
- navy sidebar
- collapsible desktop sidebar
- mobile drawer
- Local Heroicons

Ensure every page accounts correctly for sidebar width.

Topbar height and layout should remain consistent on every route.

## 20. Tailwind maintainability

Audit and reduce inconsistent inline styles and duplicated admin CSS where safe.

Do not remove styles needed by the public website.

For repeated patterns, shared Tailwind component classes are acceptable, for example:

```css
.admin-card
.admin-input
.admin-select
.admin-btn-primary
.admin-btn-secondary
.admin-table
.admin-badge
```

Use `@apply` only if compatible with the project's installed Tailwind version.

Do not over-abstract one-off layouts.

## 21. Backend safety

Preserve:
- CodeIgniter 3 controllers/models
- existing routes
- database fields
- CRUD behavior
- uploads
- authentication
- application references
- existing data

Only change backend code where needed for:
- server-side pagination
- filtering/search
- counts
- query efficiency

Do not rename DB fields for UI convenience.

## 22. Production safety

This task is LOCAL DEVELOPMENT ONLY.

Do not upload anything to:

```text
/opt/lampp/cablelinkwebsite/
```

Do not modify production credentials/configuration.

## 23. Validation

After implementation:

1. Build Tailwind successfully.
2. Run PHP syntax checks on changed PHP files.
3. Verify all modern admin routes.
4. Verify consistent page padding and section gaps.
5. Verify typography hierarchy.
6. Verify card spacing.
7. Verify form controls and dropdowns.
8. Verify button/icon consistency.
9. Verify shared table design.
10. Verify large datasets use server-side pagination.
11. Verify pagination preserves filters/search.
12. Verify non-critical images are lazy-loaded.
13. Verify pages do not render excessive DOM records.
14. Verify responsive/mobile layouts.
15. Verify public frontend styles were not affected.
16. Verify existing CRUD routes/actions still work.

## Deliverable

When complete, report:

### Design system
List standardized typography, spacing, cards, controls, buttons, tables, badges, and pagination.

### Pages updated
List every admin page changed.

### Pagination
List pages using server-side pagination and their default page sizes.

### Performance
Explain query/render/media optimizations.

### Shared components
List shared CI3 partials/components created.

### Backend changes
List exact controller/model changes related to pagination, filters, search, counts, or performance.

### Files changed
List exact paths.

### Validation
Report only checks actually executed.

Do not claim something passed unless it was actually tested.

## Required implementation order

```text
Audit
↓
Design tokens / shared Tailwind rules
↓
Admin shell
↓
Shared form/card/table/button components
↓
Shared pagination
↓
Individual admin pages
↓
Performance optimization
↓
Validation
```

**Start with a complete audit of all `modern_admin` pages. Standardize the shared design system first, then refactor individual pages. Do not style pages independently and do not deploy to production.**
