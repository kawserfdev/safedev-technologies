<?php
/**
 * Surokkha IT — Support Ticket SDK
 *
 * Lets your script's admin panel open support tickets with us, read our replies
 * and answer them. Works in plain PHP, Laravel, CodeIgniter, WordPress, etc.
 *
 *   $support = new SurokkhaSupport('YOUR-LICENSE-KEY');
 *   $ticket  = $support->create('Payment page not loading', 'Details...', 'high', 'Admin', 'admin@yoursite.com');
 *   $list    = $support->tickets();
 *   $thread  = $support->ticket($ticket['id']);
 *   $support->reply($ticket['id'], 'Thanks, it works now.');
 *
 * Requires PHP 7.2+ with the curl extension.
 */
class SurokkhaSupport
{
    const DEFAULT_API = '{{SUPPORT_API_BASE}}';

    private $licenseKey;
    private $domain;
    private $apiBase;
    private $timeout;

    /**
     * @param string      $licenseKey The license key we issued for this site.
     * @param string|null $domain     This site's domain. Defaults to the current host.
     * @param string|null $apiBase    Override the API base URL (normally leave null).
     */
    public function __construct($licenseKey, $domain = null, $apiBase = null, $timeout = 20)
    {
        $this->licenseKey = trim((string) $licenseKey);
        $this->domain = self::normalizeDomain($domain ?: (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : ''));
        $this->apiBase = rtrim($apiBase ?: self::DEFAULT_API, '/');
        $this->timeout = (int) $timeout;
    }

    /** License state for this domain + number of open tickets. */
    public function status()
    {
        return $this->request('GET', '/status');
    }

    /** @return array[] Tickets opened from this site, newest activity first. */
    public function tickets($limit = 50)
    {
        $res = $this->request('GET', '/tickets', ['limit' => (int) $limit]);

        return $res['tickets'];
    }

    /**
     * @param string $priority low | medium | high
     * @return array The created ticket.
     */
    public function create($subject, $message, $priority = 'medium', $name = null, $email = null)
    {
        $res = $this->request('POST', '/tickets', [
            'subject'  => $subject,
            'message'  => $message,
            'priority' => $priority,
            'name'     => $name,
            'email'    => $email,
            'site_url' => self::currentSiteUrl(),
        ]);

        return $res['ticket'];
    }

    /** @return array ['ticket' => [...], 'messages' => [[from, author, message, created_at], ...]] */
    public function ticket($id)
    {
        $res = $this->request('GET', '/tickets/' . (int) $id);

        return ['ticket' => $res['ticket'], 'messages' => $res['messages']];
    }

    /** @return array ['ticket' => [...], 'messages' => [...]] after the reply. */
    public function reply($id, $message, $name = null)
    {
        $res = $this->request('POST', '/tickets/' . (int) $id . '/reply', ['message' => $message, 'name' => $name]);

        return ['ticket' => $res['ticket'], 'messages' => $res['messages']];
    }

    public function close($id)
    {
        $this->request('POST', '/tickets/' . (int) $id . '/close');

        return true;
    }

    public function domain()
    {
        return $this->domain;
    }

    private function request($method, $path, array $data = [])
    {
        if (!function_exists('curl_init')) {
            throw new SurokkhaSupportException('The PHP curl extension is required.');
        }
        if ($this->licenseKey === '' || $this->domain === '') {
            throw new SurokkhaSupportException('License key and domain are required.');
        }

        $data = array_filter($data, function ($v) { return $v !== null && $v !== ''; });
        $url = $this->apiBase . $path;
        if ($method === 'GET' && $data) {
            $url .= '?' . http_build_query($data);
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_HTTPHEADER     => [
                'Accept: application/json',
                'X-License-Key: ' . $this->licenseKey,
                'X-Site-Domain: ' . $this->domain,
            ],
        ]);
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        }

        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($body === false) {
            throw new SurokkhaSupportException('Could not connect to the support server: ' . $error);
        }
        $json = json_decode($body, true);
        if (!is_array($json)) {
            throw new SurokkhaSupportException('Unexpected response from the support server (HTTP ' . $status . ').', $status);
        }
        if ($status >= 400 || empty($json['ok'])) {
            $msg = isset($json['message']) ? $json['message'] : 'Request failed (HTTP ' . $status . ').';
            if ($status === 429) {
                $msg = 'Too many requests. Please wait a moment and try again.';
            }
            throw new SurokkhaSupportException($msg, $status);
        }

        return $json;
    }

    private static function normalizeDomain($value)
    {
        $value = strtolower(trim((string) $value));
        $value = preg_replace('#^https?://#', '', $value);
        $value = preg_replace('#^www\.#', '', $value);
        $value = explode('/', $value)[0];

        return explode(':', $value)[0];
    }

    private static function currentSiteUrl()
    {
        if (empty($_SERVER['HTTP_HOST'])) {
            return null;
        }
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

        return ($https ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'];
    }
}

class SurokkhaSupportException extends \RuntimeException
{
}
