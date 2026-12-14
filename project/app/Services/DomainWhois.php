<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

/**
 * Domain availability lookup.
 * Order: registry RDAP (IANA bootstrap) -> port-43 WHOIS -> DNS records.
 * Result status is one of: available, taken, unknown.
 */
class DomainWhois
{
    private const TIMEOUT = 10;

    private const WHOIS_SERVERS = [
        'com' => 'whois.verisign-grs.com',
        'net' => 'whois.verisign-grs.com',
        'org' => 'whois.publicinterestregistry.org',
        'biz' => 'whois.nic.biz',
        'xyz' => 'whois.nic.xyz',
        'me' => 'whois.nic.me',
        'top' => 'whois.nic.top',
        'online' => 'whois.nic.online',
        'store' => 'whois.nic.store',
        'site' => 'whois.nic.site',
    ];

    private const NOT_FOUND_PATTERNS = [
        '/no match for/i',
        '/^\s*not found/im',
        '/no data found/i',
        '/domain not found/i',
        '/the queried object does not exist/i',
        '/no entries found/i',
        '/is available for registration/i',
        '/^\s*status:\s*(free|available)/im',
        '/no object found/i',
        '/object does not exist/i',
    ];

    public function check(string $domain): array
    {
        $domain = strtolower(trim($domain));

        $key = 'domain-whois:' . $domain;
        if ($cached = Cache::get($key)) {
            return $cached;
        }

        $result = $this->rdap($domain) ?? $this->whois($domain) ?? $this->dns($domain);
        if ($result['status'] !== 'unknown') {
            Cache::put($key, $result, now()->addMinutes(10));
        }

        return $result;
    }

    private function tld(string $domain): string
    {
        return substr($domain, strrpos($domain, '.') + 1);
    }

    private function rdap(string $domain): ?array
    {
        $base = $this->rdapBase($this->tld($domain));
        if (!$base) {
            return null;
        }

        [$code, $body] = $this->http(rtrim($base, '/') . '/domain/' . $domain, ['Accept: application/rdap+json']);

        if ($code === 404) {
            return ['status' => 'available', 'source' => 'rdap'];
        }
        if ($code !== 200) {
            return null;
        }

        $data = json_decode($body, true) ?: [];
        $info = ['status' => 'taken', 'source' => 'rdap'];

        foreach ($data['events'] ?? [] as $event) {
            $action = $event['eventAction'] ?? '';
            if ($action === 'registration') {
                $info['created'] = substr($event['eventDate'] ?? '', 0, 10);
            } elseif ($action === 'expiration') {
                $info['expires'] = substr($event['eventDate'] ?? '', 0, 10);
            }
        }
        foreach ($data['entities'] ?? [] as $entity) {
            if (in_array('registrar', $entity['roles'] ?? [], true)) {
                foreach ($entity['vcardArray'][1] ?? [] as $field) {
                    if (($field[0] ?? '') === 'fn') {
                        $info['registrar'] = $field[3];
                    }
                }
            }
        }

        return $info;
    }

    private function rdapBase(string $tld): ?string
    {
        $map = Cache::remember('domain-whois:rdap-bootstrap', now()->addDay(), function () {
            [$code, $body] = $this->http('https://data.iana.org/rdap/dns.json');
            if ($code !== 200) {
                return null;
            }
            $map = [];
            foreach (json_decode($body, true)['services'] ?? [] as $service) {
                foreach ($service[0] as $t) {
                    $map[$t] = $service[1][0];
                }
            }
            return $map;
        });

        return $map[$tld] ?? null;
    }

    private function whois(string $domain): ?array
    {
        $tld = $this->tld($domain);
        $server = self::WHOIS_SERVERS[$tld] ?? $this->whoisServer($tld);
        if (!$server) {
            return null;
        }

        $raw = $this->whoisQuery($server, $domain);
        if ($raw === null || trim($raw) === '' || stripos($raw, 'not supported') !== false) {
            return null;
        }

        foreach (self::NOT_FOUND_PATTERNS as $pattern) {
            if (preg_match($pattern, $raw)) {
                return ['status' => 'available', 'source' => 'whois'];
            }
        }

        if (!preg_match('/domain name:\s*' . preg_quote($domain, '/') . '/i', $raw)) {
            return null;
        }

        $info = ['status' => 'taken', 'source' => 'whois'];
        if (preg_match('/^\s*registrar:\s*(.+)$/im', $raw, $m)) {
            $info['registrar'] = trim($m[1]);
        }
        if (preg_match('/(?:creation date|created):\s*(\d{4}-\d{2}-\d{2})/i', $raw, $m)) {
            $info['created'] = $m[1];
        }
        if (preg_match('/(?:expiry date|expiration date|expires):\s*(\d{4}-\d{2}-\d{2})/i', $raw, $m)) {
            $info['expires'] = $m[1];
        }

        return $info;
    }

    private function whoisServer(string $tld): ?string
    {
        return Cache::remember('domain-whois:server:' . $tld, now()->addDay(), function () use ($tld) {
            $raw = $this->whoisQuery('whois.iana.org', $tld);
            return ($raw && preg_match('/^whois:\s*(\S+)/im', $raw, $m)) ? $m[1] : null;
        });
    }

    private function whoisQuery(string $server, string $query): ?string
    {
        $fp = @fsockopen($server, 43, $errno, $errstr, self::TIMEOUT);
        if (!$fp) {
            return null;
        }
        stream_set_timeout($fp, self::TIMEOUT);
        fwrite($fp, $query . "\r\n");

        $out = '';
        while (!feof($fp)) {
            $chunk = fread($fp, 8192);
            if ($chunk === false || stream_get_meta_data($fp)['timed_out']) {
                break;
            }
            $out .= $chunk;
        }
        fclose($fp);

        return $out;
    }

    private function dns(string $domain): array
    {
        foreach (['NS', 'SOA', 'A', 'MX'] as $type) {
            if (@checkdnsrr($domain, $type)) {
                return ['status' => 'taken', 'source' => 'dns'];
            }
        }

        return ['status' => 'unknown', 'source' => 'dns'];
    }

    private function http(string $url, array $headers = []): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 3,
            CURLOPT_CONNECTTIMEOUT => 6,
            CURLOPT_TIMEOUT => self::TIMEOUT,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; DomainAvailabilityCheck/1.0)',
            CURLOPT_HTTPHEADER => $headers,
        ]);
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [$body === false ? 0 : $code, (string) $body];
    }
}
