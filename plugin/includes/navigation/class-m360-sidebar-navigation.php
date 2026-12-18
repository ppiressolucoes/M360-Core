<?php
if (!defined('ABSPATH')) { exit; }

final class M360_Sidebar_Navigation
{
    public static function register_shortcodes(): void
    {
        add_shortcode('m360_categories', [self::class, 'categories_shortcode']);
        add_shortcode('m360_archives', [self::class, 'archives_shortcode']);
        add_shortcode('m360_tag_cloud', [self::class, 'tags_shortcode']);
        add_shortcode('m360_tags', [self::class, 'tags_shortcode']);
        add_shortcode('m360_categories_archives', [self::class, 'shortcode']);
        add_shortcode('m360_sidebar_categories_archives', [self::class, 'shortcode']);
    }

    public static function shortcode(array $atts = []): string
    {
        $atts = shortcode_atts([
            'categories_limit' => 12,
            'archives_limit' => 6,
            'title_categories' => '',
            'title_archives' => '',
            'show_counts' => 'true',
            'primary' => '#d71920',
            'secondary' => '#b81218',
        ], $atts, 'm360_categories_archives');
        return '<div class="m360-sidebar-navigation-group">'
            . self::categories_shortcode([
                'limit' => $atts['categories_limit'],
                'title' => $atts['title_categories'],
                'show_counts' => $atts['show_counts'],
                'primary' => $atts['primary'],
                'secondary' => $atts['secondary'],
            ])
            . self::archives_shortcode([
                'limit' => $atts['archives_limit'],
                'title' => $atts['title_archives'],
                'show_counts' => $atts['show_counts'],
                'primary' => $atts['primary'],
                'secondary' => $atts['secondary'],
            ])
            . '</div>';
    }

    public static function categories_shortcode(array $atts = []): string
    {
        $atts = self::block_atts($atts, 'm360_categories');
        $categories = get_categories(['hide_empty' => true, 'number' => 0, 'orderby' => 'name', 'order' => 'ASC']);
        $selected = self::term_selector((string) ($atts['include'] ?? ''));
        if ($selected) {
            $categories = array_values(array_filter($categories, static function ($category) use ($selected): bool {
                return in_array(strtolower((string) $category->slug), $selected, true)
                    || in_array(self::normalize_term_name((string) $category->name), $selected, true);
            }));
        }
        $categories = array_slice($categories, 0, $atts['limit']);
        if (!is_array($categories) || !$categories) { return ''; }
        $items = '';
        foreach ($categories as $category) {
            $items .= '<li><a href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a>' . ($atts['show_counts'] ? ' <span>(' . esc_html((string) $category->count) . ')</span>' : '') . '</li>';
        }
        return self::block('categories', $atts['title'] ?: (self::is_en() ? 'Categories' : 'Categorias'), $items, $atts);
    }

    public static function archives_shortcode(array $atts = []): string
    {
        $atts = self::block_atts($atts, 'm360_archives');
        $archives = wp_get_archives(['type' => 'monthly', 'limit' => $atts['months'] ?? $atts['limit'], 'show_post_count' => $atts['show_counts'], 'echo' => false]);
        if (!is_string($archives) || trim($archives) === '') { return ''; }
        return self::block('archives', $atts['title'] ?: (self::is_en() ? 'Archives' : 'Arquivos'), wp_kses_post($archives), $atts);
    }

