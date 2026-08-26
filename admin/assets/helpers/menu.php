<?php
if (!function_exists('render_nav_menu')) {
    function render_nav_menu(array $items, $currentPage)
    {
        $html = '';

        foreach ($items as $item) {
            $isActive = in_array($currentPage, $item['active_on'], true) ? ' active' : '';
            $label = htmlspecialchars(t($item['label']), ENT_QUOTES, 'UTF-8');
            $href = htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8');

            $html .= '<li class="nav-item' . $isActive . '"><a href="' . $href . '" class="nav-link">' . $label . '</a></li>';
        }

        return $html;
    }
}

if (!function_exists('render_footer_links')) {
    function render_footer_links(array $items)
    {
        $html = '';

        foreach ($items as $item) {
            $label = htmlspecialchars(t($item['label']), ENT_QUOTES, 'UTF-8');
            $href = htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8');
            $html .= '<li><a href="' . $href . '" class="py-2 d-block">' . $label . '</a></li>';
        }

        return $html;
    }
}
