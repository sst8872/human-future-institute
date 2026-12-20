<?php
/* 구성원 연구 성과 글 180(초등 예비교사의 과학수업 시연…) 대표 그림 교체(2026-12-20): 나이 든 교사 → 대학생 예비교사(ChatGPT 그림). wp eval-file - < noticing_img_1220.php, 그림은 ~/hnf_setup/res-noticing3.jpg */
require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
$id = 180; $src = getenv('HOME') . '/hnf_setup/res-noticing3.jpg';
$tmp = wp_tempnam('res-noticing3.jpg'); copy($src, $tmp);
$th = media_handle_sideload(['name' => 'res-noticing3.jpg', 'tmp_name' => $tmp], $id, '과학 수업을 시연하는 대학생 예비교사');
if (is_wp_error($th)) { echo $th->get_error_message(); return; }
update_post_meta($th, '_wp_attachment_image_alt', '과학 수업을 시연하는 대학생 예비교사');
$f = get_post_meta($id, 'hnf_f', true); $old = $f['thumb'] ?? 0; $f['thumb'] = $th;
update_post_meta($id, 'hnf_f', $f); set_post_thumbnail($id, $th);
$mod = get_post_field('post_modified', $id); $modg = get_post_field('post_modified_gmt', $id);
global $wpdb; $wpdb->update($wpdb->posts, ['post_content' => hnf_tpl_html('research-results', $f), 'post_modified' => $mod, 'post_modified_gmt' => $modg], ['ID' => $id]);
if ($old) wp_update_post(['ID' => $old, 'post_parent' => 0]);
clean_post_cache($id);
echo "post $id thumb $old -> $th\n";
