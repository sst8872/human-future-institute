<?php
/* 간담회 소식(글 580) 대표 그림을 3:1로 납작하게 자른 새 이름 그림으로 바꿈 (12-29 사용자 지시) */
require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
$id = 580; $img = 'news-meeting01-v2.jpg'; $H = getenv('HOME') . '/hnf_setup/';
$f = get_post_meta($id, 'hnf_f', true); $old = (int) ($f['thumb'] ?? 0);
$t = $H . $img . '.tmp'; copy($H . $img, $t);
$th = media_handle_sideload(['name' => $img, 'tmp_name' => $t], $id);
if (is_wp_error($th)) { echo $th->get_error_message(); exit; }
update_post_meta($th, '_wp_attachment_image_alt', '의자가 둘러놓인 빈 회의실');
$f['thumb'] = $th; update_post_meta($id, 'hnf_f', $f); set_post_thumbnail($id, $th);
$m = get_post_field('post_modified', $id);
wp_update_post(['ID' => $id, 'post_content' => hnf_tpl_html('news-stories', $f)]);
global $wpdb; $wpdb->update($wpdb->posts, ['post_modified' => $m, 'post_modified_gmt' => get_gmt_from_date($m)], ['ID' => $id]); clean_post_cache($id);
if ($old && $old != $th) wp_delete_attachment($old, true);
echo "글 $id 새 그림 $th (옛 $old 지움)\n";
