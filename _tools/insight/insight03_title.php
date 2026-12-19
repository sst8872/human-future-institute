<?php
/* 인사이트 3호 제목에서 「AI 시대,」를 뺌 (2026-12-19, 2호와 제목 앞부분이 같아서). wp eval-file - < insight03_title.php */
$id = 498; $old = 'AI 시대, 스스로 생각하며 느리게 학습한다는 것'; $new = '스스로 생각하며 느리게 학습한다는 것';
$oe = 'Thinking for Ourselves and Learning Slowly in the Age of AI'; $ne = 'Thinking for Ourselves and Learning Slowly';
wp_update_post(['ID' => $id, 'post_title' => $new, 'post_name' => sanitize_title($new)]);
$f = get_post_meta($id, 'hnf_f', true);
foreach ($f as $k => $v) if (is_string($v)) $f[$k] = str_replace([$old, $oe], [$new, $ne], $v);
update_post_meta($id, 'hnf_f', $f);
foreach ([499, 500] as $a) { $alt = get_post_meta($a, '_wp_attachment_image_alt', true); update_post_meta($a, '_wp_attachment_image_alt', str_replace([$old, $oe], [$new, $ne], $alt)); }
global $wpdb; $wpdb->update($wpdb->posts, ['post_content' => hnf_tpl_html('pub-insight', $f)], ['ID' => $id]);
clean_post_cache($id);
echo get_post_field('post_title', $id), ' | ', $f['title_en'] ?? '', ' | ', get_permalink($id), "\n";
