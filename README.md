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
