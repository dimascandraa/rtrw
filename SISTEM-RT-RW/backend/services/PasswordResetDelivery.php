<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

class PasswordResetConfigurationException extends RuntimeException
{
}

function passwordResetConfiguration(string $channel): array
{
    $publicUrl = trim((string) (getenv('APP_PUBLIC_URL') ?: ''));
    $publicUrlParts = parse_url($publicUrl);
    if (!is_array($publicUrlParts)
        || ($publicUrlParts['scheme'] ?? '') !== 'https'
        || empty($publicUrlParts['host'])
        || isset($publicUrlParts['user'])
        || isset($publicUrlParts['pass'])
        || isset($publicUrlParts['query'])
        || isset($publicUrlParts['fragment'])
        || filter_var($publicUrl, FILTER_VALIDATE_URL) === false) {
        throw new PasswordResetConfigurationException('APP_PUBLIC_URL must be a public HTTPS URL without credentials.');
    }

    if ($channel === 'email') {
        $requiredSettings = [
            'SMTP_HOST' => getenv('SMTP_HOST'),
            'SMTP_PORT' => getenv('SMTP_PORT'),
            'SMTP_FROM_ADDRESS' => getenv('SMTP_FROM_ADDRESS'),
        ];
        foreach ($requiredSettings as $name => $value) {
            if (!is_string($value) || trim($value) === '') {
                throw new PasswordResetConfigurationException($name . ' must be configured for password reset email.');
            }
        }
        if (filter_var(getenv('SMTP_FROM_ADDRESS'), FILTER_VALIDATE_EMAIL) === false) {
            throw new PasswordResetConfigurationException('SMTP_FROM_ADDRESS must be a valid email address.');
        }
        $smtpPort = filter_var(getenv('SMTP_PORT'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 65535],
        ]);
        if ($smtpPort === false) {
            throw new PasswordResetConfigurationException('SMTP_PORT must be a valid TCP port.');
        }
        $encryption = strtolower(trim((string) (getenv('SMTP_ENCRYPTION') ?: 'tls')));
        if (!in_array($encryption, ['tls', 'ssl', 'none'], true)) {
            throw new PasswordResetConfigurationException('SMTP_ENCRYPTION must be tls, ssl, or none.');
        }
        $smtpUsername = trim((string) (getenv('SMTP_USERNAME') ?: ''));
        $smtpPassword = (string) (getenv('SMTP_PASSWORD') ?: '');
        if (($smtpUsername === '') !== ($smtpPassword === '')) {
            throw new PasswordResetConfigurationException('SMTP_USERNAME and SMTP_PASSWORD must both be configured or both be empty.');
        }
        if (!is_file(dirname(__DIR__) . '/vendor/autoload.php')) {
            throw new PasswordResetConfigurationException('Install backend Composer dependencies before sending reset email.');
        }
        return ['public_url' => $publicUrl];
    }

    $requiredSettings = [
        'WHATSAPP_ACCESS_TOKEN' => getenv('WHATSAPP_ACCESS_TOKEN'),
        'WHATSAPP_PHONE_NUMBER_ID' => getenv('WHATSAPP_PHONE_NUMBER_ID'),
        'WHATSAPP_TEMPLATE_NAME' => getenv('WHATSAPP_TEMPLATE_NAME'),
    ];
    foreach ($requiredSettings as $name => $value) {
        if (!is_string($value) || trim($value) === '') {
            throw new PasswordResetConfigurationException($name . ' must be configured for WhatsApp password reset.');
        }
    }
    $apiVersion = trim((string) (getenv('WHATSAPP_GRAPH_API_VERSION') ?: ''));
    if (!preg_match('/\Av[0-9]+\.[0-9]+\z/', $apiVersion)) {
        throw new PasswordResetConfigurationException('WHATSAPP_GRAPH_API_VERSION must use the format vNN.N.');
    }
    $countryCode = preg_replace('/\D+/', '', (string) (getenv('WHATSAPP_DEFAULT_COUNTRY_CODE') ?: '62'));
    if (!is_string($countryCode) || $countryCode === '') {
        throw new PasswordResetConfigurationException('WHATSAPP_DEFAULT_COUNTRY_CODE must contain digits.');
    }
    return ['public_url' => $publicUrl];
}

function sendPasswordResetLink(string $channel, string $destination, string $resetUrl): void
{
    if ($channel === 'email') {
        require_once dirname(__DIR__) . '/vendor/autoload.php';
        sendPasswordResetEmail($destination, $resetUrl);
        return;
    }
    sendPasswordResetWhatsApp($destination, $resetUrl);
}

