<?php
/**
 * Surokkha IT — Support Desk (drop-in page)
 *
 * Put this folder anywhere in your script, set the license key below and open
 * support-desk.php in the browser. Protect it with your own admin login:
 *   - EITHER include your admin auth check in SUPPORT_DESK_AUTH_FILE,
 *   - OR set SUPPORT_DESK_PASSWORD so the page asks for a password.
 */

// ===================== SETTINGS =====================
define('SUPPORT_LICENSE_KEY', 'PUT-YOUR-LICENSE-KEY-HERE');
define('SUPPORT_DESK_PASSWORD', '');          // e.g. 'my-strong-password' (leave empty if you use SUPPORT_DESK_AUTH_FILE)
define('SUPPORT_DESK_AUTH_FILE', '');         // e.g. __DIR__ . '/../admin/auth-check.php'
define('SUPPORT_CONTACT_NAME', '');           // shown to support with every ticket (optional)
define('SUPPORT_CONTACT_EMAIL', '');          // where you want to be reachable (optional)
// ====================================================

require __DIR__ . '/SurokkhaSupport.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (SUPPORT_DESK_AUTH_FILE !== '') {
    require SUPPORT_DESK_AUTH_FILE;
} elseif (SUPPORT_DESK_PASSWORD === '') {
    http_response_code(403);
    exit('Support desk is locked. Set SUPPORT_DESK_PASSWORD or SUPPORT_DESK_AUTH_FILE in support-desk.php.');
}