    public static function tags_shortcode(array $atts = []): string
    {
        $site_profile = M360_Site_Profile::get();
        $appearance = (array) ($site_profile['appearance'] ?? []);
        $profile_primary = self::color((string) ($appearance['primary_color'] ?? ''), '#d71920');
        $profile_secondary = self::color((string) ($appearance['secondary_color'] ?? ''), '#111111');
        $atts = shortcode_atts(['limit' => 24, 'title' => '', 'show_counts' => 'false', 'primary' => '', 'secondary' => '', 'min_size' => 13, 'max_size' => 19, 'surface' => 'light', 'order' => 'mixed'], $atts, 'm360_tag_cloud');
        $limit = max(1, min(80, absint($atts['limit'])));
        $min_size = max(11, min(32, (int) $atts['min_size']));
        $max_size = max($min_size, min(40, (int) $atts['max_size']));
        $show_counts = filter_var($atts['show_counts'], FILTER_VALIDATE_BOOLEAN);
        $order = in_array(sanitize_key((string) $atts['order']), ['mixed', 'popular', 'name'], true) ? sanitize_key((string) $atts['order']) : 'mixed';
        $terms = get_terms(['taxonomy' => 'post_tag', 'hide_empty' => true, 'number' => $limit, 'orderby' => $order === 'name' ? 'name' : 'count', 'order' => $order === 'name' ? 'ASC' : 'DESC']);
        if (is_wp_error($terms) || !is_array($terms) || !$terms) { return ''; }
        $max_count = max(1, (int) max(array_map(static fn($term): int => (int) $term->count, $terms)));
        if ($order === 'mixed') { $terms = self::mix_terms($terms); }
        $items = '';
        foreach ($terms as $term) {
            if (!$term instanceof WP_Term) { continue; }
            $url = get_term_link($term);
            if (is_wp_error($url)) { continue; }
            $ratio = $max_count > 1 ? (($term->count - 1) / ($max_count - 1)) : 0;
            $size = (int) round($min_size + (($max_size - $min_size) * $ratio));
            $label = $term->name . ($show_counts ? ' (' . $term->count . ')' : '');
            $items .= '<li><a href="' . esc_url($url) . '" style="font-size:' . esc_attr($size . 'px') . '">' . esc_html($label) . '</a></li>';
        }
        if ($items === '') { return ''; }
        $primary = self::color((string) $atts['primary'], $profile_primary);
        $secondary = self::color((string) $atts['secondary'], $profile_secondary);
        // Keep explicit legacy colors working; otherwise use the portal's
        // secondary profile color for the tag-cloud accent.
        $accent = self::color((string) ($atts['secondary'] ?: $atts['primary']), $profile_secondary);
        $block_atts = [
            'limit' => $limit,
            'title' => sanitize_text_field((string) $atts['title']),
            'show_counts' => $show_counts,
            'primary' => $primary,
            'secondary' => $secondary,
            'accent' => $accent,
            'surface' => strtolower((string) $atts['surface']) === 'dark' ? 'dark' : 'light',
        ];
        return self::block('tags', $block_atts['title'] ?: (self::is_en() ? 'Tags' : 'Tags'), $items, $block_atts);
    }

    /** Alternates more-used and less-used tags for a balanced, cache-stable cloud. */
    private static function mix_terms(array $terms): array
    {
        $mixed = [];
        $left = 0;
        $right = count($terms) - 1;
        while ($left <= $right) {
            $mixed[] = $terms[$left++];
            if ($left <= $right) { $mixed[] = $terms[$right--]; }
        }
        return $mixed;
    }

    private static function block_atts(array $atts, string $shortcode): array
    {
        $atts = shortcode_atts(['limit' => 12, 'months' => 0, 'include' => '', 'title' => '', 'show_counts' => 'true', 'primary' => '#d71920', 'secondary' => '#b81218'], $atts, $shortcode);
        return [
            'limit' => max(1, min(30, absint($atts['limit']))),
            'months' => max(1, min(120, absint($atts['months'] ?: $atts['limit']))),
            'include' => sanitize_text_field((string) $atts['include']),
            'title' => sanitize_text_field((string) $atts['title']),
            'show_counts' => filter_var($atts['show_counts'], FILTER_VALIDATE_BOOLEAN),
            'primary' => self::color((string) $atts['primary'], '#d71920'),
            'secondary' => self::color((string) $atts['secondary'], '#b81218'),
        ];
    }

    private static function term_selector(string $value): array
    {
        $items = preg_split('/\s*,\s*/', trim($value)) ?: [];
        return array_values(array_filter(array_map(static function (string $item): string {
            return self::normalize_term_name($item);
        }, $items)));
    }

    private static function normalize_term_name(string $value): string
    {
        return strtolower(remove_accents(trim($value)));
    }

    private static function block(string $type, string $title, string $items, array $atts): string
    {
        self::enqueue_assets();
        $surface = ($atts['surface'] ?? 'light') === 'dark' ? ' m360-sidebar-navigation--surface-dark' : '';
        $style = '--m360-sidebar-primary:' . esc_attr($atts['primary']) . ';--m360-sidebar-secondary:' . esc_attr($atts['secondary']);
        if (isset($atts['accent'])) { $style .= ';--m360-sidebar-accent:' . esc_attr($atts['accent']); }
        return '<aside class="m360-sidebar-navigation m360-sidebar-navigation--' . esc_attr($type) . $surface . '" style="' . $style . '">'
            . '<section class="m360-sidebar-navigation__section m360-sidebar-navigation__section--' . esc_attr($type) . '"><h2>' . esc_html($title) . '</h2><ul>' . $items . '</ul></section>'
            . '</aside>';
    }

    private static function enqueue_assets(): void
    {
        if (wp_style_is('m360-core-sidebar-navigation', 'registered')) { wp_enqueue_style('m360-core-sidebar-navigation'); }
    }

    private static function color(string $value, string $fallback): string
    {
        $value = sanitize_hex_color($value);
        return $value ?: $fallback;
    }

    private static function is_en(): bool
    {
        if (function_exists('pll_current_language')) {
            $language = strtolower((string) pll_current_language('slug'));
            if ($language !== '') { return str_starts_with($language, 'en'); }
        }
        return str_starts_with(strtolower((string) determine_locale()), 'en');
    }
}
