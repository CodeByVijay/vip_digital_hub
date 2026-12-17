<?php

class VipSmtpException extends RuntimeException
{
    // Code 1 means the server may have accepted the message.
}

function vipMailPasswordKey(bool $create): string
{
    $path = dirname(__DIR__) . '/config/smtp.key';
    $mask = umask(0077);
    try {
        $file = @fopen($path, $create ? 'c+b' : 'rb');
    } finally {
        umask($mask);
    }
    if (!$file) {
        throw new RuntimeException('SMTP encryption key is unavailable. Check access to the protected config directory.');
    }
    try {
        if (!flock($file, $create ? LOCK_EX : LOCK_SH)) {
            throw new RuntimeException('SMTP encryption key is unavailable.');
        }
        $key = stream_get_contents($file, 33);
        if ($create && $key === '') {
            $key = random_bytes(32);
            if (fwrite($file, $key) !== 32 || !fflush($file)) {
                throw new RuntimeException('Could not save the SMTP encryption key.');
            }
        }
        if (strlen($key) !== 32) {
            throw new RuntimeException('SMTP encryption key is invalid.');
        }
        return $key;
    } finally {
        fclose($file);
    }
}

function vipEncryptSmtpPassword(string $password): string
{
    $nonce = random_bytes(12);
    $tag = '';
    $encrypted = openssl_encrypt($password, 'aes-256-gcm', vipMailPasswordKey(true), OPENSSL_RAW_DATA, $nonce, $tag);
    if ($encrypted === false) {
        throw new RuntimeException('Could not encrypt the SMTP password.');
    }
    return base64_encode($nonce . $tag . $encrypted);
}

function vipDecryptSmtpPassword(?string $ciphertext): string
{
    if ($ciphertext === null || $ciphertext === '') {
        return '';
    }
    $data = base64_decode($ciphertext, true);
    if ($data === false || strlen($data) < 29) {
        throw new RuntimeException('Saved SMTP password could not be read.');
    }
    $password = openssl_decrypt(substr($data, 28), 'aes-256-gcm', vipMailPasswordKey(false), OPENSSL_RAW_DATA,
        substr($data, 0, 12), substr($data, 12, 16));
    if ($password === false) {
        throw new RuntimeException('Saved SMTP password could not be read. Enter the password again.');
    }
    return $password;
}

function vipSmtpTimeout($socket, float $deadline): void
{
    $remaining = $deadline - microtime(true);
    if ($remaining <= 0) {
        throw new VipSmtpException('The SMTP server timed out.');
    }
    stream_set_timeout($socket, (int) $remaining, (int) (($remaining - floor($remaining)) * 1000000));
}

function vipSmtpWrite($socket, float $deadline, string $text): void
{
    $offset = 0;
    while ($offset < strlen($text)) {
        vipSmtpTimeout($socket, $deadline);
        $written = @fwrite($socket, substr($text, $offset));
        if (!$written) {
            throw new VipSmtpException('The SMTP connection closed or timed out.');
        }
        $offset += $written;
    }
}

function vipSmtpRead($socket, float $deadline): array
{
    $lines = [];
    $code = null;
    do {
        vipSmtpTimeout($socket, $deadline);
        $line = @fgets($socket, 2048);
        if ($line === false || !preg_match('/^([2-5][0-9]{2})(?:([- ])([^\r\n]*))?\r?\n$/D', $line, $match)
            || ($code !== null && $code !== (int) $match[1]) || count($lines) >= 50) {
            throw new VipSmtpException('The SMTP server did not return a complete response.');
        }
        $code = (int) $match[1];
        $lines[] = $match[3] ?? '';
    } while (($match[2] ?? '') === '-');
    return [$code, $lines];
}

function vipSmtpCommand($socket, float $deadline, ?string $command, array $accepted, string $stage): array
{
    if ($command !== null) {
        vipSmtpWrite($socket, $deadline, $command . "\r\n");
    }
    [$code, $lines] = vipSmtpRead($socket, $deadline);
    if (!in_array($code, $accepted, true)) {
        throw new VipSmtpException($stage . ' (SMTP ' . $code . ').');
    }
    return $lines;
}

function vipMailHeader(string $text): string
{
    return str_replace(["\r", "\n"], ["\r\n", "\r\n"], mb_encode_mimeheader(
        str_replace(["\r", "\n", "\0"], ' ', $text), 'UTF-8', 'B', "\n", 0));
}

