<?php

namespace App\Http\Controllers;

use App\Models\Section;
use Illuminate\Http\Request;
use DOMDocument;
use DOMXPath;

class SectionController extends Controller
{
    public function index(Request $request)
    {
        $query = Section::orderBy('order');

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $sections = $query->get();
        return view('dashboard.sections.index', compact('sections'));
    }

    public function create()
    {
        return view('dashboard.sections.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'nav_title' => 'nullable',
            'content' => 'nullable',
            // Added 'html' to the allowed types
            'type' => 'required|in:text,two_column,html',
            'order' => 'integer',
        ]);

        $validated['is_visible'] = $request->has('is_visible');

        // Sanitize content if present
        if (!empty($validated['content'])) {
            $validated['content'] = $this->sanitizeHtml($validated['content']);
        }

        Section::create($validated);

        return redirect()->route('dashboard.sections.index')->with('success', 'Section created.');
    }

    public function edit(Section $section)
    {
        return view('dashboard.sections.edit', compact('section'));
    }

    public function update(Request $request, Section $section)
    {
        $validated = $request->validate([
            'title' => 'required',
            'nav_title' => 'nullable',
            'content' => 'nullable',
            // Added 'html' to the allowed types
            'type' => 'required|in:text,two_column,html',
            'order' => 'integer',
        ]);

        $validated['is_visible'] = $request->has('is_visible');

        // Sanitize content if present
        if (!empty($validated['content'])) {
            $validated['content'] = $this->sanitizeHtml($validated['content']);
        }

        $section->update($validated);

        return redirect()->route('dashboard.sections.index')->with('success', 'Section updated.');
    }

    public function destroy(Section $section)
    {
        $section->delete();
        return redirect()->route('dashboard.sections.index')->with('success', 'Section deleted.');
    }

    /**
     * Sanitize HTML to remove scripts and dangerous attributes.
     *
     * @param string $html
     * @return string
     */
    private function sanitizeHtml($html)
    {
        if (empty($html)) {
            return '';
        }

        $dom = new DOMDocument();
        
        // Suppress warnings for malformed HTML (common with user input)
        libxml_use_internal_errors(true);
        
        // Load HTML with UTF-8 encoding hack
        // NB: adding a wrapper div to ensure we don't lose multiple root elements
        $dom->loadHTML(
            mb_convert_encoding("<div>$html</div>", 'HTML-ENTITIES', 'UTF-8'), 
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);

        // 1. Remove dangerous tags
        // Script, iframe, object, embed, applet, link, meta, style are usually risky
        $dangerousTags = ['script', 'iframe', 'object', 'embed', 'applet', 'link', 'meta', 'style'];
        
        foreach ($dangerousTags as $tag) {
            $nodes = $xpath->query("//{$tag}");
            foreach ($nodes as $node) {
                $node->parentNode->removeChild($node);
            }
        }

        // 2. Remove dangerous attributes (on*, javascript:)
        // We iterate all elements and check their attributes
        $allNodes = $xpath->query('//*');
        foreach ($allNodes as $node) {
            if (!$node->hasAttributes()) {
                continue;
            }

            // Collect attributes to remove to avoid modifying list while iterating
            $attributesToRemove = [];

            foreach ($node->attributes as $attr) {
                $attrName = strtolower($attr->name);
                $attrValue = strtolower($attr->value);

                // Remove event handlers (onclick, onload, etc.)
                if (strpos($attrName, 'on') === 0) {
                    $attributesToRemove[] = $attr->name;
                    continue;
                }

                // Remove javascript: URIs in href, src, action, etc.
                if (strpos($attrValue, 'javascript:') !== false || strpos($attrValue, 'vbscript:') !== false || strpos($attrValue, 'data:') !== false) {
                    // Allow data images if needed, but for now block to be safe unless strictly image
                    // If we want to allow images: if ($attrName === 'src' && strpos($attrValue, 'data:image') === 0) continue;
                    // Strict "no script" request, so blocking all potential executors.
                    $attributesToRemove[] = $attr->name;
                }
            }

            foreach ($attributesToRemove as $attrName) {
                $node->removeAttribute($attrName);
            }
        }

        // Return the content inside the wrapper div
        $wrapper = $dom->getElementsByTagName('div')->item(0);
        $cleanHtml = '';
        
        if ($wrapper) {
            foreach ($wrapper->childNodes as $child) {
                $cleanHtml .= $dom->saveHTML($child);
            }
        }

        return $cleanHtml;
    }
}
