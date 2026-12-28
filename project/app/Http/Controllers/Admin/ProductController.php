<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Services\SiteVisitTracker;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:admin', 'admin.otp']);
    }

    // ১. ডাটাটেবল (আগের মতোই)
    public function datatables()
    {
        $datas = Product::orderBy('id', 'desc');
        $productIds = Product::pluck('id')->map(fn ($id) => (int) $id)->all();
        $viewStats = SiteVisitTracker::productViewStats($productIds);

        return DataTables::of($datas)
            ->editColumn('photo', function (Product $data) {
                $photo = $data->photo ? asset_image('assets/images/products/'.$data->photo) : asset_image('assets/images/noimage.png');
                return '<img src="' . $photo . '" width="80" class="rounded shadow-sm">';
            })
            ->editColumn('price', function (Product $data) {
                return '৳ ' . number_format($data->price, 2);
            })
            ->addColumn('status_badge', function (Product $data) {
                if ((int) $data->status === 1) {
                    return '<span class="badge badge-success" style="background:#ecfdf3;color:#15803d;border:1px solid #bbf7d0;padding:5px 10px;border-radius:999px;font-weight:700;">Published</span>';
                }
                return '<span class="badge badge-secondary" style="background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;padding:5px 10px;border-radius:999px;font-weight:700;">Hidden</span>';
            })
            ->addColumn('views', function (Product $data) use ($viewStats) {
                $total = (int) ($viewStats[$data->id]['total'] ?? 0);

                return '<div class="adm-views-badge" title="' . e(__('Total page views')) . '">'
                    . '<i class="fas fa-eye"></i>'
                    . '<strong>' . number_format($total) . '</strong>'
                    . '</div>';
            })
            ->addColumn('traffic_sources', function (Product $data) use ($viewStats) {
                $sources = $viewStats[$data->id]['sources'] ?? [];
                $total = (int) ($viewStats[$data->id]['total'] ?? 0);

                return SiteVisitTracker::renderTrafficSourcesHtml($sources, $data->name, $total);
            })
            ->addColumn('action', function (Product $data) {
                return '<div class="btn-group btn-group-sm">
                            <a href="' . route('admin.products.edit', $data->id) . '" class="btn btn-info shadow-sm"><i class="fas fa-edit"></i> এডিট</a>
                            <button type="button" data-href="' . route('admin.products.destroy', $data->id) . '" class="btn btn-danger shadow-sm ml-1" data-toggle="modal" data-target="#confirm-delete"><i class="fas fa-trash"></i> ডিলিট</button>
                        </div>';
            })
            ->rawColumns(['photo', 'status_badge', 'views', 'traffic_sources', 'action'])
            ->make(true);
    }

    public function index()
    {
        $productIds = Product::pluck('id')->map(fn ($id) => (int) $id)->all();
        $viewStats = SiteVisitTracker::productViewStats($productIds);
        $totalViews = array_sum(array_column($viewStats, 'total'));

        return view('admin.product.index', compact('totalViews'));
    }

    public function create() {
        return view('admin.product.create');
    }

    // ২. স্টোর মেথড (SEO লজিক সহ)
    public function store(Request $request) {
        $request->validate([
            'name'  => 'required|unique:products,name',
            'slug'  => 'nullable|string|max:190',
            'photo' => 'required_without:library_photo|nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'library_photo' => 'required_without:photo|nullable|string|max:500',
            'price' => 'required|numeric',
            'google_drive_file_id' => 'nullable|string|max:500',
            'google_drive_folder_id' => 'nullable|string|max:500',
            'download_limit' => 'nullable|integer|min:1|max:50',
            'tutorials' => 'nullable|array|max:30',
            'tutorials.*.title' => 'nullable|string|max:255|required_with:tutorials.*.url',
            'tutorials.*.url' => 'nullable|url|max:2048|required_with:tutorials.*.title',
            'demo_links' => 'nullable|array|max:1000',
            'demo_links.*.label' => 'nullable|string|max:1000',
            'demo_links.*.url' => 'nullable|url|max:2048',
        ]);
        $this->validateDigitalDelivery($request);

        $input = $request->all();
        unset($input['photo'], $input['library_photo']);

        $resolvedPhoto = admin_resolve_uploaded_or_library($request, 'photo', 'library_photo', 'assets/images/products');
        if ($resolvedPhoto) {
            $input['photo'] = $resolvedPhoto;
        }

        // --- SEO লজিক (নতুন প্রোডাক্টের জন্য) ---
        // যদি meta_title ফাঁকা থাকে, প্রোডাক্টের নাম ব্যবহার করো
        $input['meta_title'] = !empty($request->meta_title) ? $request->meta_title : $request->name;

        // যদি meta_keyword ফাঁকা থাকে, নামগুলোকে কমা দিয়ে আলাদা করে কিওয়ার্ড বানাও
        $input['meta_keyword'] = !empty($request->meta_keyword) ? $request->meta_keyword : str_replace(' ', ', ', $request->name);

        // যদি meta_description ফাঁকা থাকে, details থেকে ১৬০ ক্যারেক্টার নাও
        if (empty($request->meta_description)) {
            // HTML ট্যাগ রিমুভ করে ক্লিন টেক্সট নেওয়া হচ্ছে
            $clean_text = strip_tags($request->description . ' ' . $request->details);
            $input['meta_description'] = Str::limit($clean_text, 160);
        } else {
            $input['meta_description'] = $request->meta_description;
        }

        $input['slug'] = $this->resolveUniqueProductSlug($request, null, null, true);
        $input['status'] = $request->boolean('status');
        $input['is_digital'] = $request->boolean('is_digital');
        $input['require_install_domain'] = $request->boolean('require_install_domain', true);
        $input['download_limit'] = max(1, (int) $request->input('download_limit', 3));
        $input['google_drive_file_id'] = $this->resolveDriveFileId($request);
        $input['google_drive_folder_id'] = $this->resolveDriveFolderId($request);
        $input['drive_folder_access_enabled'] = $request->boolean('drive_folder_access_enabled');
        $input['digital_file_name'] = $request->input('digital_file_name');
        $input['tutorials'] = $this->normalizeTutorials($request);
        $input['demo_links'] = $this->normalizeDemoLinks($request);
        $input['demo_link'] = $input['demo_links'][0]['url'] ?? null;
        $input = array_merge($input, $this->subscriptionInput($request));

        Product::create($input);

        return redirect()->route('admin.products.index')->with('success', 'প্রোডাক্ট সফলভাবে যুক্ত হয়েছে।');
    }

    private function subscriptionInput(Request $request): array
    {
        $priceRules = [
            'setup_fee'        => 'nullable|numeric|min:0',
            'subscription_ns1' => ['nullable', 'string', 'max:255', 'regex:/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/i'],
            'subscription_ns2' => ['nullable', 'string', 'max:255', 'regex:/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/i'],
        ];
        foreach (array_keys(\App\Models\License::CYCLES) as $cycleKey) {
            $priceRules['price_'.$cycleKey] = 'nullable|numeric|min:0';
        }
        $request->validate($priceRules);

        $input = [
            'subscription_enabled' => $request->boolean('subscription_enabled'),
            'lifetime_enabled'     => false,
            'setup_fee'            => $request->filled('setup_fee') ? (float) $request->input('setup_fee') : 2200,
            'subscription_ns1'     => strtolower(trim((string) $request->input('subscription_ns1'))) ?: null,
            'subscription_ns2'     => strtolower(trim((string) $request->input('subscription_ns2'))) ?: null,
        ];
        foreach (array_keys(\App\Models\License::CYCLES) as $key) {
            $value = $request->input('price_' . $key);
            $input['price_' . $key] = is_numeric($value) && (float) $value > 0 ? (float) $value : null;
        }

        return $input;
    }

    public function edit($id) {
        $data = Product::findOrFail($id);
        return view('admin.product.edit', compact('data'));
    }

    // ৩. আপডেট মেথড (SEO লজিক সহ)
    public function update(Request $request, $id) {
        $data = Product::findOrFail($id);

        $request->validate([
            'name'  => 'required|unique:products,name,' . $id,
            'slug'  => 'nullable|string|max:190',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'library_photo' => 'nullable|string|max:500',
            'price' => 'required|numeric',
            'google_drive_file_id' => 'nullable|string|max:500',
            'google_drive_folder_id' => 'nullable|string|max:500',
            'download_limit' => 'nullable|integer|min:1|max:50',
            'tutorials' => 'nullable|array|max:30',
            'tutorials.*.title' => 'nullable|string|max:255|required_with:tutorials.*.url',
            'tutorials.*.url' => 'nullable|url|max:2048|required_with:tutorials.*.title',
            'demo_links' => 'nullable|array|max:1000',
            'demo_links.*.label' => 'nullable|string|max:1000',
            'demo_links.*.url' => 'nullable|url|max:2048',
        ]);
        $this->validateDigitalDelivery($request);

        $input = $request->all();
        unset($input['photo'], $input['library_photo']);

        $resolvedPhoto = admin_resolve_uploaded_or_library($request, 'photo', 'library_photo', 'assets/images/products', $data?->photo);
        if ($resolvedPhoto) {
            $input['photo'] = $resolvedPhoto;
        }

        // --- SEO লজিক (আপডেটের সময়) ---
        $input['meta_title'] = !empty($request->meta_title) ? $request->meta_title : $request->name;
        
        $input['meta_keyword'] = !empty($request->meta_keyword) ? $request->meta_keyword : str_replace(' ', ', ', $request->name);

        if (empty($request->meta_description)) {
            $clean_text = strip_tags($request->description . ' ' . $request->details);
            $input['meta_description'] = Str::limit($clean_text, 160);
        } else {
            $input['meta_description'] = $request->meta_description;
        }

        $input['slug'] = $this->resolveUniqueProductSlug($request, (int) $id, $data->slug, false);
        $input['status'] = $request->boolean('status');
        $input['is_digital'] = $request->boolean('is_digital');
        $input['require_install_domain'] = $request->boolean('require_install_domain');
        $input['download_limit'] = max(1, (int) $request->input('download_limit', $data->download_limit ?: 3));
        $input['google_drive_file_id'] = $this->resolveDriveFileId($request) ?: $data->google_drive_file_id;
        $input['google_drive_folder_id'] = $this->resolveDriveFolderId($request) ?: $data->google_drive_folder_id;
        $input['drive_folder_access_enabled'] = $request->boolean('drive_folder_access_enabled');
        $input['digital_file_name'] = $request->input('digital_file_name');
        $input['tutorials'] = $this->normalizeTutorials($request);
        $input['demo_links'] = $this->normalizeDemoLinks($request);
        $input['demo_link'] = $input['demo_links'][0]['url'] ?? null;
        $input = array_merge($input, $this->subscriptionInput($request));

        $data->update($input);

        return redirect()->route('admin.products.index')->with('success', 'প্রোডাক্ট সফলভাবে আপডেট হয়েছে।');
    }

    public function destroy($id) {
        $data = Product::findOrFail($id);

        // Keep buyer download links: snapshot delivery info, then null product_id on delete.
        $orders = $data->orders()->get();
        foreach ($orders as $order) {
            $order->captureProductSnapshot($data);
        }

        // Keep product image on disk when past orders still reference it in snapshot.
        if ($orders->isEmpty()) {
            admin_delete_image('assets/images/products', $data?->photo);
        }

        $data->delete();
        return redirect()->route('admin.products.index')->with('success', 'প্রোডাক্ট ডিলিট হয়েছে। ক্রেতার অর্ডার ও ডাউনলোড লিংক আগের মতোই থাকবে।');
    }

    /**
     * @param  bool  $fromNameIfEmpty  Create: empty slug → generate from name. Edit: empty slug → keep existing.
     */
    private function resolveUniqueProductSlug(
        Request $request,
        ?int $ignoreId = null,
        ?string $existingSlug = null,
        bool $fromNameIfEmpty = true
    ): string {
        $custom = trim((string) $request->input('slug', ''));

        if ($custom !== '') {
            $base = Str::slug($custom);
        } elseif (!$fromNameIfEmpty && $existingSlug) {
            // Edit: do not regenerate from name — keep current slug.
            return $existingSlug;
        } else {
            $base = Str::slug((string) $request->input('name', ''));
        }

        if ($base === '') {
            $base = $existingSlug ?: 'product-'.Str::lower(Str::random(8));
        }

        // Unchanged on edit — skip uniqueness rewrite.
        if ($ignoreId && $existingSlug && $base === $existingSlug) {
            return $existingSlug;
        }

        $slug = $base;
        $i = 2;
        while (
            Product::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    private function resolveDriveFileId(Request $request): ?string
    {
        $raw = trim((string) $request->input('google_drive_file_id', ''));
        if ($raw === '') {
            return null;
        }

        return app(\App\Services\GoogleDriveService::class)->extractFileId($raw);
    }

    private function resolveDriveFolderId(Request $request): ?string
    {
        $raw = trim((string) $request->input('google_drive_folder_id', ''));
        if ($raw === '') {
            return null;
        }

        return app(\App\Services\GoogleDriveService::class)->extractFolderId($raw);
    }

    private function validateDigitalDelivery(Request $request): void
    {
        if (!$request->boolean('is_digital')) {
            return;
        }

        $hasFile = trim((string) $request->input('google_drive_file_id', '')) !== '';
        $hasFolder = $request->boolean('drive_folder_access_enabled')
            && trim((string) $request->input('google_drive_folder_id', '')) !== '';

        if (!$hasFile && !$hasFolder) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'google_drive_file_id' => 'ডিজিটাল প্রোডাক্টের জন্য অন্তত একটি ডেলিভারি পদ্ধতি দিন: ফাইল ডাউনলোড অথবা Drive ফোল্ডার অ্যাক্সেস।',
            ]);
        }
    }

    private function normalizeTutorials(Request $request): array
    {
        return collect($request->input('tutorials', []))
            ->map(function ($tutorial) {
                return [
                    'title' => trim((string) ($tutorial['title'] ?? '')),
                    'url' => trim((string) ($tutorial['url'] ?? '')),
                ];
            })
            ->filter(fn ($tutorial) => $tutorial['title'] !== '' && $tutorial['url'] !== '')
            ->values()
            ->all();
    }

    private function normalizeDemoLinks(Request $request): array
    {
        return collect($request->input('demo_links', []))
            ->map(function ($demo) {
                return [
                    'label' => trim((string) ($demo['label'] ?? '')) ?: 'লাইভ দেখুন',
                    'url'   => trim((string) ($demo['url'] ?? '')),
                ];
            })
            ->filter(fn ($demo) => $demo['url'] !== '')
            ->values()
            ->all();
    }
}