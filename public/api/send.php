<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

header('Content-Type: application/json; charset=utf-8');

function fail(string $message, int $status = 400): never {
    http_response_code($status);
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}
function envv(string $key): string {
    $value = getenv($key);
    return $value === false ? '' : trim($value);
}
function validEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Method not allowed.', 405);

$subject = trim((string)($_POST['subject'] ?? ''));
$body = trim((string)($_POST['body'] ?? ''));
$mode = (string)($_POST['mode'] ?? 'selected');
if ($subject === '' || $body === '') fail('Subject and message are required.');
if (!in_array($mode, ['selected', 'bulk'], true)) fail('Invalid recipient mode.');

$recipients = [];
if ($mode === 'selected') {
    $recipients = preg_split('/[\s,;]+/', trim((string)($_POST['emails'] ?? ''))) ?: [];
} else {
    if (!isset($_FILES['recipient_file']) || $_FILES['recipient_file']['error'] !== UPLOAD_ERR_OK) fail('Please select a recipient CSV or TXT file.');
    if ($_FILES['recipient_file']['size'] > 5 * 1024 * 1024) fail('Recipient file is too large.');
    $tmp = $_FILES['recipient_file']['tmp_name'];
    $ext = strtolower(pathinfo($_FILES['recipient_file']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['csv', 'txt'], true)) fail('Only CSV and TXT recipient files are supported.');
    $content = file_get_contents($tmp);
    if ($content === false) fail('Unable to read recipient file.');
    if ($ext === 'csv') {
        $lines = preg_split('/\r\n|\r|\n/', $content) ?: [];
        foreach ($lines as $line) {
            foreach (str_getcsv($line) as $cell) {
                if (validEmail(trim($cell))) $recipients[] = trim($cell);
            }
        }
    } else {
        $recipients = preg_split('/[\s,;]+/', trim($content)) ?: [];
    }
}
$recipients = array_values(array_unique(array_filter(array_map('trim', $recipients), 'validEmail')));
if (!$recipients) fail('No valid recipient email addresses were found.');
if (count($recipients) > 500) fail('A maximum of 500 recipients is allowed per send request.');

$host = envv('SMTP_HOST');
$user = envv('SMTP_USERNAME');
$pass = envv('SMTP_PASSWORD');
$from = envv('SMTP_FROM_EMAIL');
if ($host === '' || $user === '' || $pass === '' || $from === '') fail('SMTP configuration is incomplete on the server.', 500);

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = $host;
$mail->SMTPAuth = true;
$mail->Username = $user;
$mail->Password = $pass;
$mail->Port = (int)(envv('SMTP_PORT') ?: '587');
$enc = strtolower(envv('SMTP_ENCRYPTION'));
if ($enc === 'ssl') $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
else $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->CharSet = 'UTF-8';
$mail->setFrom($from, trim((string)($_POST['from_name'] ?? '')) ?: envv('SMTP_FROM_NAME') ?: 'Mail-Loader Pro');
$replyTo = trim((string)($_POST['reply_to'] ?? ''));
if ($replyTo !== '') {
    if (!validEmail($replyTo)) fail('Reply-to address is invalid.');
    $mail->addReplyTo($replyTo);
}
$mail->Subject = $subject;
$mail->isHTML(true);
$mail->Body = nl2br(htmlspecialchars($body, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
$mail->AltBody = $body;

$attachmentCount = 0;
if (!empty($_FILES['attachments']['name']) && is_array($_FILES['attachments']['name'])) {
    foreach ($_FILES['attachments']['name'] as $i => $name) {
        if ($_FILES['attachments']['error'][$i] !== UPLOAD_ERR_OK) fail('One of the attachments could not be uploaded.');
        if ($_FILES['attachments']['size'][$i] > 10 * 1024 * 1024) fail('Each attachment must be 10 MB or less.');
        $mail->addAttachment($_FILES['attachments']['tmp_name'][$i], basename($name));
        $attachmentCount++;
    }
}

$sent = 0; $failed = 0; $errors = [];
foreach ($recipients as $recipient) {
    try {
        $mail->clearAddresses();
        $mail->addAddress($recipient);
        $mail->send();
        $sent++;
    } catch (Exception $e) {
        $failed++;
        if (count($errors) < 10) $errors[] = $recipient . ': ' . $mail->ErrorInfo;
    }
}

if ($sent === 0) fail('No emails were delivered. ' . ($errors[0] ?? 'Check SMTP settings.'), 502);

$message = sprintf('%d email%s sent successfully', $sent, $sent === 1 ? '' : 's');
if ($failed > 0) $message .= sprintf('; %d failed.', $failed);
if ($attachmentCount > 0) $message .= sprintf(' %d attachment%s included.', $attachmentCount, $attachmentCount === 1 ? '' : 's');

echo json_encode([
    'success' => true,
    'message' => $message,
    'sent' => $sent,
    'failed' => $failed,
    'errors' => $errors
]);
