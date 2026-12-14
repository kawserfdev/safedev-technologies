<?php

namespace App\Http\Controllers;

use App\Models\License;
use Illuminate\Http\Request;

/**
 * Lets installed themes show a "subscription payment due" banner inside the client's own site
 * (no redirect). Only exposes subscription state for a domain, never keys.
 */
class LicenseNoticeController extends Controller
{
    public function status(Request $request)
    {
        $domain = License::normalizeHostInput($request->query('domain'));
        $payload = ['subscription' => null, 'payment_required' => false];

        if ($domain) {
            $license = License::whereIn('billing_cycle', array_keys(License::CYCLES))
                ->get()
                ->first(fn (License $l) => License::normalizeHostInput($l->domain_name) === $domain);

            if ($license) {
                $state = $license->subscriptionState();
                $payload = [
                    'subscription'     => $state,
                    'payment_required' => $state === 'payment_due',
                    'due_soon'         => $state === 'due_soon',
                    'billing_cycle'    => $license->cycleLabel(),
                    'expiry_date'      => optional($license->expiry_date)->format('d M Y'),
                    'renewal_price'    => $license->renewalAmount(),
                    'setup_fee'        => $license->renewalSetupFee(),
                    'pay_url'          => route('user.licenses'),
                    'checkout_url'     => $license->publicCheckoutUrl(),
                ];
            }
        }

        return response()->json($payload)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Cache-Control', 'no-store');
    }

