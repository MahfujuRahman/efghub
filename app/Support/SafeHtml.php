<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Cleans admin-written rich text (CMS pages) before the website or app shows it as HTML: only plain
 * formatting tags survive, every on* handler, style and unknown attribute is dropped, and links or
 * images may only point at http(s), mailto, tel or a relative path. Anything else keeps its text.
 */
final class SafeHtml
{
    /** Tags kept as they are. */
    private const TAGS = [
        'p', 'br', 'hr', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'strong', 'b', 'em', 'i', 'u', 's', 'strike',
        'sub', 'sup', 'blockquote', 'pre', 'code', 'ul', 'ol', 'li', 'a', 'img', 'span', 'div',
        'table', 'thead', 'tbody', 'tr', 'th', 'td',
    ];

    /** Removed together with everything inside them. */
    private const DROP_WITH_CONTENT = ['script', 'style', 'iframe', 'object', 'embed', 'noscript', 'template', 'svg', 'math', 'form', 'textarea', 'select', 'button', 'input'];

    /** Attributes kept per tag ('*' = any tag). */
    private const ATTRIBUTES = [
        '*' => ['class'],
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        'td' => ['colspan', 'rowspan'],
        'th' => ['colspan', 'rowspan'],
        'ol' => ['start'],
    ];

    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8"?><div id="safe-html-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('safe-html-root');
        if ($root === null) {
            return e(strip_tags($html));
        }

        self::unpackEditorLists($root);
        self::cleanChildren($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $document->saveHTML($child);
        }

        return $out;
    }

    /**
     * The page editor (Quill 2) saves every list as <ol> and marks bullet items with data-list="bullet",
     * plus an empty <span class="ql-ui"> marker in each item. Turn runs of bullet items back into <ul>
     * so they show as bullets, and drop the markers.
     */
    private static function unpackEditorLists(DOMElement $root): void
    {
        $document = $root->ownerDocument;

        foreach (iterator_to_array($root->getElementsByTagName('span')) as $span) {
            if (preg_match('/(^|\s)ql-ui(\s|$)/', $span->getAttribute('class'))) {
                $span->parentNode?->removeChild($span);
            }
        }

        foreach (iterator_to_array($root->getElementsByTagName('ol')) as $list) {
            $hasMarkedItems = false;
            foreach ($list->childNodes as $item) {
                if ($item instanceof DOMElement && $item->hasAttribute('data-list')) {
                    $hasMarkedItems = true;
                    break;
                }
            }
            if (! $hasMarkedItems) {
                continue;
            }

            $current = null;
            $currentTag = null;
            foreach (iterator_to_array($list->childNodes) as $item) {
                if (! $item instanceof DOMElement) {
                    $list->removeChild($item);

                    continue;
                }

                $tag = $item->getAttribute('data-list') === 'bullet' ? 'ul' : 'ol';
                if ($tag !== $currentTag) {
                    $current = $document->createElement($tag);
                    $list->parentNode->insertBefore($current, $list);
                    $currentTag = $tag;
                }

                $item->removeAttribute('data-list');
                $current->appendChild($item);
            }

            $list->parentNode->removeChild($list);
        }
    }

    private static function cleanChildren(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_COMMENT_NODE || $child->nodeType === XML_PI_NODE) {
                $node->removeChild($child);

                continue;
            }

            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, self::DROP_WITH_CONTENT, true)) {
                $node->removeChild($child);

                continue;
            }

            self::cleanChildren($child);

            if (! in_array($tag, self::TAGS, true)) {
                // Unknown wrapper: keep what is inside it, lose the tag.
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);

                continue;
            }

            self::cleanAttributes($child, $tag);

            if ($tag === 'img' && ! $child->hasAttribute('src')) {
                $node->removeChild($child);
            }
        }
    }

    private static function cleanAttributes(DOMElement $element, string $tag): void
    {
        $allowed = [...self::ATTRIBUTES['*'], ...(self::ATTRIBUTES[$tag] ?? [])];

        foreach (iterator_to_array($element->attributes) as $attribute) {
            $name = strtolower($attribute->name);

            if (! in_array($name, $allowed, true)) {
                $element->removeAttribute($attribute->name);

                continue;
            }

            if (in_array($name, ['href', 'src'], true) && ! self::safeUrl($attribute->value)) {
                $element->removeAttribute($attribute->name);
            }
        }

        if ($tag === 'a' && $element->getAttribute('target') === '_blank') {
            $element->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private static function safeUrl(string $url): bool
    {
        // Browsers ignore control characters and spaces inside a scheme ("java\tscript:").
        $plain = strtolower(preg_replace('/[\x00-\x20]+/', '', $url) ?? '');

        if ($plain === '' || str_starts_with($plain, '/') || str_starts_with($plain, '#') || str_starts_with($plain, '?')) {
            return true;
        }

        if (! preg_match('/^([a-z][a-z0-9+.-]*):/', $plain, $scheme)) {
            return true; // relative path such as "about"
        }

        return in_array($scheme[1], ['http', 'https', 'mailto', 'tel'], true);
    }
}
