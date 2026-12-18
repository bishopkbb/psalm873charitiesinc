<?php
/**
 * mail-handler.php — Unified Form Processor
 * Psalm 873 Charities Inc.
 *
 * Handles: Contact, Donate, Volunteer, Partner, Newsletter forms.
 * Expects a POST request — always returns a JSON response.
 *
 * Uses PHPMailer from the PHPMailer-master folder (manual installation).
 * Assumed folder structure at site root:
 *   PHPMailer-master/
 *     src/
 *       Exception.php
 *       PHPMailer.php
 *       SMTP.php
 *
 * @version 3.0 — Fixed: require before use, variable scope, timestamp format,
 *                        reply-to scope guards, output buffering for safety.
 */

/* ─────────────────────────────────────────────────────────────────────────────
   OUTPUT BUFFER — catches any stray whitespace/warnings before JSON is sent
───────────────────────────────────────────────────────────────────────────── */
ob_start();

/* ─────────────────────────────────────────────────────────────────────────────
   LOAD PHPMAILER — require MUST come before use declarations
───────────────────────────────────────────────────────────────────────────── */
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/* ─────────────────────────────────────────────────────────────────────────────
   RESPONSE HELPER
   ob_clean() ensures no buffered output contaminates the JSON.
───────────────────────────────────────────────────────────────────────────── */
function respond(bool $success, string $message, int $httpCode = 200): void
{
    ob_clean();
    http_response_code($httpCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

/* ─────────────────────────────────────────────────────────────────────────────
   GUARD — only accept POST
───────────────────────────────────────────────────────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request method.', 405);
}

/* ─────────────────────────────────────────────────────────────────────────────
   SANITISER
───────────────────────────────────────────────────────────────────────────── */
function clean(string $value): string
{
    return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
}

/* ─────────────────────────────────────────────────────────────────────────────
   SMTP CONFIGURATION
   cPanel mailbox: host = mail.<yourdomain>, port 465 (SSL). Password comes from mail-config.php.
───────────────────────────────────────────────────────────────────────────── */
define('SMTP_HOST',      'mail.psalm873charitiesinc.org');
define('SMTP_PORT',      465);
define('SMTP_SECURE',    PHPMailer::ENCRYPTION_SMTPS);   // Port 465 requires SSL/SMTPS, not STARTTLS
define('SMTP_USER',      'info@psalm873charitiesinc.org');
/* The mailbox password is NOT stored in this file. It lives in mail-config.php,
   which is kept out of GitHub. The loader looks next to this file first, then one
   folder above it (outside public_html), which is the safest place. */
$p873Cfg = [];
foreach ([__DIR__ . '/mail-config.php', dirname(__DIR__) . '/mail-config.php'] as $p873File) {
    if (is_file($p873File)) { $p873Cfg = require $p873File; break; }
}
$p873Pass = (is_array($p873Cfg) && isset($p873Cfg['smtp_pass'])) ? (string) $p873Cfg['smtp_pass'] : '';
define('SMTP_PASS',      $p873Pass);
define('MAIL_FROM',      'info@psalm873charitiesinc.org');
define('MAIL_FROM_NAME', 'Psalm 873 Charities Inc.');
define('MAIL_TO',        'info@psalm873charitiesinc.org');

/* ─────────────────────────────────────────────────────────────────────────────
   IDENTIFY FORM TYPE
───────────────────────────────────────────────────────────────────────────── */
$formType = clean($_POST['form_type'] ?? '');

/* ─────────────────────────────────────────────────────────────────────────────
   INITIALISE shared variables — prevents undefined-variable notices
   which can corrupt output before headers are sent.
───────────────────────────────────────────────────────────────────────────── */
$subject   = '';
$htmlBody  = '';
$errors    = [];
$email     = '';
$replyName = 'Sender';

/* ─────────────────────────────────────────────────────────────────────────────
   FORM-SPECIFIC VALIDATION & EMAIL BODY BUILDER
───────────────────────────────────────────────────────────────────────────── */

// ── 1. CONTACT FORM ──────────────────────────────────────────────────────────
if ($formType === 'Contact Page') {

    $name      = clean($_POST['name']      ?? '');
    $email     = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL) ?: '';
    $phone     = clean($_POST['phone']     ?? '');
    $programme = clean($_POST['programme'] ?? '');
    $message   = clean($_POST['message']   ?? '');

    if (empty($name))      $errors[] = 'Your name is required.';
    if (empty($email))     $errors[] = 'A valid email address is required.';
    if (empty($programme)) $errors[] = 'Please select a programme.';
    if (empty($message))   $errors[] = 'A message is required.';

    if (empty($errors)) {
        $replyName = $name;
        $subject   = "Contact Form — {$programme} Inquiry from {$name}";
        $htmlBody  = buildRow('Name',      $name)
                   . buildRow('Email',     "<a href='mailto:{$email}'>{$email}</a>")
                   . buildRow('Phone',     $phone ?: '—')
                   . buildRow('Programme', $programme)
                   . buildRow('Message',   nl2br($message));
    }

// ── 2. VOLUNTEER APPLICATION ──────────────────────────────────────────────────
} elseif ($formType === 'Volunteer Application') {

    $fullName     = clean($_POST['full_name']    ?? '');
    $email        = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL) ?: '';
    $phone        = clean($_POST['phone']         ?? '');
    $availability = clean($_POST['availability']  ?? '');
    $roleInterest = clean($_POST['role_interest'] ?? '');
    $skills       = clean($_POST['skills']        ?? '');
    $message      = clean($_POST['message']       ?? '');

    if (empty($fullName))     $errors[] = 'Full name is required.';
    if (empty($email))        $errors[] = 'A valid email address is required.';
    if (empty($availability)) $errors[] = 'Please select your availability.';
    if (empty($roleInterest)) $errors[] = 'Please select an area of interest.';
    if (empty($message))      $errors[] = 'Please tell us why you want to serve.';

    if (empty($errors)) {
        $replyName = $fullName;
        $subject   = "Volunteer Application — {$fullName}";
        $htmlBody  = buildRow('Full Name',              $fullName)
                   . buildRow('Email',                  "<a href='mailto:{$email}'>{$email}</a>")
                   . buildRow('Phone',                  $phone ?: '—')
                   . buildRow('Availability',           $availability)
                   . buildRow('Area of Interest',       $roleInterest)
                   . buildRow('Skills / Experience',    $skills ?: '—')
                   . buildRow('Why They Want to Serve', nl2br($message));
    }

// ── 3. DONATION INQUIRY ───────────────────────────────────────────────────────
} elseif ($formType === 'Donation Inquiry') {

    $donorName = clean($_POST['name']      ?? '');
    $email     = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL) ?: '';
    $amount    = clean($_POST['amount']    ?? '');
    $frequency = clean($_POST['frequency'] ?? '');
    $program   = clean($_POST['program']   ?? '');

    if (empty($donorName)) $errors[] = 'Full name is required.';
    if (empty($email))     $errors[] = 'A valid email address is required.';
    if (empty($amount))    $errors[] = 'Please enter a donation amount.';

    if (empty($errors)) {
        $replyName = $donorName;
        $subject   = "Donation Inquiry — {$frequency} gift of \${$amount} from {$donorName}";
        $htmlBody  = buildRow('Name',      $donorName)
                   . buildRow('Email',     "<a href='mailto:{$email}'>{$email}</a>")
                   . buildRow('Amount',    '$' . $amount)
                   . buildRow('Frequency', $frequency)
                   . buildRow('Program',   $program ?: 'Where Most Needed');
    }

