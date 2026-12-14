<?php
require dirname(__DIR__) . '/inc/site.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_name('itfirm_admin');
session_start();

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

function check_csrf(): void
{
    if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Session expired. Please go back and try again.');
    }
}

function go(string $query, string $flash = ''): void
{
    if ($flash !== '') {
        $_SESSION['flash'] = $flash;
    }
    header('Location: ./' . $query);
    exit;
}

function preview_src(string $path): string
{
    if ($path === '') {
        return '';
    }
    return preg_match('#^(https?:)?//#i', $path) ? $path : '../' . ltrim($path, '/');
}

$hash = admin_password_hash();
$action = $_POST['action'] ?? '';

/* ---------- First-time setup ---------- */
if ($hash === null) {
    $error = '';
    if ($action === 'setup') {
        check_csrf();
        $pass = (string) ($_POST['password'] ?? '');
        if (strlen($pass) < 8) {
            $error = 'পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।';
        } elseif ($pass !== ($_POST['password2'] ?? '')) {
            $error = 'দুইটা পাসওয়ার্ড মেলেনি।';
        } elseif (set_admin_password($pass)) {
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            go('', 'পাসওয়ার্ড সেট হয়েছে। স্বাগতম!');
        } else {
            $error = 'data ফোল্ডারে লেখা যাচ্ছে না।';
        }
    }
    $page = 'setup';
}

/* ---------- Login / logout ---------- */
elseif (empty($_SESSION['admin'])) {
    $error = '';
    if ($action === 'login') {
        check_csrf();
        $_SESSION['attempts'] = array_filter($_SESSION['attempts'] ?? [], fn ($t) => $t > time() - 900);
        if (count($_SESSION['attempts']) >= 8) {
            $error = 'অনেকবার ভুল হয়েছে। ১৫ মিনিট পর চেষ্টা করুন।';
        } elseif (password_verify((string) ($_POST['password'] ?? ''), $hash)) {
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            $_SESSION['attempts'] = [];
            go('');
        } else {
            $_SESSION['attempts'][] = time();
            $error = 'পাসওয়ার্ড ভুল।';
        }
    }
    $page = 'login';
}

