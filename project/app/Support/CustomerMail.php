<?php

namespace App\Support;

use App\Classes\GeniusMailer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Shared Bangla e-mail layout for customer notifications.
 *
 * render([
 *   'tone'     => success|pending|danger|info,
 *   'badge'    => short status text in the header,
 *   'title'    => header headline,
 *   'name'     => customer name for the greeting,
 *   'intro'    => paragraph(s) (plain text, escaped),
 *   'code'     => one-time code shown large under the intro,
 *   'rows'     => [['label' => .., 'value' => .., 'mono' => bool]],
 *   'sections' => [['title' => .., 'text' => .., 'rows' => [...], 'box' => bool]],
 *   'buttons'  => [['label' => .., 'url' => .., 'style' => primary|dark|light]],
 *   'notes'    => [plain text lines shown in the warning box],
 * ])
 */
class CustomerMail
{
    private const TONES = [
        'success' => ['#16a34a', '#f0fdf4', '✓'],
        'pending' => ['#d97706', '#fffbeb', '⏳'],
        'danger'  => ['#dc2626', '#fef2f2', '!'],
        'info'    => ['#1e1e1e', '#f7f5ef', 'i'],
    ];

    public static function send(string $to, string $subject, array $data): void
    {
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        try {
            (new GeniusMailer())->sendCustomMail([
                'to'      => $to,
                'subject' => $subject,
                'body'    => self::render($data),
            ]);
        } catch (\Throwable $e) {
            Log::error('Customer mail failed: ' . $e->getMessage(), ['to' => $to, 'subject' => $subject]);
        }
    }

    /** Super-admin accounts + the site contact address, de-duplicated. */
    public static function adminRecipients(): array
    {
        $gs = DB::table('generalsettings')->first();

        return DB::table('admins')->where('role_id', 1)->pluck('email')->push($gs->email ?? null)
            ->map(fn ($m) => strtolower(trim((string) $m)))
            ->filter(fn ($m) => filter_var($m, FILTER_VALIDATE_EMAIL))
            ->unique()->values()->all();
    }