// ── 4. PARTNERSHIP INQUIRY ────────────────────────────────────────────────────
} elseif ($formType === 'Partnership Inquiry') {

    $orgName         = clean($_POST['org_name']         ?? '');
    $contactName     = clean($_POST['contact_name']     ?? '');
    $email           = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL) ?: '';
    $phone           = clean($_POST['phone']            ?? '');
    $partnershipType = clean($_POST['partnership_type'] ?? '');
    $website         = clean($_POST['website']          ?? '');
    $message         = clean($_POST['message']          ?? '');

    if (empty($orgName))     $errors[] = 'Organization name is required.';
    if (empty($contactName)) $errors[] = 'Contact person name is required.';
    if (empty($email))       $errors[] = 'A valid email address is required.';

    if (empty($errors)) {
        $replyName = $contactName;
        $subject   = "Partnership Inquiry — {$partnershipType} from {$orgName}";
        $htmlBody  = buildRow('Organization',     $orgName)
                   . buildRow('Contact Person',   $contactName)
                   . buildRow('Email',            "<a href='mailto:{$email}'>{$email}</a>")
                   . buildRow('Phone',            $phone ?: '—')
                   . buildRow('Partnership Type', $partnershipType ?: '—')
                   . buildRow('Website',          $website ? "<a href='{$website}'>{$website}</a>" : '—')
                   . buildRow('Message',          nl2br($message) ?: '—');
    }

// ── 5. NEWSLETTER SUBSCRIPTION ───────────────────────────────────────────────
} elseif ($formType === 'Newsletter') {

    $email  = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL) ?: '';
    $source = clean($_POST['source'] ?? 'Footer');

    if (empty($email)) $errors[] = 'Please enter a valid email address.';

    if (empty($errors)) {
        $replyName = 'Newsletter Subscriber';
        $subject   = "Newsletter Subscription — {$email}";
        $htmlBody  = buildRow('Email',  "<a href='mailto:{$email}'>{$email}</a>")
                   . buildRow('Source', $source);
    }

} else {
    respond(false, 'Unrecognised form type.', 400);
}

/* ─────────────────────────────────────────────────────────────────────────────
   VALIDATION FAILED
───────────────────────────────────────────────────────────────────────────── */
if (!empty($errors)) {
    respond(false, implode(' ', $errors), 422);
}

/* ─────────────────────────────────────────────────────────────────────────────
   BUILD FULL HTML EMAIL
───────────────────────────────────────────────────────────────────────────── */
$fullHtml = buildEmailWrapper($subject, $htmlBody, $formType);