/* ---------- Logged in ---------- */
else {
    $schema = schema();
    $section = $_GET['s'] ?? 'general';
    if (!isset($schema[$section]) && !in_array($section, ['messages', 'password'], true)) {
        $section = 'general';
    }

    if ($action === 'logout') {
        check_csrf();
        session_destroy();
        go('');
    }

    if ($action === 'save' && isset($schema[$section])) {
        check_csrf();
        $posted = $_POST['f'] ?? [];
        $uploads = $_FILES['up'] ?? null;
        $removes = $_POST['rm'] ?? [];

        $fileFor = function (string $key) use ($uploads): ?array {
            if (!$uploads || !isset($uploads['name'][$key])) {
                return null;
            }
            return [
                'name' => $uploads['name'][$key], 'type' => $uploads['type'][$key], 'tmp_name' => $uploads['tmp_name'][$key],
                'error' => $uploads['error'][$key], 'size' => $uploads['size'][$key],
            ];
        };

        $clean = function (array $field, $value, string $key) use (&$fileFor, $removes) {
            switch ($field['type']) {
                case 'toggle':
                    return $value === '1' ? '1' : '0';
                case 'color':
                    return preg_match('/^#[0-9a-fA-F]{3,8}$/', (string) $value) ? (string) $value : ($field['default'] ?? '');
                case 'image':
                    if (!empty($removes[$key])) {
                        return '';
                    }
                    $file = $fileFor($key);
                    if ($file && ($stored = store_upload($file))) {
                        return $stored;
                    }
                    $value = trim((string) $value);
                    return preg_match('/^\s*(javascript|data|vbscript):/i', $value) ? '' : mb_substr($value, 0, 500);
                case 'textarea':
                    return mb_substr(str_replace("\r\n", "\n", (string) $value), 0, 10000);
                default:
                    return mb_substr(trim((string) $value), 0, 2000);
            }
        };

        $values = [];
        foreach ($schema[$section]['fields'] as $name => $field) {
            if ($field['type'] === 'repeater') {
                $rows = [];
                foreach ((array) ($posted[$name] ?? []) as $rowKey => $row) {
                    $rowKey = preg_replace('/[^a-z0-9]/i', '', (string) $rowKey);
                    $item = [];
                    foreach ($field['fields'] as $sub => $subField) {
                        $item[$sub] = $clean($subField, $row[$sub] ?? '', "$name.$rowKey.$sub");
                    }
                    $rows[] = $item;
                }
                $values[$name] = $rows;
            } else {
                $values[$name] = $clean($field, $posted[$name] ?? '', $name);
            }
        }

        save_section($section, $values)
            ? go('?s=' . $section, 'সেভ হয়েছে।')
            : go('?s=' . $section, '!সেভ করা যায়নি — data ফোল্ডারে লেখার অনুমতি দেখুন।');
    }

    if ($action === 'reset' && isset($schema[$section])) {
        check_csrf();
        $defaults = defaults();
        save_section($section, $defaults[$section]);
        go('?s=' . $section, 'ডিফল্ট লেখায় ফেরত নেওয়া হয়েছে।');
    }

    if ($section === 'messages' && in_array($action, ['delete_msg', 'read_msg'], true)) {
        check_csrf();
        $id = (string) ($_POST['id'] ?? '');
        $all = messages();
        foreach ($all as $i => $m) {
            if (($m['id'] ?? '') === $id) {
                if ($action === 'delete_msg') {
                    unset($all[$i]);
                } else {
                    $all[$i]['read'] = true;
                }
            }
        }
        write_json(MESSAGES_FILE, array_values($all));
        go('?s=messages');
    }

    if ($section === 'password' && $action === 'password') {
        check_csrf();
        if (!password_verify((string) ($_POST['current'] ?? ''), $hash)) {
            go('?s=password', '!বর্তমান পাসওয়ার্ড ভুল।');
        }
        $new = (string) ($_POST['password'] ?? '');
        if (strlen($new) < 8 || $new !== ($_POST['password2'] ?? '')) {
            go('?s=password', '!নতুন পাসওয়ার্ড কমপক্ষে ৮ অক্ষর এবং দুইবার একই হতে হবে।');
        }
        set_admin_password($new);
        go('?s=password', 'পাসওয়ার্ড বদলানো হয়েছে।');
    }

    $page = 'panel';
    $data = content();
    $unread = count(array_filter(messages(), fn ($m) => empty($m['read'])));
}

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$csrf = $_SESSION['csrf'];

/* ---------- Field renderer ---------- */
function render_field(string $name, array $field, $value, string $inputName, string $fileKey): void
{
    $id = 'fld_' . preg_replace('/[^a-z0-9]/i', '_', $inputName);
    echo '<div class="field field-' . $field['type'] . '">';
    if ($field['type'] !== 'toggle') {
        echo '<label for="' . $id . '">' . e($field['label']) . '</label>';
    }
    switch ($field['type']) {
        case 'textarea':
            $rows = max(2, min(8, substr_count((string) $value, "\n") + 2));
            echo '<textarea id="' . $id . '" name="' . e($inputName) . '" rows="' . $rows . '">' . e($value) . '</textarea>';
            break;
        case 'color':
            echo '<div class="color-row"><input type="color" id="' . $id . '" name="' . e($inputName) . '" value="' . e($value) . '"><code>' . e($value) . '</code></div>';
            break;
        case 'toggle':
            echo '<label class="switch"><input type="hidden" name="' . e($inputName) . '" value="0"><input type="checkbox" name="' . e($inputName) . '" value="1"' . ($value === '1' ? ' checked' : '') . '><span></span>' . e($field['label']) . '</label>';
            break;
        case 'image':
            $src = preview_src((string) $value);
            echo '<div class="img-field">';
            echo '<div class="img-preview">' . ($src !== '' ? '<img src="' . e($src) . '" alt="">' : '<span>ছবি নেই</span>') . '</div>';
            echo '<div class="img-controls">';
            echo '<input type="hidden" name="' . e($inputName) . '" value="' . e($value) . '">';
            echo '<input type="file" name="up[' . e($fileKey) . ']" accept="image/*">';
            if ($value !== '') {
                echo '<label class="rm"><input type="checkbox" name="rm[' . e($fileKey) . ']" value="1"> ছবি মুছে ফেলুন</label>';
            }
            echo '</div></div>';
            break;
        default:
            echo '<input type="text" id="' . $id . '" name="' . e($inputName) . '" value="' . e($value) . '">';
    }
    echo '</div>';
}