function sendPasswordResetEmail(string $destination, string $resetUrl): void
{
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = trim((string) getenv('SMTP_HOST'));
    $mail->Port = (int) getenv('SMTP_PORT');
    $mail->Timeout = 10;
    $mail->getSMTPInstance()->Timelimit = 10;
    $mail->SMTPAuth = trim((string) (getenv('SMTP_USERNAME') ?: '')) !== '';
    if ($mail->SMTPAuth) {
        $mail->Username = (string) getenv('SMTP_USERNAME');
        $mail->Password = (string) getenv('SMTP_PASSWORD');
    }

    $encryption = strtolower(trim((string) (getenv('SMTP_ENCRYPTION') ?: 'tls')));
    if ($encryption === 'tls') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    } elseif ($encryption === 'ssl') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    }

    $mail->CharSet = PHPMailer::CHARSET_UTF8;
    $mail->setFrom(
        (string) getenv('SMTP_FROM_ADDRESS'),
        (string) (getenv('SMTP_FROM_NAME') ?: 'Sistem RT/RW')
    );
    $mail->addAddress($destination);
    $mail->isHTML(true);
    $mail->Subject = 'Tautan penggantian kata sandi';
    $escapedUrl = htmlspecialchars($resetUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $mail->Body = '<p>Gunakan tautan berikut untuk mengganti kata sandi akun RT/RW Anda.</p>'
        . '<p><a href="' . $escapedUrl . '">Ganti kata sandi</a></p>'
        . '<p>Tautan berlaku selama 30 menit dan hanya dapat digunakan sekali. '
        . 'Jika Anda tidak meminta penggantian kata sandi, abaikan email ini.</p>';
    $mail->AltBody = "Ganti kata sandi: {$resetUrl}\n"
        . "Tautan berlaku selama 30 menit dan hanya dapat digunakan sekali. "
        . "Jika Anda tidak meminta penggantian kata sandi, abaikan email ini.";
    $mail->send();
}

function sendPasswordResetWhatsApp(string $destination, string $resetUrl): void
{
    if (!function_exists('curl_init')) {
        throw new RuntimeException('PHP cURL extension is required for WhatsApp password reset.');
    }
    $phone = preg_replace('/\D+/', '', $destination);
    if (!is_string($phone) || $phone === '') {
        throw new RuntimeException('The registered phone number is not valid for WhatsApp delivery.');
    }
    if ($phone[0] === '0') {
        $countryCode = preg_replace('/\D+/', '', (string) (getenv('WHATSAPP_DEFAULT_COUNTRY_CODE') ?: '62'));
        $phone = $countryCode . substr($phone, 1);
    }
    if (strlen($phone) < 8 || strlen($phone) > 15) {
        throw new RuntimeException('The registered phone number is not valid for WhatsApp delivery.');
    }

    $apiVersion = trim((string) getenv('WHATSAPP_GRAPH_API_VERSION'));
    $phoneNumberId = rawurlencode(trim((string) getenv('WHATSAPP_PHONE_NUMBER_ID')));
    $url = 'https://graph.facebook.com/' . $apiVersion . '/' . $phoneNumberId . '/messages';
    $payload = json_encode([
        'messaging_product' => 'whatsapp',
        'to' => $phone,
        'type' => 'template',
        'template' => [
            'name' => trim((string) getenv('WHATSAPP_TEMPLATE_NAME')),
            'language' => ['code' => trim((string) (getenv('WHATSAPP_TEMPLATE_LANGUAGE') ?: 'id'))],
            'components' => [[
                'type' => 'body',
                'parameters' => [[
                    'type' => 'text',
                    'text' => $resetUrl,
                ]],
            ]],
        ],
    ], JSON_UNESCAPED_SLASHES);
    if (!is_string($payload)) {
        throw new RuntimeException('Unable to prepare the WhatsApp reset message.');
    }

    $handle = curl_init($url);
    if ($handle === false) {
        throw new RuntimeException('Unable to initialize the WhatsApp API request.');
    }
    curl_setopt_array($handle, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . trim((string) getenv('WHATSAPP_ACCESS_TOKEN')),
            'Content-Type: application/json',
        ],
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 15,
    ]);
    $response = curl_exec($handle);
    $status = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
    $curlError = curl_error($handle);
    curl_close($handle);
    if ($response === false || $status < 200 || $status >= 300) {
        throw new RuntimeException(
            'WhatsApp password reset delivery failed (HTTP ' . $status . '). '
            . ($curlError === '' ? '' : 'Transport error: ' . $curlError)
        );
    }
}
