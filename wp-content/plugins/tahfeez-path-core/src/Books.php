<?php
/**
 * Books catalog, category seeding, and Arabic taxonomy metadata.
 */

namespace TahfeezPath\Core;

defined('ABSPATH') || exit;

const BOOK_CAT_TAX   = 'tp_book_category';
const BOOK_LEVEL_TAX = 'tp_level';
const TERM_AR_META   = '_tp_name_ar';

add_action('init', __NAMESPACE__ . '\\seed_book_categories', 20);
foreach ([BOOK_CAT_TAX, BOOK_LEVEL_TAX] as $tp_tax) {
    add_action("{$tp_tax}_add_form_fields", __NAMESPACE__ . '\\render_term_ar_add');
    add_action("{$tp_tax}_edit_form_fields", __NAMESPACE__ . '\\render_term_ar_edit');
    add_action("created_{$tp_tax}", __NAMESPACE__ . '\\save_term_ar');
    add_action("edited_{$tp_tax}", __NAMESPACE__ . '\\save_term_ar');
    add_filter("manage_edit-{$tp_tax}_columns", static fn(array $cols): array => $cols + ['tp_name_ar' => __('Arabic Name', 'tahfeez-path')]);
    add_filter("manage_{$tp_tax}_custom_column", __NAMESPACE__ . '\\render_term_ar_column', 10, 3);
}
unset($tp_tax);

function seed_book_categories(): void {
    if (get_option('tp_book_categories_seeded') || !taxonomy_exists(BOOK_CAT_TAX)) {
        return;
    }
    $defaults = [
        'arabic-reading-books'    => ['Arabic Reading Books', 'كتب القراءة العربية'],
        'arabic-writing-books'    => ['Arabic Writing Books', 'كتب الكتابة العربية'],
        'supplementary-resources' => ['Supplementary Resources', 'مصادر إضافية'],
    ];
    $all_ok = true;
    foreach ($defaults as $slug => [$en, $ar]) {
        $existing = term_exists($slug, BOOK_CAT_TAX) ?: term_exists($en, BOOK_CAT_TAX);
        $term     = $existing ?: wp_insert_term($en, BOOK_CAT_TAX, ['slug' => $slug]);
        if (is_wp_error($term)) {
            $all_ok = false;
            continue;
        }
        $term_id = is_array($term) ? (int) $term['term_id'] : (int) $term;
        if ($term_id > 0 && '' === (string) get_term_meta($term_id, TERM_AR_META, true)) {
            update_term_meta($term_id, TERM_AR_META, $ar);
        }
    }
    if ($all_ok) {
        update_option('tp_book_categories_seeded', '1', true);
    }
}

function render_term_ar_add(): void {
    wp_nonce_field('tp_save_term_ar', 'tp_term_ar_nonce', false);
    echo '<div class="form-field term-ar-name-wrap">'
        . '<label for="tp-name-ar">' . esc_html__('Arabic Name', 'tahfeez-path') . '</label>'
        . '<input type="text" name="tp_name_ar" id="tp-name-ar" value="" dir="rtl">'
        . '</div>';
}

function render_term_ar_edit(\WP_Term $term): void {
    $value = (string) get_term_meta($term->term_id, TERM_AR_META, true);
    echo '<tr class="form-field term-ar-name-wrap">'
        . '<th scope="row"><label for="tp-name-ar">' . esc_html__('Arabic Name', 'tahfeez-path') . '</label></th>'
        . '<td>' . wp_nonce_field('tp_save_term_ar', 'tp_term_ar_nonce', false, false)
        . '<input type="text" name="tp_name_ar" id="tp-name-ar" value="' . esc_attr($value) . '" dir="rtl" class="regular-text">'
        . '</td></tr>';
}

function save_term_ar(int $term_id): void {
    $nonce = isset($_POST['tp_term_ar_nonce']) && is_string($_POST['tp_term_ar_nonce']) ? sanitize_text_field(wp_unslash($_POST['tp_term_ar_nonce'])) : '';
    if (!wp_verify_nonce($nonce, 'tp_save_term_ar') || !current_user_can('edit_term', $term_id) || !isset($_POST['tp_name_ar']) || !is_string($_POST['tp_name_ar'])) {
        return;
    }
    $value = sanitize_text_field(wp_unslash($_POST['tp_name_ar']));
    if ('' === $value) {
        delete_term_meta($term_id, TERM_AR_META);
    } else {
        update_term_meta($term_id, TERM_AR_META, $value);
    }
}

function render_term_ar_column($content, string $column, int $term_id): string {
    if ('tp_name_ar' !== $column) {
        return (string) $content;
    }
    $ar = (string) get_term_meta($term_id, TERM_AR_META, true);
    return '' !== $ar ? esc_html($ar) : '—';
}

