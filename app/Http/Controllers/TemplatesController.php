<?php

namespace App\Http\Controllers;

use App\Models\Template;
use App\Models\TemplateCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;

class TemplatesController extends Controller
{
    public function index(Request $request)
    {
        $categories = TemplateCategory::all();
        $selectedCategoryId = $request->category_id;

        $query = Template::with('category')->latest();

        if ($selectedCategoryId && $selectedCategoryId !== 'all') {
            $query->where('category_id', $selectedCategoryId);
        }

        $templates = $query->get();

        return Inertia::render('Templates/Index', [
            'templates' => $templates,
            'categories' => $categories,
            'selectedCategoryId' => $selectedCategoryId ?? 'all',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:template_categories,id',
        ]);

        Template::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'content' => $validated['content'],
        ]);

        return redirect()->back()->with('success', 'Template created successfully.');
    }

    public function update(Request $request, Template $template)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:template_categories,id',
        ]);

        $template->update($validated);

        return redirect()->back()->with('success', 'Template updated successfully.');
    }

    public function destroy(Template $template)
    {
        $template->delete();
        return redirect()->back()->with('success', 'Template deleted successfully.');
    }
}