    /** Like send(), but reports whether the mail server accepted the message. */
    public static function deliver(string $to, string $subject, array $data): bool
    {
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            $mailer = new GeniusMailer();
            $body = self::render($data);
            $mail = $mailer->mail;
            $mail->clearAddresses();
            $mail->setFrom($mailer->gs->from_email, $mailer->gs->from_name);
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->AltBody = trim(html_entity_decode(strip_tags(str_replace(['<br>', '<br />', '</p>', '</tr>'], "\n", $body)), ENT_QUOTES, 'UTF-8'));

            return (bool) $mail->send();
        } catch (\Throwable $e) {
            Log::error('Customer mail delivery failed: ' . $e->getMessage(), ['subject' => $subject]);

            return false;
        }
    }

    public static function render(array $d): string
    {
        $brand = self::brand();
        [$color, $soft, $icon] = self::TONES[$d['tone'] ?? 'info'] ?? self::TONES['info'];
        $e = fn ($v) => e((string) $v);

        $html = '<!DOCTYPE html><html lang="bn"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<meta http-equiv="Content-Type" content="text/html; charset=UTF-8"><title>' . $e($d['title'] ?? $brand['name']) . '</title></head>'
            . '<body style="margin:0;padding:0;background:#eef2f7;">'
            . '<div style="display:none;max-height:0;overflow:hidden;">' . $e($d['preheader'] ?? ($d['title'] ?? '')) . '</div>'
            . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef2f7;padding:28px 10px;font-family:\'Hind Siliguri\',\'Noto Sans Bengali\',Arial,sans-serif;">'
            . '<tr><td align="center">'
            . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;">';

        // brand bar
        $html .= '<tr><td style="padding:0 6px 16px;" align="left">'
            . ($brand['logo']
                ? '<img src="' . $e($brand['logo']) . '" alt="' . $e($brand['name']) . '" style="max-height:42px;max-width:200px;border:0;">'
                : '<span style="font-size:20px;font-weight:800;color:#0f172a;">' . $e($brand['name']) . '</span>')
            . '</td></tr>';

        // card
        $html .= '<tr><td style="background:#ffffff;border-radius:18px;overflow:hidden;border:1px solid #e2e8f0;">'
            . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0">'
            . '<tr><td style="background:' . $color . ';padding:26px 28px;color:#ffffff;">'
            . '<div style="display:inline-block;width:38px;height:38px;line-height:38px;text-align:center;border-radius:50%;background:rgba(255,255,255,.22);font-size:18px;font-weight:700;margin-bottom:10px;">' . $icon . '</div>'
            . (!empty($d['badge']) ? '<div style="font-size:12px;letter-spacing:.06em;text-transform:uppercase;opacity:.9;margin-bottom:4px;">' . $e($d['badge']) . '</div>' : '')
            . '<div style="font-size:22px;font-weight:700;line-height:1.35;">' . $e($d['title'] ?? '') . '</div>'
            . '</td></tr>'
            . '<tr><td style="padding:26px 28px 8px;color:#334155;font-size:15px;line-height:1.75;">';

        $html .= '<p style="margin:0 0 12px;">প্রিয় <strong>' . $e($d['name'] ?? 'গ্রাহক') . '</strong>,</p>';
        foreach ((array) ($d['intro'] ?? []) as $p) {
            if ($p !== '' && $p !== null) {
                $html .= '<p style="margin:0 0 12px;">' . $e($p) . '</p>';
            }
        }

        if (!empty($d['code'])) {
            $html .= '<div style="text-align:center;margin:18px 0;"><span style="display:inline-block;letter-spacing:10px;font-size:32px;font-weight:700;color:' . $color . ';background:' . $soft . ';border:1px dashed ' . $color . ';border-radius:12px;padding:14px 24px;font-family:Consolas,\'Courier New\',monospace;">'
                . $e($d['code']) . '</span></div>';
        }

        if (!empty($d['rows'])) {
            $html .= self::table($d['rows'], $soft);
        }

        foreach ($d['sections'] ?? [] as $s) {
            $box = !empty($s['box']);
            $html .= $box
                ? '<div style="border:1px solid ' . $color . '40;background:' . $soft . ';border-radius:14px;padding:16px 18px;margin:18px 0;">'
                : '<div style="margin:20px 0 6px;">';
            if (!empty($s['title'])) {
                $html .= '<div style="font-size:16px;font-weight:700;color:#0f172a;margin:0 0 8px;">' . $e($s['title']) . '</div>';
            }
            if (!empty($s['text'])) {
                $html .= '<p style="margin:0 0 10px;font-size:14px;color:#475569;">' . nl2br($e($s['text'])) . '</p>';
            }
            if (!empty($s['rows'])) {
                $html .= self::table($s['rows'], $box ? '#ffffff' : '#f8fafc');
            }
            $html .= '</div>';
        }

        if (!empty($d['buttons'])) {
            $html .= '<div style="margin:22px 0 8px;">';
            foreach ($d['buttons'] as $b) {
                if (empty($b['url'])) {
                    continue;
                }
                $bg = match ($b['style'] ?? 'primary') {
                    'dark'  => '#0f172a',
                    'light' => '#e2e8f0',
                    default => $color,
                };
                $fg = ($b['style'] ?? '') === 'light' ? '#0f172a' : '#ffffff';
                $html .= '<a href="' . $e($b['url']) . '" style="display:inline-block;background:' . $bg . ';color:' . $fg . ';text-decoration:none;padding:12px 22px;border-radius:10px;font-weight:700;font-size:14px;margin:0 8px 10px 0;">' . $e($b['label']) . '</a>';
            }
            $html .= '</div>';
        }

        if (!empty($d['notes'])) {
            $html .= '<div style="background:#fffbeb;border:1px solid #fde68a;border-radius:12px;padding:12px 16px;margin:16px 0;font-size:13px;color:#92400e;line-height:1.7;">';
            foreach ((array) $d['notes'] as $n) {
                $html .= '<div>• ' . $e($n) . '</div>';
            }
            $html .= '</div>';
        }

        $html .= '<p style="margin:18px 0 18px;font-size:14px;">ধন্যবাদান্তে,<br><strong>' . $e($brand['name']) . '</strong> টিম</p>'
            . '</td></tr></table></td></tr>';

        // footer
        $contact = array_filter([
            $brand['phone'] ? 'ফোন: ' . $brand['phone'] : null,
            $brand['email'] ? 'ইমেইল: ' . $brand['email'] : null,
        ]);
        $html .= '<tr><td style="padding:18px 10px 0;text-align:center;color:#94a3b8;font-size:12px;line-height:1.7;">'
            . ($contact ? 'যেকোনো প্রয়োজনে যোগাযোগ করুন — ' . $e(implode(' | ', $contact)) . '<br>' : '')
            . '<a href="' . $e($brand['url']) . '" style="color:#64748b;text-decoration:none;">' . $e($brand['url']) . '</a><br>'
            . '© ' . date('Y') . ' ' . $e($brand['name']) . '। এটি একটি স্বয়ংক্রিয় ইমেইল, অনুগ্রহ করে রিপ্লাই করবেন না।'
            . '</td></tr>';

        return $html . '</table></td></tr></table></body></html>';
    }

    private static function table(array $rows, string $bg): string
    {
        $html = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:separate;background:' . $bg . ';border:1px solid #e2e8f0;border-radius:12px;margin:14px 0;">';
        $last = count($rows) - 1;
        foreach (array_values($rows) as $i => $r) {
            $border = $i < $last ? 'border-bottom:1px solid #e2e8f0;' : '';
            $value = e((string) ($r['value'] ?? '—'));
            $valueStyle = !empty($r['mono'])
                ? 'font-family:Consolas,\'Courier New\',monospace;font-size:14px;color:#0f172a;font-weight:700;word-break:break-all;'
                : 'font-size:14px;color:#0f172a;font-weight:600;';
            $html .= '<tr>'
                . '<td style="padding:10px 14px;color:#64748b;font-size:13px;width:38%;vertical-align:top;' . $border . '">' . e((string) $r['label']) . '</td>'
                . '<td style="padding:10px 14px;vertical-align:top;' . $valueStyle . $border . '">' . $value . '</td>'
                . '</tr>';
        }

        return $html . '</table>';
    }

    /** Site name, logo (raster only — many mail apps block SVG), URL and support contacts. */
    public static function brand(): array
    {
        static $brand = null;
        if ($brand !== null) {
            return $brand;
        }

        $gs = DB::table('generalsettings')->first();
        $brand = [
            'name'  => $gs->title ?? config('app.name', 'SafeDev Technologies'),
            'url'   => rtrim(url('/'), '/'),
            'logo'  => null,
            'phone' => null,
            'email' => $gs->from_email ?? null,
        ];

        try {
            $iq = app(\App\Services\InqordHomeContent::class);
            $g = $iq->all()['general'] ?? [];
            $logo = $g['logo'] ?? null;
            if ($logo && !preg_match('/\.svg($|\?)/i', $logo)) {
                $brand['logo'] = $iq->img($logo);
            }
            $brand['phone'] = trim((string) ($g['phone'] ?? '')) ?: null;
            $brand['email'] = trim((string) ($g['email'] ?? '')) ?: $brand['email'];
        } catch (\Throwable $e) {
        }

        return $brand;
    }
}