function term_map($terms): array {
    if (!is_array($terms)) {
        return [];
    }
    $is_ar = arabic();
    $map   = [];
    foreach ($terms as $term) {
        if ($term instanceof \WP_Term) {
            $ar = $is_ar ? (string) get_term_meta($term->term_id, TERM_AR_META, true) : '';
            if ($is_ar && '' === $ar && BOOK_LEVEL_TAX === $term->taxonomy) {
                $ar = ['Beginner'=>'مبتدئ', 'Intermediate'=>'متوسط', 'Advanced'=>'متقدم', 'All levels'=>'كل المستويات'][$term->name] ?? '';
            }
            $map[(int) $term->term_id] = '' !== $ar ? $ar : (string) $term->name;
        }
    }
    return $map;
}

function query_int(array $attrs, string $attr_key, string $get_key): int {
    $fixed = isset($attrs[$attr_key]) && is_scalar($attrs[$attr_key]) ? max(0, (int) $attrs[$attr_key]) : 0;
    if ($fixed > 0) {
        return $fixed;
    }
    if (empty($attrs['interactive'])) return 0;
    return isset($_GET[$get_key]) && is_scalar($_GET[$get_key]) ? max(0, (int) wp_unslash($_GET[$get_key])) : 0;
}

function book_catalog($attrs = []): array {
    $attrs    = is_array($attrs) ? $attrs : [];
    $category = query_int($attrs, 'category', 'tp_category');
    $level    = query_int($attrs, 'level', 'tp_level');
    $limit    = isset($attrs['limit']) && is_scalar($attrs['limit']) ? max(0, (int) $attrs['limit']) : 0;
    $ids      = !empty($attrs['ids']) && is_array($attrs['ids'])
        ? array_values(array_unique(array_filter(array_map(static fn($id): int => is_scalar($id) ? (int) $id : 0, $attrs['ids']), static fn(int $id): bool => $id > 0)))
        : [];
    $args = [
        'post_type'           => 'tp_book',
        'post_status'         => 'publish',
        'has_password'        => false,
        'posts_per_page'      => $limit > 0 ? $limit : -1,
        'no_found_rows'       => true,
        'ignore_sticky_posts' => true,
        'orderby'             => $ids && ($attrs['order'] ?? '') === 'selected' ? 'post__in' : ['menu_order' => 'ASC', 'title' => 'ASC'],
    ];
    if ($ids) {
        $args['post__in'] = $ids;
    }
    $tax_query = [];
    foreach ([BOOK_CAT_TAX => $category, BOOK_LEVEL_TAX => $level] as $tax => $term_id) {
        if ($term_id > 0) {
            $tax_query[] = ['taxonomy' => $tax, 'field' => 'term_id', 'terms' => [$term_id]];
        }
    }
    if ($tax_query) {
        $args['tax_query'] = count($tax_query) > 1 ? ['relation' => 'AND'] + $tax_query : $tax_query;
    }
    $books = [];
    foreach ((new \WP_Query($args))->posts as $post) {
        if (!$post instanceof \WP_Post) {
            continue;
        }
        $id     = (int) $post->ID;
        $access = (string) get_post_meta($id, '_tp_access', true);
        $title = translated($post, 'title');
        if (arabic() && meta($id, 'demo') && $title === $post->post_title) {
            $title = [
                'First letters'=>'الحروف الأولى', 'Reading connected words'=>'قراءة الكلمات المتصلة',
                'Letter tracing'=>'تتبع الحروف', 'Short dictation'=>'إملاء قصير',
                'Tajweed exercises'=>'تدريبات التجويد', 'Revision journal'=>'دفتر المراجعة',
            ][$title] ?? $title;
        }
        $books[] = [
            'id'         => $id,
            'title'      => (string) $title,
            'body'       => (string) translated($post, 'body'),
            'categories' => term_map(get_the_terms($id, BOOK_CAT_TAX)),
            'levels'     => term_map(get_the_terms($id, BOOK_LEVEL_TAX)),
            'access'     => in_array($access, ['public', 'preview', 'enrolled'], true) ? $access : 'enrolled',
            'preview'    => defined('REST_REQUEST') && REST_REQUEST ? '' : (string) book_url($id, 'preview'),
            'full'       => defined('REST_REQUEST') && REST_REQUEST ? '' : (string) book_url($id, 'full'),
        ];
    }
    if (($attrs['order'] ?? '') === 'title') {
        usort($books, static fn($a, $b) => strnatcasecmp($a['title'], $b['title']));
    }
    $tax_args = ['hide_empty' => false, 'orderby' => 'term_id', 'order' => 'ASC'];
    return [
        'categories' => term_map(get_terms(['taxonomy' => BOOK_CAT_TAX] + $tax_args)),
        'levels'     => term_map(get_terms(['taxonomy' => BOOK_LEVEL_TAX] + $tax_args)),
        'category'   => $category,
        'level'      => $level,
        'books'      => $books,
    ];
}
