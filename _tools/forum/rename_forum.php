<?php
/* 12-08 사용자 지시: 「주간 포럼」 → 「포럼」 (DB 전체). 바꾸기 전 해당 행은 ~/hnf_setup/before_forum_rename.json 에 보관.
   포스터는 새 이름 Forum_NoN_Poster.jpg/pdf 로 다시 올려 공지 142·435·442에 붙이고 옛 첨부는 떼기만 함. */
require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
global $wpdb; $H = getenv('HOME') . '/hnf_setup/';
// 1) 보관
$bk = ['posts' => $wpdb->get_results("SELECT ID,post_title,post_name,post_excerpt,post_content FROM $wpdb->posts WHERE post_title LIKE '%주간 포럼%' OR post_content LIKE '%주간 포럼%' OR post_excerpt LIKE '%주간 포럼%' OR post_title LIKE '%Weekly Forum%'", ARRAY_A),
       'meta' => $wpdb->get_results("SELECT meta_id,post_id,meta_key,meta_value FROM $wpdb->postmeta WHERE meta_value LIKE '%주간 포럼%' OR meta_key IN ('hnf_f','hnf_files') AND post_id IN (142,435,442,262)", ARRAY_A)];
file_put_contents($H . 'before_forum_rename.json', wp_json_encode($bk, JSON_UNESCAPED_UNICODE));
echo 'backup posts ', count($bk['posts']), ' meta ', count($bk['meta']), "\n";
// 2) 글자 바꾸기 (직렬화된 meta도 안전하게)
foreach ($wpdb->get_results("SELECT meta_id,meta_value FROM $wpdb->postmeta WHERE meta_value LIKE '%주간 포럼%'") as $m) {
    $v = maybe_unserialize($m->meta_value);
    $fix = function ($x) use (&$fix) { if (is_array($x)) return array_map($fix, $x); return is_string($x) ? str_replace('주간 포럼', '포럼', $x) : $x; };
    $wpdb->update($wpdb->postmeta, ['meta_value' => maybe_serialize($fix($v))], ['meta_id' => $m->meta_id]);
}
foreach (['post_title', 'post_content', 'post_excerpt'] as $c) {
    $wpdb->query("UPDATE $wpdb->posts SET $c = REPLACE($c, '주간 포럼', '포럼') WHERE $c LIKE '%주간 포럼%'");
    $wpdb->query("UPDATE $wpdb->posts SET $c = REPLACE($c, 'Weekly Forum No.', 'Forum No.') WHERE $c LIKE '%Weekly Forum No.%'");
}
// 3) 포스터 새 파일로
foreach ([142 => 1, 435 => 2, 442 => 3] as $id => $n) {
    $f = get_post_meta($id, 'hnf_f', true); $files = get_post_meta($id, 'hnf_files', true) ?: [];
    foreach (array_merge($f['photos'] ?? [], $files) as $o) wp_update_post(['ID' => $o, 'post_parent' => 0]);
    $f['photos'] = []; $files = [];
    foreach (["Forum_No{$n}_Poster.jpg", "Forum_No{$n}_Poster.pdf"] as $fn) {
        $t = $H . $fn . '.tmp'; copy($H . $fn, $t);
        $a = media_handle_sideload(['name' => $fn, 'tmp_name' => $t], $id);
        if (is_wp_error($a)) { echo $a->get_error_message(); exit; }
        wp_update_post(['ID' => $a, 'post_title' => "Forum No.$n Poster"]);
        if (substr($fn, -3) === 'jpg') { $f['photos'] = [$a]; update_post_meta($a, '_wp_attachment_image_alt', "제{$n}차 포럼 포스터"); } else $files = [$a];
    }
    update_post_meta($id, 'hnf_f', $f); update_post_meta($id, 'hnf_files', $files); set_post_thumbnail($id, $f['photos'][0]);
    echo "$id poster ", $f['photos'][0], ' ', $files[0], "\n";
}
// 4) 글 내용 다시 만들기 + 주소(슬러그)도 새 제목으로 (옛 주소는 WordPress가 새 주소로 넘겨 줌)
foreach ([142, 435, 442, 262, 241] as $id) {
    $p = get_post($id); if (!$p) continue;
    $f = get_post_meta($id, 'hnf_f', true);
    $arr = ['ID' => $id];
    if (is_array($f) && function_exists('hnf_post_board')) $arr['post_content'] = hnf_tpl_html(hnf_post_board($id), $f);
    if (strpos(urldecode($p->post_name), '주간') !== false) $arr['post_name'] = sanitize_title($p->post_title);
    wp_update_post(wp_slash($arr));
    echo "$id ", get_post($id)->post_title, ' -> ', urldecode(get_permalink($id)), "\n";
}
echo 'left posts: ', $wpdb->get_var("SELECT COUNT(*) FROM $wpdb->posts WHERE post_type<>'revision' AND (post_title LIKE '%주간 포럼%' OR post_content LIKE '%주간 포럼%')"), ' meta: ', $wpdb->get_var("SELECT COUNT(*) FROM $wpdb->postmeta WHERE meta_value LIKE '%주간 포럼%'"), "\n";