function render_row(string $name, array $field, array $row, string $rowKey, int $index): void
{
    echo '<div class="rep-row" data-key="' . e($rowKey) . '">';
    echo '<div class="rep-head"><b>#<span class="rep-no">' . ($index + 1) . '</span></b>';
    echo '<div class="rep-actions"><button type="button" class="mini" data-move="-1" title="উপরে">▲</button><button type="button" class="mini" data-move="1" title="নিচে">▼</button><button type="button" class="mini danger" data-remove title="মুছুন">✕</button></div></div>';
    echo '<div class="rep-body">';
    foreach ($field['fields'] as $sub => $subField) {
        render_field($sub, $subField, $row[$sub] ?? '', "f[$name][$rowKey][$sub]", "$name.$rowKey.$sub");
    }
    echo '</div></div>';
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>এডমিন প্যানেল</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css?v=<?= is_file(__DIR__ . '/admin.css') ? filemtime(__DIR__ . '/admin.css') : 1 ?>">
</head>
<body class="page-<?= $page ?>">

<?php if ($page === 'setup' || $page === 'login'): ?>
    <div class="auth">
        <form method="post" class="auth-box">
            <h1><?= $page === 'setup' ? 'এডমিন পাসওয়ার্ড সেট করুন' : 'এডমিন লগইন' ?></h1>
            <?php if ($page === 'setup'): ?><p class="muted">প্রথমবার ঢুকছেন। একটা শক্ত পাসওয়ার্ড দিন (কমপক্ষে ৮ অক্ষর)।</p><?php endif; ?>
            <?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="action" value="<?= $page ?>">
            <label>পাসওয়ার্ড<input type="password" name="password" required autofocus autocomplete="<?= $page === 'setup' ? 'new-password' : 'current-password' ?>"></label>
            <?php if ($page === 'setup'): ?><label>আবার লিখুন<input type="password" name="password2" required autocomplete="new-password"></label><?php endif; ?>
            <button type="submit" class="btn"><?= $page === 'setup' ? 'সেভ করুন' : 'লগইন' ?></button>
            <a href="../" class="back">← ওয়েবসাইটে ফিরে যান</a>
        </form>
    </div>
<?php else: ?>
    <header class="top">
        <button class="menu-toggle" id="menuToggle" aria-label="মেনু">☰</button>
        <strong>ওয়েবসাইট এডমিন</strong>
        <div class="top-actions">
            <a href="../" target="_blank" class="btn btn-light">সাইট দেখুন ↗</a>
            <form method="post"><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="logout"><button class="btn btn-light">লগআউট</button></form>
        </div>
    </header>
    <div class="layout">
        <nav class="side" id="side">
            <?php foreach ($schema as $key => $sec): ?>
                <a href="?s=<?= $key ?>" class="<?= $section === $key ? 'active' : '' ?>"><?= e($sec['title']) ?></a>
            <?php endforeach; ?>
            <hr>
            <a href="?s=messages" class="<?= $section === 'messages' ? 'active' : '' ?>">মেসেজ ও কোট <?= $unread ? '<span class="badge">' . $unread . '</span>' : '' ?></a>
            <a href="?s=password" class="<?= $section === 'password' ? 'active' : '' ?>">পাসওয়ার্ড</a>
        </nav>

        <main class="main">
            <?php if ($flash): $bad = str_starts_with($flash, '!'); ?>
                <div class="alert <?= $bad ? 'err' : 'ok' ?>"><?= e(ltrim($flash, '!')) ?></div>
            <?php endif; ?>

            <?php if (isset($schema[$section])): $sec = $schema[$section]; ?>
                <h1><?= e($sec['title']) ?></h1>
                <p class="muted">টাইটেলে কোনো শব্দ <code>[এভাবে]</code> লিখলে সেটা থিমের রঙে হাইলাইট হবে। নতুন লাইনের জন্য Enter চাপুন।</p>
                <form method="post" enctype="multipart/form-data" class="editor">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="save">
                    <?php foreach ($sec['fields'] as $name => $field): $value = $data[$section][$name] ?? ''; ?>
                        <?php if ($field['type'] === 'repeater'): ?>
                            <fieldset class="repeater" data-name="<?= e($name) ?>">
                                <legend><?= e($field['label']) ?></legend>
                                <?php if (!empty($field['hint'])): ?><p class="hint"><?= e($field['hint']) ?></p><?php endif; ?>
                                <div class="rep-list">
                                    <?php foreach (array_values((array) $value) as $i => $row): render_row($name, $field, (array) $row, 'r' . $i, $i); endforeach; ?>
                                </div>
                                <template><?php render_row($name, $field, [], '__KEY__', 0); ?></template>
                                <button type="button" class="btn btn-light add-row">+ নতুন যোগ করুন</button>
                            </fieldset>
                        <?php else: ?>
                            <?php render_field($name, $field, $value, "f[$name]", $name); ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <div class="save-bar">
                        <button type="submit" class="btn">সেভ করুন</button>
                    </div>
                </form>
                <form method="post" class="reset-form" onsubmit="return confirm('এই সেকশনের সব লেখা ও ছবি ডিফল্টে ফেরত যাবে। নিশ্চিত?');">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="reset">
                    <button class="link-danger">ডিফল্টে ফেরত নিন</button>
                </form>

            <?php elseif ($section === 'messages'): $all = messages(); ?>
                <h1>মেসেজ ও কোট রিকোয়েস্ট</h1>
                <?php if (!$all): ?><p class="muted">এখনো কোনো মেসেজ আসেনি।</p><?php endif; ?>
                <div class="messages">
                    <?php foreach ($all as $m): ?>
                        <article class="msg <?= empty($m['read']) ? 'unread' : '' ?>">
                            <div class="msg-head">
                                <span class="tag"><?= ($m['type'] ?? '') === 'newsletter' ? 'নিউজলেটার' : 'কোট রিকোয়েস্ট' ?></span>
                                <time><?= e($m['time'] ?? '') ?></time>
                            </div>
                            <?php if (($m['type'] ?? '') === 'newsletter'): ?>
                                <p><b><?= e($m['email'] ?? '') ?></b></p>
                            <?php else: ?>
                                <h3><?= e($m['name'] ?? '') ?> <?= !empty($m['company']) ? '<small>— ' . e($m['company']) . '</small>' : '' ?></h3>
                                <dl>
                                    <dt>ফোন</dt><dd><a href="tel:<?= e($m['phone'] ?? '') ?>"><?= e($m['phone'] ?? '') ?></a> · <a target="_blank" rel="noopener" href="https://wa.me/<?= e(preg_replace('/\D/', '', $m['phone'] ?? '')) ?>">WhatsApp</a></dd>
                                    <?php foreach (['email' => 'ইমেইল', 'website' => 'ওয়েবসাইট', 'service' => 'সার্ভিস', 'budget' => 'বাজেট', 'start' => 'শুরু'] as $k => $label): if (!empty($m[$k])): ?>
                                        <dt><?= $label ?></dt><dd><?= e($m[$k]) ?></dd>
                                    <?php endif; endforeach; ?>
                                </dl>
                                <?php if (!empty($m['message'])): ?><p class="msg-body"><?= nl2br(e($m['message'])) ?></p><?php endif; ?>
                            <?php endif; ?>
                            <div class="msg-actions">
                                <?php if (empty($m['read'])): ?>
                                <form method="post"><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="read_msg"><input type="hidden" name="id" value="<?= e($m['id'] ?? '') ?>"><button class="btn btn-light">পড়া হয়েছে</button></form>
                                <?php endif; ?>
                                <form method="post" onsubmit="return confirm('মুছে ফেলবেন?');"><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="delete_msg"><input type="hidden" name="id" value="<?= e($m['id'] ?? '') ?>"><button class="link-danger">মুছুন</button></form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

            <?php else: ?>
                <h1>পাসওয়ার্ড বদলান</h1>
                <form method="post" class="editor narrow">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="password">
                    <div class="field"><label>বর্তমান পাসওয়ার্ড</label><input type="password" name="current" required autocomplete="current-password"></div>
                    <div class="field"><label>নতুন পাসওয়ার্ড (কমপক্ষে ৮ অক্ষর)</label><input type="password" name="password" required autocomplete="new-password"></div>
                    <div class="field"><label>নতুন পাসওয়ার্ড আবার</label><input type="password" name="password2" required autocomplete="new-password"></div>
                    <button type="submit" class="btn">বদলান</button>
                </form>
            <?php endif; ?>
        </main>
    </div>
    <script src="admin.js?v=<?= is_file(__DIR__ . '/admin.js') ? filemtime(__DIR__ . '/admin.js') : 1 ?>"></script>
<?php endif; ?>
</body>
</html>
