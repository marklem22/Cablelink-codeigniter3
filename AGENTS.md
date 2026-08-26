# Cablelink CI3 Project Instructions

## Project
- Existing CodeIgniter 3 application.
- Do not rebuild from scratch.
- Treat the current repository as authoritative.
- Modern frontend lives in `application/views/modern/`.
- Modern admin lives in `application/views/modern_admin/`.

## Database
Database: `cablelinkwebsite`

Reuse existing tables whenever possible.

Mappings:
- Carousel → `carousel`
- Promos → `promo`, `promomechanics`
- TVCs → `tvc`
- Offices → `offices`
- FAQ → `faq`, `faq_answers`
- Advisories → `advisory`, `advisory_text`
- Careers → `careers`, `jobdescription`
- Channels → `channelcategory`, `channels`
- Troubleshooting → `troubleshoot`
- Applications → `application_2`

Do not create duplicate CMS tables if an appropriate existing table already exists.

## Apply Now
- Use `application_2`.
- Application reference format: `WEB-YYYYMMDD-#####`.
- Do not generate Cablelink subscriber account numbers.
- Valid ID and Proof of Billing are customer uploads.
- Validate file type, MIME, size, and generate safe filenames.

## TVCs
- Existing videos are in `assets/img/tvc/`.
- Do not duplicate or move large MP4 files unnecessarily.

## URLs
Use CI3 `site_url()` and `base_url()`.
Do not restore static `.html` links.

## Admin
Use one consistent modern admin.
Do not redirect to old admin pages when a modern editor exists.

## Development
Before editing:
1. Inspect relevant controller/model/view.
2. Inspect database schema/migration if applicable.
3. Preserve existing behavior.
4. Make the smallest correct change.

After editing:
1. Run PHP syntax checks.
2. Verify affected routes.
3. Verify database queries.
4. Check referenced CSS/JS/assets exist.

## Production
Production path:
`/opt/lampp/cablelinkwebsite/`

Never deploy unless explicitly requested.

Before deployment:
- Backup production source.
- Backup production database.
- Upload only changed files.
- Preserve production `application/config/database.php`.
- Preserve uploads, sessions, and TVC files.
- Run migrations deliberately.

## Secrets
Never commit or copy into the repo:
- `Website Credentials.ini`
- AnyDesk credentials
- SSH passwords
- Production DB credentials