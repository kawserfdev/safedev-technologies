<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\InqordHomeContent;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class InqordHomeController extends Controller
{
    public function __construct(private InqordHomeContent $content)
    {
    }

    public function edit(string $section = 'general')
    {
        $schema = $this->content->schema();
        abort_unless(isset($schema[$section]), 404);

        return view('admin.inqord-home.edit', [
            'schema' => $schema,
            'section' => $section,
            'data' => $this->content->all()[$section],
            'iq' => $this->content,
        ]);
    }

    public function update(Request $request, string $section)
    {
        $schema = $this->content->schema();
        abort_unless(isset($schema[$section]), 404);

        $posted = (array) $request->input('f', []);
        $removes = (array) $request->input('rm', []);
        $files = $request->allFiles()['up'] ?? [];
        $libraryUps = (array) $request->input('library_up', []);

        $clean = function (array $field, $value, string $key) use ($removes, $files, $libraryUps) {
            switch ($field['type']) {
                case 'toggle':
                    return $value === '1' ? '1' : '0';
                case 'color':
                    return preg_match('/^#[0-9a-fA-F]{3,8}$/', (string) $value) ? (string) $value : ($field['default'] ?? '');
                case 'image':
                    if (!empty($removes[$key])) {
                        return '';
                    }
                    $file = $files[$key] ?? null;
                    if ($file instanceof UploadedFile && ($stored = $this->content->storeUpload($file))) {
                        return $stored;
                    }
                    $libraryPath = trim((string) ($libraryUps[$key] ?? ''));
                    if ($libraryPath !== '' && ($stored = $this->content->storeFromLibraryPath($libraryPath))) {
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

        return $this->content->save($section, $values)
            ? back()->with('success', 'সেভ হয়েছে।')
            : back()->withErrors('সেভ করা যায়নি — storage/app ফোল্ডারে লেখার অনুমতি দেখুন।');
    }

    public function reset(string $section)
    {
        $defaults = $this->content->defaults();
        abort_unless(isset($defaults[$section]), 404);
        $this->content->save($section, $defaults[$section]);

        return back()->with('success', 'ডিফল্ট (ডেমোর) লেখা ও ছবিতে ফেরত নেওয়া হয়েছে।');
    }
}
