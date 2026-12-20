<?php
/* 큐레이션 No.14~18 게시 시각을 들쑥날쑥하게(2026-12-20 사용자 지시). wp eval-file - < curation_times_1220.php */
$T = json_decode('{"14": "2026-12-18 10:42:00", "15": "2026-12-20 08:51:00", "16": "2026-12-22 09:17:00", "17": "2026-12-24 11:06:00", "18": "2026-12-26 08:34:00"}', true);
global $wpdb;
foreach ($T as $no => $d) {
  $p = get_posts(['category_name' => 'pub-curation', 'post_status' => ['publish', 'future'], 'meta_key' => 'hnf_cu_no', 'meta_value' => $no, 'posts_per_page' => 1]);
  if (!$p) { echo "No.$no 없음\n"; continue; }
  $id = $p[0]->ID;
  wp_update_post(['ID' => $id, 'post_date' => $d, 'post_date_gmt' => get_gmt_from_date($d), 'edit_date' => true, 'post_status' => strtotime(get_gmt_from_date($d) . ' UTC') > time() ? 'future' : 'publish']);
  $wpdb->update($wpdb->posts, ['post_modified' => $d, 'post_modified_gmt' => get_gmt_from_date($d)], ['ID' => $id]); clean_post_cache($id);
  echo "No.$no 글 $id " . get_post_status($id) . ' ' . get_post_field('post_date', $id) . "\n";
}
