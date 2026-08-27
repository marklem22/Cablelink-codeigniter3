<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('ma_icon')) {
    function ma_icon($name, $class = '')
    {
        $paths = array(
            'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
            'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
            'chevron-left' => '<path d="m15 18-6-6 6-6"/>',
            'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
            'plus' => '<path d="M12 5v14M5 12h14"/>',
            'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
            'edit' => '<path d="M4 20h4l11-11-4-4L4 16v4Z"/><path d="m13.5 6.5 4 4"/>',
            'external' => '<path d="M14 5h5v5M19 5l-8 8M19 14v4a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h4"/>',
            'logout' => '<path d="M10 5H6a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h4M14 16l4-4-4-4M18 12H9"/>',
            'user' => '<circle cx="12" cy="8" r="3"/><path d="M5 20a7 7 0 0 1 14 0"/>',
            'dashboard' => '<rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/>',
            'carousel' => '<path d="M4 12a8 8 0 0 1 13.7-5.7"/><path d="M17.7 2.8v4.8h-4.8"/><path d="M20 12a8 8 0 0 1-13.7 5.7"/><path d="M6.3 21.2v-4.8h4.8"/>',
            'tag' => '<path d="M3 12 12 3h7a2 2 0 0 1 2 2v7l-9 9L3 12Z"/><circle cx="16.5" cy="7.5" r="1"/>',
            'video' => '<rect x="3" y="6" width="14" height="12" rx="2"/><path d="m9 10 4 2-4 2v-4ZM17 10l4-2v8l-4-2"/>',
            'megaphone' => '<path d="M4 13V9l12-5v14L4 13Z"/><path d="M8 14l1 5h3l-1-4M18 9h2M18 13h2"/>',
            'question' => '<circle cx="12" cy="12" r="8"/><path d="M9.5 9a2.7 2.7 0 1 1 4.2 2.2c-1.2.8-1.7 1.3-1.7 2.8M12 17h.01"/>',
            'chat' => '<path d="M20 11a7 7 0 0 1-7 7H8l-4 3 1.4-4.3A7 7 0 1 1 20 11Z"/><path d="M9 11h.01M12 11h.01M15 11h.01"/>',
            'building' => '<rect x="6" y="3" width="12" height="18" rx="1"/><path d="M9 7h1M14 7h1M9 11h1M14 11h1M10 21v-5h4v5"/>',
            'briefcase' => '<rect x="3" y="7" width="18" height="12" rx="2"/><path d="M9 7V5h6v2M3 12h18M10 12v2h4v-2"/>',
            'tools' => '<path d="m14.6 5.1 2.3-2.3 2.8 2.8-2.3 2.3 1.8 1.8-3 3-1.8-1.8-7.5 7.5-2.8-2.8 7.5-7.5-1.8-1.8 3-3 1.8 1.8Z"/><path d="m5 5 14 14M7.2 4.2 4.2 7.2l2.2 2.2 3-3-2.2-2.2Z"/>',
            'credit-card' => '<rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18M7 15h4"/>',
            'map-pin' => '<path d="M19 10c0 5-7 10-7 10S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2"/>',
            'list' => '<path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"/>',
            'cube' => '<path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/>',
            'document' => '<path d="M6 3h8l4 4v14H6V3Z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
            'television' => '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M8 3l4 3 4-3M8 21h8M12 19v2M8 10h.01M12 10h.01M16 10h.01"/>',
            'database' => '<ellipse cx="12" cy="5" rx="7" ry="3"/><path d="M5 5v7c0 1.7 3.1 3 7 3s7-1.3 7-3V5M5 12v7c0 1.7 3.1 3 7 3s7-1.3 7-3v-7"/>',
        );
        $path = isset($paths[$name]) ? $paths[$name] : $paths['document'];
        return '<svg class="' . html_escape($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $path . '</svg>';
    }
}
