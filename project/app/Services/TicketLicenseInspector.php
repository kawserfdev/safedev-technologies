<?php

namespace App\Services;

use App\Models\License;

/** Live license check for tickets opened from a client's own site. */
class TicketLicenseInspector
{
    public const STATES = [
        'valid'           => ['লাইসেন্স বৈধ', 'success'],
        'due_soon'        => ['বৈধ — সাবস্ক্রিপশন শিগগির শেষ', 'warning'],
        'payment_due'     => ['সাবস্ক্রিপশন পেমেন্ট বাকি', 'danger'],
        'expired'         => ['লাইসেন্সের মেয়াদ শেষ', 'danger'],
        'inactive'        => ['লাইসেন্স নিষ্ক্রিয়', 'danger'],
        'domain_mismatch' => ['ডোমেইন মিলছে না — অন্য ডোমেইনে ব্যবহার', 'danger'],
        'not_found'       => ['লাইসেন্স পাওয়া যায়নি', 'danger'],
    ];

    /** Picks the license for this key, preferring the one registered to $domain. */
    public static function findLicense(string $licenseKey, ?string $domain): ?License
    {
        $key = trim($licenseKey);
        if ($key === '') {
            return null;
        }
        if ($domain && ($exact = License::findForApiVerification($domain, $key))) {
            return $exact;
        }

        return License::query()
            ->whereIn('license_key', array_values(array_unique([$key, strtoupper($key), strtolower($key)])))
            ->orderByDesc('id')
            ->first();
    }

    /** @return array{state: string, label: string, tone: string, license: ?License, licensed_domain: ?string} */
    public static function inspect(?License $license, ?string $domain): array
    {
        $state = self::state($license, License::normalizeHostInput($domain));
        [$label, $tone] = self::STATES[$state];

        return [
            'state'           => $state,
            'label'           => $label,
            'tone'            => $tone,
            'valid'           => in_array($state, ['valid', 'due_soon'], true),
            'license'         => $license,
            'licensed_domain' => $license ? License::normalizeHostInput($license->domain_name) : null,
        ];
    }

    private static function state(?License $license, ?string $domain): string
    {
        if (!$license) {
            return 'not_found';
        }
        if (!License::isActiveForApi($license)) {
            return 'inactive';
        }
        if ($domain && License::normalizeHostInput($license->domain_name) !== $domain) {
            return 'domain_mismatch';
        }
        if ($license->isSubscription()) {
            return $license->subscriptionState() === 'payment_due' ? 'payment_due'
                : ($license->subscriptionState() === 'due_soon' ? 'due_soon' : 'valid');
        }
        if ($license->expiry_date && $license->expiry_date->isPast()) {
            return 'expired';
        }

        return 'valid';
    }
}
