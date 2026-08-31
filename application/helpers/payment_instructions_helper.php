<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Structured payment-facility instruction helpers.
 *
 * payment_partner_instructions is the canonical relational store for the
 * editable instruction groups. payment_partners.instructions is deprecated
 * and left nullable for importing older Cablelink exports. Legacy HTML and the
 * transitional JSON shape remain readable only for migration compatibility.
 */

if (!function_exists('payment_instruction_types')) {
    function payment_instruction_types()
    {
        return array(
            'otc' => 'Over-the-Counter',
            'online' => 'Online payment',
            'atm' => 'ATM Payment',
        );
    }
}

if (!function_exists('payment_instruction_empty_sections')) {
    function payment_instruction_empty_sections()
    {
        $sections = array();
        foreach (payment_instruction_types() as $type => $title) {
            $sections[$type] = array(
                'type' => $type,
                'title' => $title,
                'enabled' => 0,
                'content' => '',
            );
        }
        return $sections;
    }
}

if (!function_exists('payment_instruction_inner_html')) {
    function payment_instruction_inner_html($node)
    {
        if (!$node || !$node->ownerDocument) return '';
        $html = '';
        foreach ($node->childNodes as $child) $html .= $node->ownerDocument->saveHTML($child);
        return $html;
    }
}

if (!function_exists('payment_instruction_detect_type')) {
    function payment_instruction_detect_type($title)
    {
        $plain = strtolower(trim(html_entity_decode(strip_tags((string) $title), ENT_QUOTES, 'UTF-8')));
        $plain = preg_replace('/\s+/u', ' ', $plain);
        if (strpos($plain, 'online') !== false) return 'online';
        if (preg_match('/\batm\b/i', $plain)) return 'atm';
        return 'otc';
    }
}

if (!function_exists('payment_instruction_heading_is_canonical')) {
    function payment_instruction_heading_is_canonical($type, $heading)
    {
        $heading = strtolower(trim(html_entity_decode(strip_tags((string) $heading), ENT_QUOTES, 'UTF-8')));
        $heading = preg_replace('/[^a-z0-9]+/', ' ', $heading);
        $heading = trim(preg_replace('/\s+/', ' ', $heading));
        if ($type === 'online') return strpos($heading, 'online payment') !== false || $heading === 'online';
        if ($type === 'atm') return strpos($heading, 'atm payment') !== false || $heading === 'atm';
        return strpos($heading, 'over the counter') !== false;
    }
}

if (!function_exists('payment_instruction_safe_href')) {
    function payment_instruction_safe_href($href)
    {
        $href = trim((string) $href);
        if ($href === '') return '';
        if (preg_match('#^(?:https?://|mailto:|tel:)#i', $href)) return $href;
        if (preg_match('#^(?:/|\./|\.\./|\#)#', $href)) return $href;
        // The visual editor accepts a pasted domain such as
        // "www.online.bayad.com". Preserve it as a real link while still
        // rejecting unsupported protocols such as javascript: or data:.
        if (preg_match('#^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}(?::\d{2,5})?(?:[/?\#][^\s]*)?$#i', $href)) {
            return 'https://' . $href;
        }
        return '';
    }
}

if (!function_exists('payment_instruction_sanitize_dom_children')) {
    function payment_instruction_sanitize_dom_children($parent)
    {
        $allowed = array('p','br','strong','b','em','i','u','ul','ol','li','h3','h4','a');
        $children = array();
        foreach ($parent->childNodes as $child) $children[] = $child;

        foreach ($children as $child) {
            if ($child->nodeType === XML_COMMENT_NODE) {
                $parent->removeChild($child);
                continue;
            }
            if ($child->nodeType !== XML_ELEMENT_NODE) continue;

            $tag = strtolower($child->nodeName);
            if (!in_array($tag, $allowed, true)) {
                payment_instruction_sanitize_dom_children($child);
                while ($child->firstChild) $parent->insertBefore($child->firstChild, $child);
                $parent->removeChild($child);
                continue;
            }

            $attrs = array();
            if ($child->hasAttributes()) {
                foreach ($child->attributes as $attr) $attrs[] = $attr->name;
            }
            foreach ($attrs as $attr_name) {
                $attr_lower = strtolower($attr_name);
                $keep = false;
                if ($tag === 'a' && in_array($attr_lower, array('href','target','rel'), true)) $keep = true;
                if ($tag === 'ol' && $attr_lower === 'class') $keep = true;
                if (!$keep) $child->removeAttribute($attr_name);
            }

            if ($tag === 'a') {
                $safe_href = payment_instruction_safe_href($child->getAttribute('href'));
                if ($safe_href === '') $child->removeAttribute('href');
                else $child->setAttribute('href', $safe_href);

                $target = (string) $child->getAttribute('target');
                if ($target !== '_blank') $child->removeAttribute('target');
                if ($child->getAttribute('target') === '_blank') $child->setAttribute('rel', 'noopener noreferrer');
                elseif ($child->hasAttribute('rel')) $child->removeAttribute('rel');
            }

            if ($tag === 'ol' && $child->hasAttribute('class')) {
                $classes = preg_split('/\s+/', trim((string) $child->getAttribute('class')));
                $safe = array();
                foreach ($classes as $class) {
                    if ($class === 'payment-instructions__list--lettered') $safe[] = $class;
                }
                if ($safe) $child->setAttribute('class', implode(' ', array_unique($safe)));
                else $child->removeAttribute('class');
            }

            payment_instruction_sanitize_dom_children($child);
        }
    }
}

