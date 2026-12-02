# Mail-Loader Pro

Professional PHP + PHPMailer email delivery dashboard.

## Features
- Send to selected recipients
- Bulk recipient import from CSV/TXT
- HTML and plain-text email composition
- One or more attachments
- SMTP configuration through environment variables
- Delivery results per recipient
- Server-side validation and upload limits

## Setup

1. Install PHP dependencies:
   composer install

2. Copy `.env.example` to `.env` and configure your SMTP provider.

3. Point your web server document root at `public/`.

4. Ensure PHP can write to `storage/uploads/` if attachment handling requires local temporary storage.

Never commit SMTP passwords or API keys.

## Notes

Use this application only for recipients who have given appropriate permission to receive the messages. Bulk delivery should respect applicable anti-spam, privacy, and email-provider policies.

## Scheduled sending
Run scripts/process-scheduled.php from cron every minute. Set MAIL_LOADER_BASE_URL and CRON_TOKEN in the environment. The worker uses the protected cron header and processes scheduled campaigns.

## Production requirements
- Set ADMIN_USERNAME and a strong ADMIN_PASSWORD.
- Set APP_KEY to a long random secret.
- Use HTTPS.
- Protect the application behind your own domain and web-server security controls.
- Keep storage/ outside public web access where possible.
- Only send campaigns to recipients who have appropriate permission to receive them.