    public function script()
    {
        $js = str_replace('__ENDPOINT__', json_encode(route('license.notice.status')), <<<'JS'
(function () {
  if (window.__licenseNoticeLoaded) return; window.__licenseNoticeLoaded = true;
  var ENDPOINT = __ENDPOINT__;
  var host = location.hostname.replace(/^www\./i, '');
  var hideKey = 'lic_popup_hidden_' + host;
  var data = null, overlay = null, pill = null, poller = null;

  function css(el, s) { el.style.cssText = s; return el; }
  function make(tag, s, text) { var el = document.createElement(tag); if (s) css(el, s); if (text != null) el.textContent = text; return el; }
  function money(v) { return '\u09F3' + Math.round(v || 0).toLocaleString('en-US'); }
  function load(cb) {
    fetch(ENDPOINT + '?domain=' + encodeURIComponent(host) + '&t=' + Date.now(), { cache: 'no-store' })
      .then(function (r) { return r.json(); }).then(cb).catch(function () {});
  }

  var FONT = 'font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;';

  function closePopup(remember) {
    if (overlay) { overlay.remove(); overlay = null; }
    document.documentElement.style.overflow = '';
    if (remember) sessionStorage.setItem(hideKey, '1');
    showPill();
  }

  function showPill() {
    if (pill || !data || !(data.payment_required || data.due_soon)) return;
    pill = make('button', FONT + 'position:fixed;right:18px;bottom:18px;z-index:2147483646;display:flex;align-items:center;gap:8px;padding:11px 16px;border:0;border-radius:999px;cursor:pointer;font-size:14px;font-weight:700;color:#fff;box-shadow:0 12px 30px rgba(15,23,42,.28);background:' + (data.payment_required ? '#dc2626' : '#d97706'));
    pill.type = 'button';
    pill.textContent = (data.payment_required ? '\u26A0 Subscription due' : '\u23F0 Renew subscription') + ' \u2022 Pay ' + money(data.renewal_price);
    pill.onclick = function () { pill.remove(); pill = null; openPopup(); };
    document.body.appendChild(pill);
  }

  function openPopup() {
    if (overlay) return;
    var due = data.payment_required;
    var accent = due ? '#dc2626' : '#d97706';
    overlay = make('div', FONT + 'position:fixed;inset:0;z-index:2147483647;display:flex;align-items:center;justify-content:center;padding:18px;background:rgba(15,23,42,.6);backdrop-filter:blur(3px)');
    overlay.setAttribute('role', 'dialog'); overlay.setAttribute('aria-modal', 'true');
    var box = make('div', 'position:relative;width:min(440px,100%);background:#fff;border-radius:20px;padding:30px 26px 24px;text-align:center;box-shadow:0 30px 80px rgba(0,0,0,.35);border-top:5px solid ' + accent);
    var x = make('button', 'position:absolute;top:12px;right:12px;width:34px;height:34px;border:0;border-radius:50%;background:#f1f5f9;color:#334155;font-size:20px;line-height:1;cursor:pointer', '\u00D7');
    x.type = 'button'; x.setAttribute('aria-label', 'Close'); x.onclick = function () { closePopup(true); };
    var icon = make('div', 'width:64px;height:64px;margin:0 auto 14px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:30px;color:#fff;background:' + accent, due ? '!' : '\u23F0');
    var title = make('h3', 'margin:0 0 8px;font-size:21px;color:#0f172a', due ? 'Subscription payment due' : 'Subscription renewing soon');
    var msg = make('p', 'margin:0 0 18px;color:#475569;font-size:15px;line-height:1.6', due
      ? 'Your ' + (data.billing_cycle || '') + ' subscription for ' + host + ' expired on ' + data.expiry_date + '. Your site keeps running, but please pay to continue receiving updates and support.'
      : 'Your ' + (data.billing_cycle || '') + ' subscription for ' + host + ' renews on ' + data.expiry_date + '. Pay now to avoid any interruption.');
    var price = make('div', 'display:flex;justify-content:space-between;align-items:center;padding:12px 16px;margin-bottom:18px;border-radius:12px;background:#f8fafc;color:#334155;font-size:14px');
    price.appendChild(make('span', '', (data.billing_cycle || 'Subscription') + ' plan'));
    price.appendChild(make('strong', 'font-size:20px;color:#0f172a', money(data.renewal_price)));
    var feeNote = make('div', 'display:' + (data.setup_fee > 0 ? 'block' : 'none') + ';margin:-10px 0 18px;font-size:12.5px;color:#64748b;text-align:right',
      'Includes yearly setup fee ' + money(data.setup_fee));
    var status = make('div', 'display:none;margin:0 0 14px;font-size:14px;color:#475569');
    var pay = make('button', 'width:100%;padding:14px;border:0;border-radius:12px;background:#2563eb;color:#fff;font-size:16px;font-weight:700;cursor:pointer', 'Pay now ' + money(data.renewal_price));
    pay.type = 'button';
    pay.onclick = function () { startPayment(pay, status); };
    var later = make('button', 'margin-top:10px;width:100%;padding:11px;border:0;border-radius:12px;background:transparent;color:#64748b;font-size:14px;cursor:pointer', 'Remind me later');
    later.type = 'button'; later.onclick = function () { closePopup(true); };
    [x, icon, title, msg, price, feeNote, status, pay, later].forEach(function (el) { box.appendChild(el); });
    overlay.appendChild(box);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) closePopup(true); });
    document.documentElement.style.overflow = 'hidden';
    document.body.appendChild(overlay);
    overlay._parts = { box: box, icon: icon, title: title, msg: msg, price: price, pay: pay, later: later, status: status };
  }

  function startPayment(btn, status) {
    if (!data.checkout_url) { window.open(data.pay_url, '_blank'); return; }
    var w = 520, h = 760, left = Math.max(0, (screen.width - w) / 2), top = Math.max(0, (screen.height - h) / 2);
    var win = window.open(data.checkout_url, 'licensePayment', 'width=' + w + ',height=' + h + ',left=' + left + ',top=' + top);
    if (!win) { location.href = data.checkout_url; return; }
    btn.disabled = true; btn.style.opacity = '.7'; btn.textContent = 'Waiting for payment\u2026';
    status.style.display = 'block'; status.textContent = 'Complete the payment in the new window. This popup will update automatically.';
    var tries = 0;
    clearInterval(poller);
    poller = setInterval(function () {
      tries++;
      load(function (d) {
        if (d && d.subscription === 'active') { clearInterval(poller); paid(d); }
      });
      if (win.closed && btn.disabled) {
        btn.disabled = false; btn.style.opacity = '1'; btn.textContent = 'Pay now ' + money(data.renewal_price);
        status.textContent = 'Payment window closed. If you completed the payment it will be confirmed in a moment.';
      }
      if (tries > 120) clearInterval(poller);
    }, 5000);
  }

  function paid(d) {
    data = d; sessionStorage.removeItem(hideKey);
    if (pill) { pill.remove(); pill = null; }
    if (!overlay) return;
    var p = overlay._parts;
    p.box.style.borderTopColor = '#16a34a';
    p.icon.style.background = '#16a34a'; p.icon.textContent = '\u2713';
    p.title.textContent = 'Payment successful';
    p.msg.textContent = 'Thank you! Your subscription is active until ' + d.expiry_date + '.';
    p.price.style.display = 'none'; p.status.style.display = 'none'; p.later.style.display = 'none';
    p.pay.disabled = false; p.pay.style.opacity = '1'; p.pay.style.background = '#16a34a'; p.pay.textContent = 'Close';
    p.pay.onclick = function () { closePopup(false); };
  }

  window.addEventListener('message', function (e) {
    if (e.data && e.data.licensePayment === 'success') load(function (d) { if (d && d.subscription === 'active') { clearInterval(poller); paid(d); } });
  });

  load(function (d) {
    if (!d || !(d.payment_required || d.due_soon)) return;
    data = d;
    if (sessionStorage.getItem(hideKey)) { showPill(); return; }
    openPopup();
  });
})();
JS);

        return response($js, 200, [
            'Content-Type'  => 'application/javascript; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
            'Access-Control-Allow-Origin' => '*',
        ]);
    }

}