function h($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function desk_url(array $q = []) { return strtok($_SERVER['REQUEST_URI'], '?') . ($q ? '?' . http_build_query($q) : ''); }
function when($iso) { return $iso ? date('d M Y, h:i A', strtotime($iso)) : ''; }

if (empty($_SESSION['sd_csrf'])) {
    $_SESSION['sd_csrf'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['sd_csrf'];
$flash = null;
$error = null;

// optional password gate
if (SUPPORT_DESK_AUTH_FILE === '' && empty($_SESSION['sd_auth'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['desk_password'])
        && hash_equals((string) SUPPORT_DESK_PASSWORD, (string) $_POST['desk_password'])) {
        session_regenerate_id(true);
        $_SESSION['sd_auth'] = true;
        header('Location: ' . desk_url());
        exit;
    }
    $locked = true;
}

$support = new SurokkhaSupport(SUPPORT_LICENSE_KEY);
$view = isset($_GET['ticket']) ? 'ticket' : (isset($_GET['new']) ? 'new' : 'list');

if (empty($locked) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        if (!hash_equals($csrf, (string) ($_POST['_csrf'] ?? ''))) {
            throw new SurokkhaSupportException('Session expired. Please try again.');
        }
        if ($action === 'create') {
            $t = $support->create($_POST['subject'] ?? '', $_POST['message'] ?? '', $_POST['priority'] ?? 'medium',
                SUPPORT_CONTACT_NAME ?: null, SUPPORT_CONTACT_EMAIL ?: null);
            header('Location: ' . desk_url(['ticket' => $t['id'], 'created' => 1]));
            exit;
        }
        if ($action === 'reply') {
            $support->reply((int) $_POST['ticket_id'], $_POST['message'] ?? '', SUPPORT_CONTACT_NAME ?: null);
            header('Location: ' . desk_url(['ticket' => (int) $_POST['ticket_id']]) . '#bottom');
            exit;
        }
        if ($action === 'close') {
            $support->close((int) $_POST['ticket_id']);
            header('Location: ' . desk_url(['ticket' => (int) $_POST['ticket_id']]));
            exit;
        }
    } catch (SurokkhaSupportException $e) {
        $error = $e->getMessage();
        $view = $action === 'create' ? 'new' : $view;
    }
}

$data = [];
if (empty($locked)) {
    try {
        $data['status'] = $support->status();
        if ($view === 'list') {
            $data['tickets'] = $support->tickets();
        } elseif ($view === 'ticket') {
            $data += $support->ticket((int) $_GET['ticket']);
            if (!empty($_GET['created'])) {
                $flash = 'Your ticket has been submitted. Our support team will reply soon.';
            }
        }
    } catch (SurokkhaSupportException $e) {
        $error = $error ?: $e->getMessage();
        if ($view === 'ticket') {
            $view = 'list';
            $data['tickets'] = [];
        }
    }
}

$statusLabels = ['pending' => 'Waiting for support', 'open' => 'Open', 'replied' => 'Support replied', 'closed' => 'Closed'];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Support Desk</title>
<style>
*{box-sizing:border-box}body{margin:0;font-family:system-ui,-apple-system,'Segoe UI',Arial,sans-serif;background:#f1f5f9;color:#0f172a;font-size:14px}
a{color:#2563eb;text-decoration:none}.wrap{max-width:960px;margin:0 auto;padding:24px 16px 60px}
.top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px}
.top h1{font-size:22px;margin:0}.muted{color:#64748b}
.card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:18px 20px;margin-bottom:16px}
.btn{display:inline-block;border:0;border-radius:10px;padding:10px 18px;font:inherit;font-weight:600;cursor:pointer;background:#2563eb;color:#fff}
.btn.light{background:#e2e8f0;color:#0f172a}.btn.danger{background:#fee2e2;color:#b91c1c}
.pill{display:inline-block;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600}
.s-pending,.s-open{background:#fef3c7;color:#92400e}.s-replied{background:#dcfce7;color:#166534}.s-closed{background:#e2e8f0;color:#475569}
.p-high{background:#fee2e2;color:#b91c1c}.p-medium{background:#e0e7ff;color:#3730a3}.p-low{background:#f1f5f9;color:#475569}
.lic{display:flex;align-items:center;gap:10px;flex-wrap:wrap}.ok{color:#15803d}.bad{color:#b91c1c}
table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:12px 10px;border-bottom:1px solid #eef2f7;vertical-align:top}th{font-size:12px;color:#64748b;text-transform:uppercase}
tr:hover td{background:#f8fafc}
label{display:block;font-weight:600;margin:0 0 6px}input,select,textarea{width:100%;border:1px solid #cbd5e1;border-radius:10px;padding:10px 12px;font:inherit;background:#fff}
textarea{min-height:140px;resize:vertical}.field{margin-bottom:14px}.row{display:grid;grid-template-columns:2fr 1fr;gap:14px}
.alert{border-radius:10px;padding:12px 14px;margin-bottom:16px}.alert.err{background:#fef2f2;color:#991b1b;border:1px solid #fecaca}.alert.okk{background:#f0fdf4;color:#166534;border:1px solid #bbf7d0}
.msg{display:flex;margin-bottom:14px}.msg.support{justify-content:flex-start}.msg.customer{justify-content:flex-end}
.bubble{max-width:78%;border-radius:14px;padding:12px 14px;white-space:pre-wrap;word-break:break-word;line-height:1.55}
.support .bubble{background:#eef2ff;border:1px solid #c7d2fe}.customer .bubble{background:#2563eb;color:#fff}
.meta{font-size:11.5px;opacity:.75;margin-top:6px}.empty{text-align:center;padding:40px 10px;color:#64748b}
@media (max-width:640px){.row{grid-template-columns:1fr}.bubble{max-width:92%}.hide-sm{display:none}}
</style>
</head>
<body>
<div class="wrap">
<?php if (!empty($locked)): ?>
    <div class="card" style="max-width:380px;margin:60px auto">
        <h1 style="font-size:20px;margin:0 0 14px">Support Desk</h1>
        <form method="post">
            <div class="field"><label>Password</label><input type="password" name="desk_password" autofocus required></div>
            <button class="btn" type="submit">Unlock</button>
        </form>
    </div>
<?php else: ?>
    <div class="top">
        <div>
            <h1>Support Desk</h1>
            <div class="muted">Tickets go straight to our support team — <?= h($support->domain()) ?></div>
        </div>
        <div>
            <?php if ($view !== 'list'): ?><a class="btn light" href="<?= h(desk_url()) ?>">&larr; All tickets</a><?php endif; ?>
            <?php if ($view !== 'new'): ?><a class="btn" href="<?= h(desk_url(['new' => 1])) ?>">+ New ticket</a><?php endif; ?>
        </div>
    </div>

    <?php if (!empty($data['status'])): $lic = $data['status']['license']; ?>
        <div class="card lic">
            <strong>License:</strong>
            <span class="<?= $lic['valid'] ? 'ok' : 'bad' ?>"><?= $lic['valid'] ? '&#10004; Active' : '&#9888; ' . h($lic['state']) ?></span>
            <span class="muted"><?= h($lic['product'] ?: '') ?> · expires: <?= h($lic['expiry_date']) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($error): ?><div class="alert err"><?= h($error) ?></div><?php endif; ?>
    <?php if ($flash): ?><div class="alert okk"><?= h($flash) ?></div><?php endif; ?>

    <?php if ($view === 'new'): ?>
        <div class="card">
            <form method="post">
                <input type="hidden" name="_csrf" value="<?= h($csrf) ?>">
                <input type="hidden" name="action" value="create">
                <div class="row">
                    <div class="field"><label>Subject</label><input name="subject" maxlength="200" required value="<?= h($_POST['subject'] ?? '') ?>"></div>
                    <div class="field"><label>Priority</label>
                        <select name="priority">
                            <?php foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $k => $v): ?>
                                <option value="<?= $k ?>" <?= ($_POST['priority'] ?? 'medium') === $k ? 'selected' : '' ?>><?= $v ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="field"><label>Describe the problem</label><textarea name="message" maxlength="10000" required><?= h($_POST['message'] ?? '') ?></textarea></div>
                <button class="btn" type="submit">Submit ticket</button>
            </form>
        </div>

    <?php elseif ($view === 'ticket' && !empty($data['ticket'])): $t = $data['ticket']; ?>
        <div class="card">
            <div class="top" style="margin:0">
                <div>
                    <h1 style="font-size:18px">#<?= (int) $t['id'] ?> — <?= h($t['subject']) ?></h1>
                    <span class="pill s-<?= h($t['status']) ?>"><?= h($statusLabels[$t['status']] ?? $t['status']) ?></span>
                    <span class="pill p-<?= h($t['priority']) ?>"><?= h(ucfirst($t['priority'])) ?></span>
                </div>
                <?php if ($t['status'] !== 'closed'): ?>
                    <form method="post" onsubmit="return confirm('Close this ticket?')">
                        <input type="hidden" name="_csrf" value="<?= h($csrf) ?>">
                        <input type="hidden" name="action" value="close">
                        <input type="hidden" name="ticket_id" value="<?= (int) $t['id'] ?>">
                        <button class="btn danger" type="submit">Close ticket</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <div class="card">
            <?php foreach ($data['messages'] as $m): ?>
                <div class="msg <?= $m['from'] === 'support' ? 'support' : 'customer' ?>">
                    <div class="bubble"><?= h($m['message']) ?><div class="meta"><?= h($m['author']) ?> · <?= h(when($m['created_at'])) ?></div></div>
                </div>
            <?php endforeach; ?>
            <div id="bottom"></div>
        </div>
        <div class="card">
            <form method="post">
                <input type="hidden" name="_csrf" value="<?= h($csrf) ?>">
                <input type="hidden" name="action" value="reply">
                <input type="hidden" name="ticket_id" value="<?= (int) $t['id'] ?>">
                <div class="field"><label><?= $t['status'] === 'closed' ? 'Reply (re-opens the ticket)' : 'Your reply' ?></label><textarea name="message" maxlength="10000" required></textarea></div>
                <button class="btn" type="submit">Send reply</button>
            </form>
        </div>

    <?php else: ?>
        <div class="card" style="padding:6px 8px">
            <?php if (empty($data['tickets'])): ?>
                <div class="empty">No tickets yet. Need help? <a href="<?= h(desk_url(['new' => 1])) ?>">Open a ticket</a>.</div>
            <?php else: ?>
                <table>
                    <thead><tr><th>#</th><th>Subject</th><th>Status</th><th class="hide-sm">Priority</th><th class="hide-sm">Updated</th></tr></thead>
                    <tbody>
                    <?php foreach ($data['tickets'] as $t): ?>
                        <tr>
                            <td>#<?= (int) $t['id'] ?></td>
                            <td><a href="<?= h(desk_url(['ticket' => $t['id']])) ?>"><?= h($t['subject']) ?></a>
                                <?php if ($t['awaiting'] === 'customer' && $t['status'] !== 'closed'): ?><br><small class="ok">New reply from support</small><?php endif; ?></td>
                            <td><span class="pill s-<?= h($t['status']) ?>"><?= h($statusLabels[$t['status']] ?? $t['status']) ?></span></td>
                            <td class="hide-sm"><span class="pill p-<?= h($t['priority']) ?>"><?= h(ucfirst($t['priority'])) ?></span></td>
                            <td class="hide-sm muted"><?= h(when($t['updated_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
</div>
</body>
</html>
