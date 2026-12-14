<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProductOrder;
use App\Services\DigitalProductDriveAccessService;
use App\Services\GoogleDriveService;
use App\Support\AppLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class UserDigitalDownloadController extends Controller
{
    public function __construct(
        private readonly GoogleDriveService $drive
    ) {
        $this->middleware('auth');
    }

    public function index()
    {
        ProductOrder::with('product')
            ->where('user_id', Auth::id())
            ->downloadable()
            ->where('status', 'paid')
            ->whereNull('drive_access_granted_at')
            ->orderByDesc('id')
            ->limit(20)
            ->get()
            ->filter(function (ProductOrder $order) {
                $product = $order->deliveryProduct();

                return $product->hasDriveFolderAccess() || $product->hasDirectDownload();
            })
            ->take(10)
            ->each(fn (ProductOrder $order) => app(DigitalProductDriveAccessService::class)->grantForOrder($order));

        $orders = ProductOrder::with('product')
            ->where('user_id', Auth::id())
            ->downloadable()
            ->orderByDesc('id')
            ->paginate(12);

        $paidCount = ProductOrder::where('user_id', Auth::id())->downloadable()->where('status', 'paid')->count();
        $pendingCount = ProductOrder::where('user_id', Auth::id())->downloadable()->where('status', 'pending')->count();
        $availableDownloads = ProductOrder::where('user_id', Auth::id())
            ->downloadable()
            ->where('status', 'paid')
            ->get()
            ->sum(fn (ProductOrder $o) => $o->downloadsRemaining());

        return view('user.client.digital-downloads', compact('orders', 'paidCount', 'pendingCount', 'availableDownloads'));
    }

    public function tutorials(int $order)
    {
        $orderModel = $this->ownedPaidOrder($order);
        $product = $orderModel->deliveryProduct();
        $tutorials = collect($product->tutorials ?? [])
            ->filter(fn ($t) => trim((string) ($t['url'] ?? '')) !== '')
            ->values()
            ->all();

        if ($tutorials === []) {
            return redirect()
                ->route('user.digital-downloads.index')
                ->with('error', 'No video tutorials are available for this product yet.');
        }

        return view('user.client.digital-download-tutorials', [
            'order'     => $orderModel,
            'product'   => $product,
            'tutorials' => $tutorials,
        ]);
    }

    public function browse(Request $request, int $order)
    {
        $orderModel = $this->ownedPaidOrder($order);
        $product = $orderModel->deliveryProduct();

        if (!$product->hasDirectDownload() && !$product->hasDriveFolderAccess()) {
            abort(404, 'Product files not found.');
        }

        if (!$this->drive->isConfigured()) {
            return redirect()->route('user.digital-downloads.index')
                ->with('error', 'File library is temporarily unavailable. Please contact support.');
        }

        $rootFolderId = $this->rootFolderId($orderModel);
        $singleFileId = $this->singleFileId($orderModel);

        // Single-file product (no folder): show one row.
        if (!$rootFolderId && $singleFileId) {
            try {
                $meta = $this->drive->getFileMeta($singleFileId);
            } catch (\Throwable $e) {
                AppLogger::drive('error', 'Browse single file failed: '.$e->getMessage(), ['order_id' => $orderModel->id]);

                return redirect()->route('user.digital-downloads.index')
                    ->with('error', 'Could not load the file from Drive.');
            }

            $items = [[
                'id'          => $meta['id'],
                'name'        => $meta['name'],
                'mimeType'    => $meta['mimeType'],
                'is_folder'   => false,
                'size'        => $meta['size'],
                'modified_at' => null,
            ]];

            return view('user.client.digital-download-browse', [
                'order'      => $orderModel,
                'product'    => $product,
                'items'      => $items,
                'breadcrumb' => [['id' => null, 'name' => $product->name ?? 'Files']],
                'currentFolderId' => null,
                'rootFolderId'    => null,
                'isSingleFile'    => true,
            ]);
        }

        if (!$rootFolderId) {
            return redirect()->route('user.digital-downloads.index')
                ->with('error', 'No Drive folder is linked to this product.');
        }

        $requestedFolder = trim((string) $request->query('folder', ''));
        $currentFolderId = $requestedFolder !== '' ? $requestedFolder : $rootFolderId;

        if (!$this->drive->isUnderFolder($currentFolderId, $rootFolderId)) {
            abort(403, 'Invalid folder.');
        }

        $cacheKey = 'drive_folder_list_'.md5($currentFolderId);
        try {
            $items = Cache::remember($cacheKey, 120, fn () => $this->drive->listFolderChildren($currentFolderId));
        } catch (\Throwable $e) {
            AppLogger::drive('error', 'Browse folder failed: '.$e->getMessage(), [
                'order_id'  => $orderModel->id,
                'folder_id' => $currentFolderId,
            ]);

            return redirect()->route('user.digital-downloads.index')
                ->with('error', 'Could not load Drive folder contents.');
        }

        try {
            $breadcrumb = $this->drive->folderBreadcrumb(
                $currentFolderId,
                $rootFolderId,
                $product->name ?: 'Files'
            );
        } catch (\Throwable) {
            $breadcrumb = [['id' => $rootFolderId, 'name' => $product->name ?: 'Files']];
        }

        return view('user.client.digital-download-browse', [
            'order'           => $orderModel,
            'product'         => $product,
            'items'           => $items,
            'breadcrumb'      => $breadcrumb,
            'currentFolderId' => $currentFolderId,
            'rootFolderId'    => $rootFolderId,
            'isSingleFile'    => false,
        ]);
    }

    public function downloadFile(int $order, string $fileId)
    {
        $orderModel = $this->ownedPaidOrder($order);
        $product = $orderModel->deliveryProduct();

        if (!$this->drive->isConfigured()) {
            abort(503, 'Download unavailable.');
        }

        $fileId = $this->drive->extractFileId($fileId) ?: $this->drive->extractFolderId($fileId) ?: $fileId;
        $rootFolderId = $this->rootFolderId($orderModel);
        $singleFileId = $this->singleFileId($orderModel);

        $allowed = false;
        if ($singleFileId && $fileId === $singleFileId) {
            $allowed = true;
        } elseif ($rootFolderId && $this->drive->isUnderFolder($fileId, $rootFolderId)) {
            $allowed = true;
        }

        if (!$allowed) {
            abort(403, 'You do not have access to this file.');
        }

        try {
            $meta = $this->drive->getFileMeta($fileId);
        } catch (\Throwable $e) {
            abort(404, 'File not found.');
        }

        // Count only for classic per-file download products (not unlimited folder libraries).
        if (!$product->deliversViaDriveFolder() && $singleFileId) {
            if (!$orderModel->canDownload()) {
                abort(403, 'Download limit reached.');
            }
            $orderModel->increment('download_count');
        }

        // Grant viewer access to the order email, then open on Google Drive
        // (no file bytes through our hosting → no download bandwidth).
        $email = $this->drive->normalizeEmail($orderModel->customer_email)
            ?: $this->drive->normalizeEmail(Auth::user()?->email);

        if ($email === null) {
            return redirect()->route('user.digital-downloads.browse', $orderModel->id)
                ->with('error', 'Order email missing. Cannot grant Google Drive access.');
        }

        try {
            // Prefer sharing the product folder (covers nested files). Also share the file itself.
            if ($rootFolderId) {
                $this->drive->grantUserAccess(
                    $rootFolderId,
                    $email,
                    (string) config('digital_product.drive_access.role', 'reader')
                );
            }
            $this->drive->grantUserAccess(
                $fileId,
                $email,
                (string) config('digital_product.drive_access.role', 'reader')
            );

            if (! $orderModel->hasDriveAccess()) {
                $orderModel->update([
                    'drive_access_granted_at' => now(),
                    'drive_access_email'      => $email,
                ]);
            }
        } catch (\Throwable $e) {
            AppLogger::drive('error', 'Drive access grant before open failed: '.$e->getMessage(), [
                'order_id' => $orderModel->id,
                'file_id'  => $fileId,
                'email'    => $email,
            ]);

            return redirect()
                ->route('user.digital-downloads.browse', $orderModel->id)
                ->with('error', 'Could not grant Drive access to '.$email.'. Please contact support.');
        }

        $openUrl = $meta['is_folder']
            ? $this->drive->folderWebUrl($fileId)
            : $this->drive->fileWebUrl($fileId);

        return redirect()->away($openUrl);
    }

    private function ownedPaidOrder(int $orderId): ProductOrder
    {
        $order = ProductOrder::with('product')
            ->where('user_id', Auth::id())
            ->downloadable()
            ->where('id', $orderId)
            ->firstOrFail();

        if (!$order->isPaid()) {
            abort(403, 'Payment is not completed yet.');
        }

        if ($order->isSubscription()) {
            abort(404);
        }

        return $order;
    }

    private function rootFolderId(ProductOrder $order): ?string
    {
        $raw = trim((string) ($order->deliveryProduct()->google_drive_folder_id ?? ''));
        if ($raw === '') {
            return null;
        }

        return $this->drive->extractFolderId($raw) ?: $raw;
    }

    private function singleFileId(ProductOrder $order): ?string
    {
        $raw = trim((string) ($order->deliveryProduct()->google_drive_file_id ?? ''));
        if ($raw === '') {
            return null;
        }

        return $this->drive->extractFileId($raw) ?: $raw;
    }
}