if (!function_exists('payment_instruction_sanitize_html')) {
    function payment_instruction_sanitize_html($html)
    {
        $html = trim((string) $html);
        if ($html === '') return '';
        $allowed_tags = '<p><br><strong><b><em><i><u><ul><ol><li><h3><h4><a>';

        if (!class_exists('DOMDocument')) {
            $html = preg_replace('#<(script|style)[^>]*>.*?</\1>#is', '', $html);
            $html = strip_tags($html, $allowed_tags);
            $html = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
            $html = preg_replace('/\s+style\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
            $html = preg_replace('/href\s*=\s*(["\'])\s*(?:javascript|data):.*?\1/i', '', $html);
            return trim($html);
        }

        $previous = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapper_id = 'payment-instruction-richtext-root';
        $loaded = $dom->loadHTML('<?xml encoding="UTF-8"><!doctype html><html><body><div id="' . $wrapper_id . '">' . $html . '</div></body></html>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        if (!$loaded) return trim(strip_tags($html, $allowed_tags));

        $root = $dom->getElementById($wrapper_id);
        if (!$root) return trim(strip_tags($html, $allowed_tags));
        payment_instruction_sanitize_dom_children($root);

        $clean = '';
        foreach ($root->childNodes as $child) $clean .= $dom->saveHTML($child);
        return trim($clean);
    }
}

if (!function_exists('payment_instruction_sections_from_content')) {
    function payment_instruction_sections_from_content($content)
    {
        $sections = payment_instruction_empty_sections();
        $content = trim((string) $content);
        if ($content === '') return $sections;

        $decoded = json_decode($content, true);
        if (is_array($decoded) && isset($decoded['schema']) && $decoded['schema'] === 'payment_instructions_v1' && isset($decoded['sections']) && is_array($decoded['sections'])) {
            foreach ($decoded['sections'] as $key => $row) {
                if (!is_array($row)) continue;
                $type = isset($row['type']) ? (string) $row['type'] : (is_string($key) ? $key : '');
                if (!isset($sections[$type])) continue;
                $sections[$type]['enabled'] = !empty($row['enabled']) ? 1 : 0;
                $sections[$type]['content'] = payment_instruction_sanitize_html(isset($row['content']) ? $row['content'] : '');
            }
            return $sections;
        }

        // Legacy payment instructions are Bootstrap accordion HTML. Pull the
        // actual panel-body content into one of the three modern instruction
        // groups without requiring a data migration first.
        if (class_exists('DOMDocument')) {
            $previous = libxml_use_internal_errors(true);
            $dom = new DOMDocument('1.0', 'UTF-8');
            $loaded = $dom->loadHTML('<?xml encoding="UTF-8"><!doctype html><html><body><div id="payment-legacy-root">' . $content . '</div></body></html>');
            libxml_clear_errors();
            libxml_use_internal_errors($previous);

            if ($loaded) {
                $xpath = new DOMXPath($dom);
                $boxes = $xpath->query('//*[@id="payment-legacy-root"]//*[contains(concat(" ", normalize-space(@class), " "), " bank-card-box ")]');
                if ($boxes && $boxes->length) {
                    foreach ($boxes as $box) {
                        $heading_node = $xpath->query('.//h5', $box)->item(0);
                        $heading = $heading_node ? trim((string) $heading_node->textContent) : '';
                        $type = payment_instruction_detect_type($heading);
                        $body = $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " panel-body ")]', $box)->item(0);
                        $body_html = $body ? payment_instruction_inner_html($body) : payment_instruction_inner_html($box);
                        $body_html = payment_instruction_sanitize_html($body_html);
                        if ($body_html === '') continue;

                        if ($heading !== '' && !payment_instruction_heading_is_canonical($type, $heading)) {
                            $body_html = '<h3>' . htmlspecialchars(trim($heading), ENT_QUOTES, 'UTF-8') . '</h3>' . $body_html;
                        }

                        if ($sections[$type]['content'] !== '') $sections[$type]['content'] .= '<br>';
                        $sections[$type]['content'] .= $body_html;
                        $sections[$type]['enabled'] = 1;
                    }
                    return $sections;
                }
            }
        }

        // Regex fallback for PHP installations where DOMDocument is disabled.
        // Legacy Cablelink records use a predictable h5 + panel-body pattern.
        if (preg_match_all('#<h5\b[^>]*>(.*?)</h5>.*?<div\b[^>]*class=["\'][^"\']*panel-body[^"\']*["\'][^>]*>(.*?)</div>#is', $content, $legacy_matches, PREG_SET_ORDER)) {
            foreach ($legacy_matches as $match) {
                $heading = trim(html_entity_decode(strip_tags($match[1]), ENT_QUOTES, 'UTF-8'));
                $type = payment_instruction_detect_type($heading);
                $body_html = payment_instruction_sanitize_html($match[2]);
                if ($body_html === '') continue;
                if ($heading !== '' && !payment_instruction_heading_is_canonical($type, $heading)) {
                    $body_html = '<h3>' . htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') . '</h3>' . $body_html;
                }
                if ($sections[$type]['content'] !== '') $sections[$type]['content'] .= '<br>';
                $sections[$type]['content'] .= $body_html;
                $sections[$type]['enabled'] = 1;
            }
            if ($sections['otc']['enabled'] || $sections['online']['enabled'] || $sections['atm']['enabled']) return $sections;
        }

        // Last-resort fallback for unusual legacy records without bank-card-box.
        $fallback = preg_replace('#<p[^>]*id=["\']bankModalText["\'][^>]*>.*?</p>#is', '', $content);
        $fallback = preg_replace('#<button\b[^>]*>\s*Continue\s*</button>#is', '', $fallback);
        $fallback = payment_instruction_sanitize_html($fallback);
        if ($fallback !== '') {
            $sections['otc']['enabled'] = 1;
            $sections['otc']['content'] = $fallback;
        }
        return $sections;
    }
}

