<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    use \App\Http\Controllers\Admin\Concerns\HandlesTranslations;

    public function index()
    {
        $tags = Tag::withCount('products')->orderBy('name')->paginate(20);
        return view('admin.tags.index', compact('tags'));
    }

    public function create()
    {
        return view('admin.tags.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:tags,name',
            'icon' => 'nullable|string|max:60',
            'hint' => 'nullable|string|max:255',
            'sort' => 'nullable|integer|min:0',
        ]);
        $validated['is_problem'] = $request->boolean('is_problem');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort'] = (int) ($validated['sort'] ?? 0);

        $validated = $this->withTranslations($request, $validated, \App\Models\Tag::class);
        Tag::create($validated);

        return redirect()->route('admin.tags.index')
            ->with('success', 'Tag đã được tạo thành công.');
    }

    public function edit(Tag $tag)
    {
        return view('admin.tags.edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:tags,name,' . $tag->id,
            'icon' => 'nullable|string|max:60',
            'hint' => 'nullable|string|max:255',
            'sort' => 'nullable|integer|min:0',
        ]);
        $validated['is_problem'] = $request->boolean('is_problem');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort'] = (int) ($validated['sort'] ?? 0);

        $validated = $this->withTranslations($request, $validated, \App\Models\Tag::class);
        $tag->update($validated);

        return redirect()->route('admin.tags.index')
            ->with('success', 'Tag đã được cập nhật.');
    }

    public function destroy(Tag $tag)
    {
        $tag->products()->detach();
        $tag->delete();

        return redirect()->route('admin.tags.index')
            ->with('success', 'Tag đã được xóa.');
    }
}