function vipSmtpSend(array $settings, string $password, array $recipients, string $subject, string $plain, string $html): void
{
    $host = $settings['host'];
    $sender = $settings['sender_email'];
    $reply = $settings['reply_to'];
    if (!$recipients || !preg_match('/^[a-z0-9](?:[a-z0-9.-]{0,251}[a-z0-9])?$/iD', $host)
        || !in_array($settings['encryption'], ['ssl', 'tls', 'none'], true)
        || (int) $settings['port'] < 1 || (int) $settings['port'] > 65535) {
        throw new VipSmtpException('Review the saved SMTP server settings.');
    }
    foreach (array_merge($recipients, [$sender], $reply === '' ? [] : [$reply]) as $address) {
        if (!filter_var($address, FILTER_VALIDATE_EMAIL) || preg_match('/[^\x21-\x7E]|[<>]/', $address)) {
            throw new VipSmtpException('Review the sender, reply-to and recipient email addresses.');
        }
    }
    if ($settings['username'] !== '' && ($password === '' || $settings['encryption'] === 'none')) {
        throw new VipSmtpException('SMTP login requires a saved password and SSL or TLS.');
    }

    $boundary = 'vip-' . bin2hex(random_bytes(16));
    $domain = substr(strrchr($sender, '@'), 1);
    $senderName = $settings['sender_name'];
    $senderHeader = preg_match('/^[ -~]*$/D', $senderName)
        ? '"' . str_replace(['\\', '"'], ['\\\\', '\"'], $senderName) . '"' : vipMailHeader($senderName);
    $message = 'Date: ' . date(DATE_RFC2822) . "\r\n"
        . 'Message-ID: <' . bin2hex(random_bytes(16)) . '@' . $domain . ">\r\n"
        . 'From: ' . $senderHeader . ' <' . $sender . ">\r\n"
        . 'To: ' . implode(",\r\n ", $recipients) . "\r\n"
        . ($reply !== '' ? 'Reply-To: ' . $reply . "\r\n" : '')
        . 'Subject: ' . vipMailHeader($subject) . "\r\n"
        . "MIME-Version: 1.0\r\nContent-Type: multipart/alternative; boundary=\"" . $boundary . "\"\r\n\r\n";
    foreach (['plain' => $plain, 'html' => $html] as $format => $content) {
        $message .= '--' . $boundary . "\r\nContent-Type: text/" . $format . "; charset=UTF-8\r\n"
            . "Content-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode(preg_replace('/\r\n|\r|\n/', "\r\n", $content)));
    }
    $message .= '--' . $boundary . "--\r\n";

    $context = stream_context_create(['ssl' => [
        'peer_name' => $host, 'verify_peer' => true, 'verify_peer_name' => true, 'allow_self_signed' => false,
        'crypto_method' => STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT') ? STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT : 0),
    ]]);
    $protocol = $settings['encryption'] === 'ssl' ? 'tls' : 'tcp';
    $deadline = microtime(true) + 12;
    $socket = @stream_socket_client($protocol . '://' . $host . ':' . (int) $settings['port'],
        $errorNumber, $errorMessage, 4, STREAM_CLIENT_CONNECT, $context);
    if (!$socket) {
        throw new VipSmtpException('Could not connect to the SMTP server. Check host, port and certificate.');
    }
    try {
        vipSmtpCommand($socket, $deadline, null, [220], 'SMTP greeting rejected');
        $capabilities = vipSmtpCommand($socket, $deadline, 'EHLO localhost', [250], 'SMTP greeting rejected');
        if ($settings['encryption'] === 'tls') {
            vipSmtpCommand($socket, $deadline, 'STARTTLS', [220], 'SMTP server refused STARTTLS');
            vipSmtpTimeout($socket, $deadline);
            if (@stream_socket_enable_crypto($socket, true) !== true) {
                throw new VipSmtpException('Could not establish TLS with a trusted SMTP certificate.');
            }
            $capabilities = vipSmtpCommand($socket, $deadline, 'EHLO localhost', [250], 'SMTP greeting rejected after TLS');
        }
        if ($settings['username'] !== '') {
            $auth = '';
            foreach ($capabilities as $line) {
                if (preg_match('/^AUTH[ =](.*)$/iD', $line, $match)) {
                    $auth .= ' ' . strtoupper($match[1]);
                }
            }
            if (preg_match('/\bPLAIN\b/', $auth)) {
                vipSmtpCommand($socket, $deadline, 'AUTH PLAIN ' . base64_encode("\0" . $settings['username'] . "\0" . $password), [235], 'SMTP authentication failed');
            } elseif (preg_match('/\bLOGIN\b/', $auth)) {
                vipSmtpCommand($socket, $deadline, 'AUTH LOGIN', [334], 'SMTP authentication failed');
                vipSmtpCommand($socket, $deadline, base64_encode($settings['username']), [334], 'SMTP authentication failed');
                vipSmtpCommand($socket, $deadline, base64_encode($password), [235], 'SMTP authentication failed');
            } else {
                throw new VipSmtpException('The SMTP server does not offer password authentication compatible with these settings.');
            }
        }
        vipSmtpCommand($socket, $deadline, 'MAIL FROM:<' . $sender . '>', [250], 'SMTP sender rejected');
        foreach ($recipients as $recipient) {
            vipSmtpCommand($socket, $deadline, 'RCPT TO:<' . $recipient . '>', [250, 251, 252], 'SMTP recipient rejected');
        }
        vipSmtpCommand($socket, $deadline, 'DATA', [354], 'SMTP message rejected before transfer');
        // Generated MIME lines never begin with a dot. Only this write sends the DATA terminator.
        vipSmtpWrite($socket, $deadline, $message);
        try {
            vipSmtpWrite($socket, $deadline, ".\r\n");
            [$code] = vipSmtpRead($socket, $deadline);
        } catch (VipSmtpException $error) {
            throw new VipSmtpException('SMTP acceptance could not be confirmed. Check the server before sending again.', 1);
        }
        if ($code !== 250) {
            if ($code < 400) {
                throw new VipSmtpException('SMTP acceptance could not be confirmed. Check the server before sending again.', 1);
            }
            throw new VipSmtpException('The SMTP server rejected the message (SMTP ' . $code . ').');
        }
        stream_set_timeout($socket, 0, 100000);
        @fwrite($socket, "QUIT\r\n");
    } finally {
        fclose($socket);
    }
}