if (!function_exists('payment_instruction_has_content')) {
    function payment_instruction_has_content($content)
    {
        $plain_content = trim(str_replace("\xC2\xA0", ' ', html_entity_decode(strip_tags((string) $content), ENT_QUOTES, 'UTF-8')));
        return $plain_content !== '';
    }
}

if (!function_exists('payment_instruction_normalize_sections')) {
    function payment_instruction_normalize_sections($posted)
    {
        $posted = is_array($posted) ? $posted : array();
        $sections = array();
        $position = 0;
        foreach ($posted as $key => $row) {
            if (!is_array($row)) continue;
            $type = isset($row['type']) ? (string) $row['type'] : (string) $key;
            if (!preg_match('/^[a-z][a-z0-9_-]{0,63}$/', $type) || isset($sections[$type])) continue;
            $section_title = isset($row['title']) ? trim(preg_replace('/\s+/', ' ', (string) $row['title'])) : '';
            if ($section_title === '') return false;
            $section_title = function_exists('mb_substr') ? mb_substr($section_title, 0, 100, 'UTF-8') : substr($section_title, 0, 100);
            $content = payment_instruction_sanitize_html(isset($row['content']) ? $row['content'] : '');
            if (!payment_instruction_has_content($content)) return false;
            $sections[$type] = array(
                'type' => $type,
                'title' => $section_title,
                'enabled' => 1,
                'content' => $content,
                'display_order' => ++$position,
            );
        }
        return $sections ? $sections : false;
    }
}

if (!function_exists('payment_instruction_encode_sections')) {
    function payment_instruction_encode_sections($posted)
    {
        $sections = payment_instruction_normalize_sections($posted);
        return json_encode(array(
            'schema' => 'payment_instructions_v1',
            'sections' => $sections,
        ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
