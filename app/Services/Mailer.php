<?php
namespace App\Services;

/**
 * Simple SMTP Mailer
 */
class Mailer
{
    private $host;
    private $port;
    private $username;
    private $password;
    private $encryption;
    private $from;
    private $fromName;

    public function __construct()
    {
        $config = config('mail');
        $this->host = $config['host'] ?? 'localhost';
        $this->port = $config['port'] ?? 25;
        $this->username = $config['username'] ?? '';
        $this->password = $config['password'] ?? '';
        $this->encryption = $config['encryption'] ?? '';
        $this->from = $config['from'] ?? 'noreply@loteiron.com.tr';
        $this->fromName = $config['from_name'] ?? 'LoteIron';
    }

    public function send($to, $subject, $body, $isHtml = true)
    {
        try {
            // Try SMTP if configured
            if (!empty($this->host) && $this->host !== 'localhost') {
                return $this->sendViaSMTP($to, $subject, $body, $isHtml);
            }

            // Fallback to mail()
            return $this->sendViaMail($to, $subject, $body, $isHtml);
        } catch (\Exception $e) {
            error_log("Mail send failed: " . $e->getMessage());
            return false;
        }
    }

    private function sendViaSMTP($to, $subject, $body, $isHtml)
    {
        $socket = $this->connectToSMTP();
        if (!$socket) {
            return false;
        }

        fputs($socket, "EHLO " . $_SERVER['SERVER_NAME'] . "\r\n");
        fgets($socket, 512);

        if ($this->encryption === 'tls') {
            fputs($socket, "STARTTLS\r\n");
            fgets($socket, 512);
            stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            fputs($socket, "EHLO " . $_SERVER['SERVER_NAME'] . "\r\n");
            fgets($socket, 512);
        }

        if (!empty($this->username)) {
            fputs($socket, "AUTH LOGIN\r\n");
            fgets($socket, 512);
            fputs($socket, base64_encode($this->username) . "\r\n");
            fgets($socket, 512);
            fputs($socket, base64_encode($this->password) . "\r\n");
            fgets($socket, 512);
        }

        fputs($socket, "MAIL FROM: <{$this->from}>\r\n");
        fgets($socket, 512);
        fputs($socket, "RCPT TO: <{$to}>\r\n");
        fgets($socket, 512);
        fputs($socket, "DATA\r\n");
        fgets($socket, 512);

        $headers = "From: {$this->fromName} <{$this->from}>\r\n";
        $headers .= "Reply-To: {$this->from}\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= $isHtml ? "Content-Type: text/html; charset=UTF-8\r\n" : "Content-Type: text/plain; charset=UTF-8\r\n";

        $message = "Subject: {$subject}\r\n";
        $message .= $headers;
        $message .= "\r\n";
        $message .= $body;
        $message .= "\r\n.\r\n";

        fputs($socket, $message);
        fgets($socket, 512);
        fputs($socket, "QUIT\r\n");
        fclose($socket);

        return true;
    }

    private function connectToSMTP()
    {
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ]
        ]);

        $transport = $this->encryption === 'ssl' ? 'ssl://' : '';
        $socket = @stream_socket_client(
            $transport . $this->host . ':' . $this->port,
            $errno,
            $errstr,
            30,
            STREAM_CLIENT_CONNECT,
            $context
        );

        if (!$socket) {
            error_log("SMTP connection failed: $errstr ($errno)");
            return false;
        }

        fgets($socket, 512);
        return $socket;
    }

    private function sendViaMail($to, $subject, $body, $isHtml)
    {
        $headers = "From: {$this->fromName} <{$this->from}>\r\n";
        $headers .= "Reply-To: {$this->from}\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= $isHtml ? "Content-Type: text/html; charset=UTF-8\r\n" : "Content-Type: text/plain; charset=UTF-8\r\n";

        return mail($to, $subject, $body, $headers);
    }

    public function test($to)
    {
        return $this->send(
            $to,
            'Test Email from LoteIron',
            '<h1>Test Successful</h1><p>Your email configuration is working correctly.</p>',
            true
        );
    }
}
