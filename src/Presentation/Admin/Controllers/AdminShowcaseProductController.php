<?php

declare(strict_types=1);

namespace Presentation\Admin\Controllers;

use Domain\Showcase\Entities\ShowcaseProduct;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Presentation\Controller;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class AdminShowcaseProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $type = $request->query('type');

        $query = ShowcaseProduct::query()->orderBy('sort_order')->orderByDesc('id');

        if (is_string($search) && '' !== trim($search)) {
            $term = trim($search);
            $query->where(function ($q) use ($term): void {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('slug', 'like', "%{$term}%")
                    ->orWhere('summary', 'like', "%{$term}%");
            });
        }

        if (is_string($type) && '' !== $type && array_key_exists($type, ShowcaseProduct::TYPES)) {
            $query->where('product_type', $type);
        }

        $products = $query->paginate(15)->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'types'    => ShowcaseProduct::TYPES,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'types' => ShowcaseProduct::TYPES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $data = $this->prepareAttributes($request, $validated);

        $product = ShowcaseProduct::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', "Đã thêm sản phẩm [{$product->name}] thành công.");
    }

    public function edit(int $id): View
    {
        /** @var ShowcaseProduct $product */
        $product = ShowcaseProduct::findOrFail($id);

        return view('admin.products.edit', [
            'product' => $product,
            'types'   => ShowcaseProduct::TYPES,
        ]);
    }

    public function update(int $id, Request $request): RedirectResponse
    {
        /** @var ShowcaseProduct $product */
        $product = ShowcaseProduct::findOrFail($id);

        $validated = $this->validateProduct($request);
        $data = $this->prepareAttributes($request, $validated, $product->id);

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', "Đã cập nhật sản phẩm [{$product->name}].");
    }

    public function toggle(int $id): RedirectResponse
    {
        /** @var ShowcaseProduct $product */
        $product = ShowcaseProduct::findOrFail($id);
        $product->is_active = ! $product->is_active;
        $product->save();

        $status = $product->is_active ? 'bật hiển thị' : 'tạm ẩn';

        return back()->with('success', "Đã {$status} sản phẩm [{$product->name}].");
    }

    public function destroy(int $id): RedirectResponse
    {
        /** @var ShowcaseProduct $product */
        $product = ShowcaseProduct::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Đã xóa sản phẩm [{$product->name}].");
    }

    public function exportDemo(int $id): BinaryFileResponse
    {
        /** @var ShowcaseProduct $product */
        $product = ShowcaseProduct::findOrFail($id);
        $slug = $product->local_demo_slug;

        if ($slug === null) {
            abort(404, 'Sản phẩm này chưa gắn thư mục demo nội bộ.');
        }

        $demoDir = public_path("demos/{$slug}");
        if (! is_dir($demoDir)) {
            abort(404, 'Không tìm thấy thư mục demo.');
        }

        $tmpDir = storage_path('app/tmp');
        if (! is_dir($tmpDir)) {
            mkdir($tmpDir, 0775, true);
        }

        $zipPath = "{$tmpDir}/{$slug}-techhub-demo.zip";
        if (is_file($zipPath)) {
            @unlink($zipPath);
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Không thể khởi tạo tệp nén ZIP.');
        }

        $realBase = realpath($demoDir) ?: $demoDir;
        $normalizedBase = rtrim(str_replace('\\', '/', $realBase), '/');
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($realBase, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $fileInfo) {
            if (! $fileInfo->isFile()) {
                continue;
            }
            $filePath = $fileInfo->getRealPath();
            if ($filePath === false) {
                continue;
            }
            $normalizedFile = str_replace('\\', '/', $filePath);
            $relative = ltrim(substr($normalizedFile, strlen($normalizedBase)), '/');
            $zip->addFile($filePath, "{$slug}/{$relative}");
        }

        $zip->close();

        return response()->download($zipPath, "{$slug}-techhub-demo.zip")->deleteFileAfterSend(true);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name'                 => ['required', 'string', 'max:255'],
            'slug'                 => ['nullable', 'string', 'max:150'],
            'product_type'         => ['required', 'string', Rule::in(array_keys(ShowcaseProduct::TYPES))],
            'category'             => ['required', 'string', 'max:80'],
            'badge_text'           => ['nullable', 'string', 'max:50'],
            'tech_stack_raw'       => ['nullable', 'string', 'max:500'],
            'features_raw'         => ['nullable', 'string', 'max:3000'],
            'price_from'           => ['required', 'numeric', 'min:0'],
            'pricing_note'         => ['nullable', 'string', 'max:150'],
            'demo_url'             => ['nullable', 'string', 'max:600'],
            'video_url'            => ['nullable', 'url', 'max:600'],
            'thumbnail_url'        => ['nullable', 'string', 'max:600'],
            'license_terms'        => ['nullable', 'string', 'max:2000'],
            'compliance_notice'    => ['nullable', 'string', 'max:2000'],
            'summary'              => ['nullable', 'string', 'max:500'],
            'description_markdown' => ['nullable', 'string'],
            'zalo_contact'         => ['nullable', 'string', 'max:50'],
            'telegram_contact'     => ['nullable', 'string', 'max:100'],
            'sort_order'           => ['nullable', 'integer'],
            'meta_title'           => ['nullable', 'string', 'max:255'],
            'meta_description'     => ['nullable', 'string', 'max:500'],
        ]);
    }

    /**
     * @param array<string, mixed> $validated
     * @return array<string, mixed>
     */
    private function prepareAttributes(Request $request, array $validated, ?int $ignoreId = null): array
    {
        $rawSlug = ! empty($validated['slug']) ? (string) $validated['slug'] : (string) $validated['name'];
        $slug = Str::slug($rawSlug);
        $baseSlug = $slug !== '' ? $slug : 'product';
        $slug = $baseSlug;
        $counter = 1;

        while (
            ShowcaseProduct::where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-" . $counter++;
        }

        $validated['slug'] = $slug;
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['price_from'] = (int) $validated['price_from'];

        $techRaw = (string) ($validated['tech_stack_raw'] ?? '');
        $validated['tech_stack'] = '' !== trim($techRaw)
            ? array_values(array_filter(array_map('trim', explode(',', $techRaw))))
            : [];

        $featuresRaw = (string) ($validated['features_raw'] ?? '');
        $validated['features'] = '' !== trim($featuresRaw)
            ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $featuresRaw) ?: [])))
            : [];

        $validated['packages'] = $this->processPackages($request->input('packages', []));

        unset($validated['tech_stack_raw'], $validated['features_raw']);

        return $validated;
    }

    /**
     * @return array<int, array{name: string, price: int, description: string}>
     */
    private function processPackages(mixed $rawPackages): array
    {
        if (! is_array($rawPackages)) {
            return [];
        }

        $clean = [];
        foreach ($rawPackages as $item) {
            if (! is_array($item)) {
                continue;
            }
            $name = trim((string) ($item['name'] ?? ''));
            $price = (int) ($item['price'] ?? 0);
            $desc = trim((string) ($item['description'] ?? ''));

            if ('' !== $name && $price >= 0) {
                $clean[] = [
                    'name'        => $name,
                    'price'       => $price,
                    'description' => $desc,
                ];
            }
        }

        return $clean;
    }
}