/* ─────────────────────────────────────────────────────────────────────────────
   CONFIG GUARD — if the mailbox password was never set, fail clearly and kindly
   instead of hammering the mail server with a login that cannot work.
───────────────────────────────────────────────────────────────────────────── */
if (SMTP_PASS === '' || SMTP_PASS === 'PASTE_NEW_MAILBOX_PASSWORD_HERE') {
    error_log('[Psalm873 Mail Error] mail-config.php is missing or the password is not set.');
    respond(false, 'Sorry, we could not send your message right now. Please try again later or email us directly at info@psalm873charitiesinc.org.', 500);
}

/* ─────────────────────────────────────────────────────────────────────────────
   SEND VIA PHPMAILER
───────────────────────────────────────────────────────────────────────────── */
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Port       = SMTP_PORT;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
    $mail->addAddress(MAIL_TO, 'Psalm 873 Charities Inc.');

    if (!empty($email)) {
        $mail->addReplyTo($email, $replyName);
    }

    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $fullHtml;
    $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $htmlBody));

    $mail->send();

    respond(true, getSuccessMessage($formType));

} catch (Exception $e) {
    // The real reason goes to the server error_log only, never to the visitor.
    error_log('[Psalm873 Mail Error] ' . $mail->ErrorInfo);
    respond(false, 'Sorry, we could not send your message right now. Please try again later or email us directly at info@psalm873charitiesinc.org.', 500);
}

/* ─────────────────────────────────────────────────────────────────────────────
   HELPER FUNCTIONS
───────────────────────────────────────────────────────────────────────────── */

function buildRow(string $label, string $value): string
{
    return "
    <tr>
        <td style='padding:10px 16px;background:#f5f5f5;font-weight:600;color:#1a2e4a;
                   width:35%;border-bottom:1px solid #e0e0e0;font-family:Arial,sans-serif;
                   font-size:14px;vertical-align:top;'>{$label}</td>
        <td style='padding:10px 16px;color:#333333;border-bottom:1px solid #e0e0e0;
                   font-family:Arial,sans-serif;font-size:14px;vertical-align:top;'>{$value}</td>
    </tr>";
}

function buildEmailWrapper(string $subject, string $rows, string $formType): string
{
    $year     = date('Y');
    $received = date('D, d M Y \a\t H:i:s T');

    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body style="margin:0;padding:0;background:#f0f2f5;font-family:Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f2f5;padding:30px 0;">
    <tr><td align="center">
      <table width="600" cellpadding="0" cellspacing="0"
             style="background:#ffffff;border-radius:8px;overflow:hidden;
                    box-shadow:0 2px 12px rgba(0,0,0,.10);max-width:600px;width:100%;">

        <!-- Header -->
        <tr>
          <td style="background:#1a2e4a;padding:24px 32px;text-align:center;">
            <p style="margin:0;font-size:12px;color:#aab4c4;letter-spacing:2px;
                      text-transform:uppercase;font-family:Arial,sans-serif;">
              Psalm 873 Charities Inc.
            </p>
            <h1 style="margin:8px 0 0;font-size:19px;color:#ffffff;
                       font-family:Arial,sans-serif;font-weight:600;line-height:1.4;">
              New Submission: {$formType}
            </h1>
          </td>
        </tr>

        <!-- Meta row -->
        <tr>
          <td style="padding:14px 32px;background:#eaf0fb;border-bottom:2px solid #d0daea;">
            <p style="margin:0;font-size:13px;color:#1a2e4a;font-family:Arial,sans-serif;">
              <strong>Received:</strong> {$received}
            </p>
          </td>
        </tr>

        <!-- Data rows -->
        <tr>
          <td style="padding:24px 32px;">
            <table width="100%" cellpadding="0" cellspacing="0"
                   style="border-radius:6px;overflow:hidden;border:1px solid #e0e0e0;">
              {$rows}
            </table>
          </td>
        </tr>

        <!-- Footer -->
        <tr>
          <td style="padding:20px 32px;background:#f5f7fa;border-top:1px solid #e0e0e0;
                     text-align:center;font-size:12px;color:#888888;font-family:Arial,sans-serif;">
            &copy; {$year} Psalm 873 Charities Inc. &mdash; 26790 E Arbor Dr, Aurora CO 80016
          </td>
        </tr>

      </table>
    </td></tr>
  </table>
</body>
</html>
HTML;
}

function getSuccessMessage(string $formType): string
{
    return match ($formType) {
        'Contact Page'          => 'Thank you! Your message has been received. We will get back to you shortly.',
        'Volunteer Application' => 'Thank you for applying! Our volunteer coordinator will review your application and reach out soon.',
        'Donation Inquiry'      => 'Thank you for your generous support. You will receive the account details in your email shortly to complete your donation.',
        'Partnership Inquiry'   => 'Thank you for reaching out! Our leadership team will review your inquiry and contact you shortly.',
        'Newsletter'            => 'You are subscribed! Thank you for staying connected with us.',
        default                 => 'Your submission has been received. Thank you!',
    };
}