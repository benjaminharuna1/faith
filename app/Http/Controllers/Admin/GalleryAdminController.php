<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GalleryAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.gallery.index', [
            'items' => GalleryItem::query()->orderBy('sort_order')->orderBy('id')->paginate(18),
            'categories' => GalleryItem::categories(),
        ]);
    }

    public function create(): View
    {
        return view('admin.gallery.form', [
            'item' => new GalleryItem(['is_visible' => true, 'sort_order' => 0, 'featured' => false]),
            'categories' => GalleryItem::categories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateItem($request);
        $data = $this->prepareData($request, $validated);
        GalleryItem::query()->create($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item created.');
    }

    public function edit(GalleryItem $gallery): View
    {
        return view('admin.gallery.form', [
            'item' => $gallery,
            'categories' => GalleryItem::categories(),
        ]);
    }

    public function update(Request $request, GalleryItem $gallery): RedirectResponse
    {
        $validated = $this->validateItem($request, $gallery);
        $gallery->update($this->prepareData($request, $validated, $gallery));

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item updated.');
    }

    public function destroy(GalleryItem $gallery): RedirectResponse
    {
        remove_public_upload($gallery->image);
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item deleted.');
    }

    protected function validateItem(Request $request, ?GalleryItem $item = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'category' => ['required', Rule::in(array_keys(GalleryItem::categories()))],
            'image' => [$item ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'alt' => ['nullable', 'string', 'max:191'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
    }

    protected function prepareData(Request $request, array $validated, ?GalleryItem $item = null): array
    {
        $image = $item?->image;

        if ($request->hasFile('image')) {
            remove_public_upload($image);
            $image = store_public_upload($request->file('image'), 'gallery');
        }

        return [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'image' => $image,
            'alt' => $validated['alt'] ?? $validated['title'],
            'featured' => $request->boolean('featured'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_visible' => $request->boolean('is_visible'),
        ];
    }
}
