<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/** The formatted text of a work: only what the editor's toolbar can make survives. */
class RichText
{
    private const KEEP = ['div', 'p', 'br', 'strong', 'b', 'em', 'i', 'del', 's', 'a', 'h1', 'h2', 'h3', 'blockquote', 'pre', 'ul', 'ol', 'li'];

    private const DROP = ['script', 'style', 'iframe', 'object', 'embed', 'template', 'noscript', 'svg', 'math', 'textarea', 'select'];

    public static function isHtml(string $text): bool
    {
        return (bool) preg_match('~</?(div|p|br|strong|em|del|a|h1|blockquote|pre|ul|ol|li)\b[^>]*>~i', $text);
    }

    /** Words only, for previews that show text as text. */
    public static function plain(?string $text): string
    {
        $text = (string) $text;
        if (! self::isHtml($text)) {
            return $text;
        }
        $spaced = preg_replace('~<br\s*/?>|</(div|p|li|h1|blockquote|pre)>~i', "$0\n", self::clean($text));

        return trim(html_entity_decode(strip_tags($spaced), ENT_QUOTES | ENT_HTML5));
    }

    /** Safe to echo unescaped, for HTML and for the plain text written before the editor existed. */
    public static function render(?string $text): string
    {
        $text = (string) $text;

        return self::isHtml($text) ? self::clean($text) : nl2br(e($text), false);
    }

    public static function clean(string $html): string
    {
        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?><body>'.$html.'</body>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $body = $dom->getElementsByTagName('body')->item(0);
        if (! $body) {
            return '';
        }
        self::walk($body);
        $out = '';
        foreach ($body->childNodes as $child) {
            $out .= $dom->saveHTML($child);
        }

        return trim($out);
    }

    private static function walk(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                continue;
            }
            if (! $child instanceof DOMElement || in_array(strtolower($child->tagName), self::DROP, true)) {
                $node->removeChild($child);

                continue;
            }
            self::walk($child);
            $tag = strtolower($child->tagName);
            if (! in_array($tag, self::KEEP, true)) {
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);

                continue;
            }
            $href = $tag === 'a' ? trim($child->getAttribute('href')) : '';
            foreach (iterator_to_array($child->attributes) as $attribute) {
                $child->removeAttributeNode($attribute);
            }
            if (preg_match('~^(https?://|mailto:)~i', $href)) {
                $child->setAttribute('href', $href);
                $child->setAttribute('target', '_blank');
                $child->setAttribute('rel', 'noopener nofollow ugc');
            }
        }
    }
}
