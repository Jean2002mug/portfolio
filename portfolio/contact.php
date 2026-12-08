<?php
// Session cookie is HttpOnly and only transmitted over HTTPS on the live site.
if (session_status() !== PHP_SESSION_ACTIVE) {
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'secure' => $https,
        'httponly' => true, 'samesite' => 'Lax',
    ]);
    session_start();
}
header('Cache-Control: no-store');

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if (!isset($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}

$name = '';
$email = '';
$message = '';
$success = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['sent'] ?? '') === '1' && !empty($_SESSION['contact_success'])) {
    $success = true;
    unset($_SESSION['contact_success']);
}

require_once __DIR__ . '/includes/mail-config.php';
$smtp = portfolioMailConfig();
$host = $smtp['SMTP_HOST'];
$user = $smtp['SMTP_USERNAME'];
$pass = $smtp['SMTP_PASSWORD'];
$from = $smtp['SMTP_FROM'];
$port = (int) $smtp['SMTP_PORT'];
$autoload = __DIR__ . '/vendor/autoload.php';
$mailReady = $host && $user && $pass && $from && is_file($autoload);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));
    $website = trim((string) ($_POST['website'] ?? ''));
    $token = (string) ($_POST['csrf'] ?? '');

    if (!hash_equals($_SESSION['contact_csrf'], $token)) {
        $error = 'Your session expired. Refresh the page and try again.';
    } elseif ($website !== '') {
        // Hidden field is a spam trap. Do not send these messages.
        $success = true;
    } elseif (!preg_match('/\A[^\r\n]{1,100}\z/u', $name)
        || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254
        || !preg_match('/\A.{1,4000}\z/su', $message)) {
        $error = 'Please enter a valid name, email address, and message (up to 4,000 characters).';
    } elseif (time() - (int) ($_SESSION['last_contact_sent'] ?? 0) < 60) {
        $error = 'Please wait one minute before sending another message.';
    } else {
        if (!$mailReady) {
            error_log('Portfolio email unavailable: SMTP settings or PHPMailer not installed.');
            $error = 'The contact form is not configured yet. Please try again later.';
        } else {
            require_once $autoload;
            try {
                $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = $host;
                $mail->SMTPAuth = true;
                $mail->Username = $user;
                $mail->Password = $pass;
                $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = $port;
                $mail->CharSet = 'UTF-8';
                $mail->setFrom($from, 'Portfolio Contact Form');
                $mail->addAddress('michelmugabe09@gmail.com');
                $mail->addReplyTo($email, $name);
                $mail->Subject = 'New portfolio message from ' . $name;
                $mail->Body = "From: {$name}\nEmail: {$email}\n\n{$message}";
                $mail->send();
                $_SESSION['last_contact_sent'] = time();
                $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
                $name = $email = $message = '';
                $_SESSION['contact_success'] = true;
                header('Location: contact.php?sent=1', true, 303);
                exit;
            } catch (Throwable $exception) {
                error_log('Portfolio email delivery failed: ' . $exception->getMessage());
                $error = 'Delivery failed. Your message is still here. You can retry or reach me on LinkedIn.';
            }
        }
    }
}

$title = 'Contact';
$description = 'Contact Jean Michel Mugabe about a software development role or a project.';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="wrap">
  <header class="page-intro"><p class="kicker"><span></span>Correspondence</p><h1>Get in touch<span class="period">.</span></h1><p>For software development roles, project questions, or a conversation about my work.</p></header>
  <div class="tool-layout">
    <section aria-labelledby="message-title"><h2 id="message-title">Send a message</h2>
      <?php if ($success): ?><p class="notice" role="status">Thank you. Your message has been received.</p>
      <?php elseif ($error !== ''): ?><p class="notice error" role="alert"><?= escapeHtml($error) ?></p><?php endif; ?>
      <?php if ($mailReady): ?>
      <form action="contact.php" method="post">
        <input type="hidden" name="csrf" value="<?= escapeHtml($_SESSION['contact_csrf']) ?>">
        <div class="honeypot" aria-hidden="true"><label for="website">Leave this field empty</label><input id="website" name="website" autocomplete="off" tabindex="-1"></div>
        <div class="field-pair"><label>Your name<input type="text" name="name" maxlength="100" autocomplete="name" required value="<?= escapeHtml($name) ?>"></label>
        <label>Email address<input type="email" name="email" maxlength="254" autocomplete="email" required value="<?= escapeHtml($email) ?>"></label></div>
        <label class="field-label" for="message">Message</label><textarea id="message" name="message" rows="6" maxlength="4000" required><?= escapeHtml($message) ?></textarea>
        <button class="button" type="submit">Send message</button>
      </form>
      <?php else: ?><p>The contact form is currently unavailable. You can <a class="line-link" href="https://www.linkedin.com/in/jean-mugabe-403383257">message me on LinkedIn</a>.</p><?php endif; ?>
    </section>
    <aside><h2>Profiles</h2><p><a class="line-link" href="https://www.linkedin.com/in/jean-mugabe-403383257">LinkedIn</a></p><p><a class="line-link" href="https://github.com/Jean2002mug">GitHub</a></p></aside>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
