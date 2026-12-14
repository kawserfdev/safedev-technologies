<?php

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

require_once __DIR__ . '/lib.php';

use WHMCS\Database\Capsule;

function surokkhasms_safely(callable $fn)
{
    try {
        $fn();
    } catch (\Throwable $e) {
        logActivity('Surokkha SMS error: ' . $e->getMessage());
    }
}

add_hook('ClientAdd', 1, function ($vars) {
    surokkhasms_safely(function () use ($vars) {
        surokkhasms_dispatch('client_add', (int) ($vars['client_id'] ?? $vars['userid'] ?? 0));
    });
});

add_hook('InvoiceCreated', 1, function ($vars) {
    surokkhasms_safely(function () use ($vars) {
        list($userId, $data) = surokkhasms_invoice_vars((int) $vars['invoiceid']);
        if ($userId) {
            surokkhasms_dispatch('invoice_created', $userId, $data);
        }
    });
});

add_hook('InvoicePaid', 1, function ($vars) {
    surokkhasms_safely(function () use ($vars) {
        list($userId, $data) = surokkhasms_invoice_vars((int) $vars['invoiceid']);
        if ($userId) {
            surokkhasms_dispatch('invoice_paid', $userId, $data);
        }
    });
});

add_hook('InvoicePaymentReminder', 1, function ($vars) {
    surokkhasms_safely(function () use ($vars) {
        list($userId, $data) = surokkhasms_invoice_vars((int) $vars['invoiceid']);
        if ($userId) {
            surokkhasms_dispatch('invoice_reminder', $userId, $data);
        }
    });
});

$surokkhasmsService = function ($event) {
    return function ($vars) use ($event) {
        surokkhasms_safely(function () use ($vars, $event) {
            $p = $vars['params'] ?? [];
            $service = Capsule::table('tblhosting')
                ->join('tblproducts', 'tblproducts.id', '=', 'tblhosting.packageid')
                ->where('tblhosting.id', (int) ($p['serviceid'] ?? 0))
                ->first(['tblhosting.userid', 'tblhosting.domain', 'tblproducts.name']);
            if ($service) {
                surokkhasms_dispatch($event, (int) $service->userid, [
                    'product' => $service->name . ($service->domain ? ' (' . $service->domain . ')' : ''),
                    'domain'  => (string) $service->domain,
                ]);
            }
        });
    };
};
add_hook('AfterModuleCreate', 1, $surokkhasmsService('service_created'));
add_hook('AfterModuleSuspend', 1, $surokkhasmsService('service_suspend'));

add_hook('TicketAdminReply', 1, function ($vars) {
    surokkhasms_safely(function () use ($vars) {
        $ticket = Capsule::table('tbltickets')->where('id', (int) $vars['ticketid'])->first(['userid', 'tid', 'title']);
        if ($ticket && $ticket->userid) {
            surokkhasms_dispatch('ticket_reply', (int) $ticket->userid, ['ticketid' => $ticket->tid, 'subject' => $ticket->title]);
        }
    });
});

add_hook('TicketOpen', 1, function ($vars) {
    surokkhasms_safely(function () use ($vars) {
        surokkhasms_dispatch('admin_ticket', (int) ($vars['userid'] ?? 0), [
            'ticketid' => $vars['ticketmask'] ?? $vars['ticketid'],
            'subject'  => $vars['subject'] ?? '',
        ]);
    });
});

add_hook('AfterShoppingCartCheckout', 1, function ($vars) {
    surokkhasms_safely(function () use ($vars) {
        $order = Capsule::table('tblorders')->where('id', (int) $vars['OrderID'])->first(['userid', 'ordernum', 'amount']);
        if ($order) {
            surokkhasms_dispatch('admin_order', (int) $order->userid, [
                'orderid' => $order->ordernum ?: $vars['OrderID'],
                'total'   => number_format((float) ($vars['TotalDue'] ?? $order->amount), 2),
            ]);
        }
    });
});
