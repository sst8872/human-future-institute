<?php
/* 11-30 사용자 지시: No.1·No.5 대표 그림을 사람 없는 그림으로(새 이름으로 올림, 옛 그림은 글에서 떼기만) */
require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
$H = getenv('HOME') . '/hnf_setup/';
foreach ([418 => ['curation-01b.jpg', '로봇 손'], 426 => ['curation-05b.jpg', '둥근 서가에 책이 가득한 도서관']] as $id => [$img, $alt]) {
    $f = get_post_meta($id, 'hnf_f', true); $old = (int) $f['thumb'];
    $t = $H . $img . '.tmp'; copy($H . $img, $t);
    $a = media_handle_sideload(['name' => $img, 'tmp_name' => $t], $id);
    if (is_wp_error($a)) { echo $a->get_error_message(); exit; }
    update_post_meta($a, '_wp_attachment_image_alt', $alt);
    $f['thumb'] = $a; update_post_meta($id, 'hnf_f', $f); set_post_thumbnail($id, $a);
    if ($old) wp_update_post(['ID' => $old, 'post_parent' => 0]);
    echo "$id: $old -> $a " . wp_get_attachment_url($a) . "\n";
}
