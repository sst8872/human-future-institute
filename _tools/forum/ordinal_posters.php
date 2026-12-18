<?php
/* 12-18 사용자 지시: 포럼 영문 회차 표기를 No.N → 1st·2nd·3rd. 포스터를 새 이름(1st_Forum_Poster 등)으로 다시 올려 공지 142·435·442에 붙이고 옛 첨부는 떼기만 함 */
require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
$H = getenv('HOME') . '/hnf_setup/';
foreach ([142 => '1st', 435 => '2nd', 442 => '3rd'] as $id => $o) {
    $f = get_post_meta($id, 'hnf_f', true); $files = get_post_meta($id, 'hnf_files', true) ?: [];
    foreach (array_merge($f['photos'] ?? [], $files) as $x) wp_update_post(['ID' => $x, 'post_parent' => 0]);
    $f['photos'] = []; $files = [];
    foreach (["{$o}_Forum_Poster.jpg", "{$o}_Forum_Poster.pdf"] as $fn) {
        $t = $H . $fn . '.tmp'; copy($H . $fn, $t);
        $a = media_handle_sideload(['name' => $fn, 'tmp_name' => $t], $id);
        if (is_wp_error($a)) { echo $a->get_error_message(); exit; }
        wp_update_post(['ID' => $a, 'post_title' => "$o Forum Poster"]);
        if (substr($fn, -3) === 'jpg') { $f['photos'] = [$a]; update_post_meta($a, '_wp_attachment_image_alt', get_post_meta($id, '_thumbnail_id', true) ? preg_replace('/\s*참여 안내$/u', '', get_the_title($id)) . ' 포스터' : "$o Forum Poster"); } else $files = [$a];
    }
    update_post_meta($id, 'hnf_f', $f); update_post_meta($id, 'hnf_files', $files); set_post_thumbnail($id, $f['photos'][0]);
    wp_update_post(wp_slash(['ID' => $id, 'post_content' => hnf_tpl_html(hnf_post_board($id), $f)]));
    echo "$id ", wp_get_attachment_url($f['photos'][0]), ' ', wp_get_attachment_url($files[0]), "\n";
}
global $wpdb;
$wpdb->query("UPDATE $wpdb->posts SET post_title = REPLACE(post_title, 'Forum No.', 'Forum No ') WHERE post_type='attachment' AND post_title LIKE 'Forum No.%'");
echo 'old-title attachments: ', $wpdb->get_var("SELECT COUNT(*) FROM $wpdb->posts WHERE post_type<>'revision' AND (post_title LIKE '%Forum No.%' OR post_content LIKE '%FORUM · No.%')"), "\n";
