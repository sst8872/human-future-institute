<?php
/* 인사이트 1호 참고 문헌: 교육부 2026a·2026b를 다른 기관 사본에서 교육부 누리집 원문 게시물로 (2026-12-18). wp eval-file - < insight01_links2.php */
$R = json_decode(base64_decode('W1sicmVmcyIsICJodHRwczovL3d3dy5rY3VlLm9yLmtyL191cGxvYWQvbmV3cy8yMDI2LzAyLzI0L2FwcGxpY2F0aW9uXzQyNzAwZGMxNmJkYzMyODIyYzdlOTNkMWQyNzU5Y2ZlLnBkZiIsICJodHRwczovL3d3dy5tb2UuZ28ua3IvYm9hcmRDbnRzL3ZpZXdSZW5ldy5kbz9ib2FyZElEPTI5NCZib2FyZFNlcT0xMDU0MDEmbGV2PTAiXSwgWyJyZWZzIiwgImh0dHBzOi8vZWllYy5rZGkucmUua3IvcG9saWN5L21hdGVyaWFsVmlldy5kbz9udW09Mjg1MTE3IiwgImh0dHBzOi8vd3d3Lm1vZS5nby5rci9ib2FyZENudHMvdmlld1JlbmV3LmRvP2JvYXJkSUQ9Mjk0JmJvYXJkU2VxPTEwNjg1OCZsZXY9MCJdLCBbInJlZnNfZW4iLCAiaHR0cHM6Ly93d3cua2N1ZS5vci5rci9fdXBsb2FkL25ld3MvMjAyNi8wMi8yNC9hcHBsaWNhdGlvbl80MjcwMGRjMTZiZGMzMjgyMmM3ZTkzZDFkMjc1OWNmZS5wZGYiLCAiaHR0cHM6Ly93d3cubW9lLmdvLmtyL2JvYXJkQ250cy92aWV3UmVuZXcuZG8/Ym9hcmRJRD0yOTQmYm9hcmRTZXE9MTA1NDAxJmxldj0wIl0sIFsicmVmc19lbiIsICJodHRwczovL2VpZWMua2RpLnJlLmtyL3BvbGljeS9tYXRlcmlhbFZpZXcuZG8/bnVtPTI4NTExNyIsICJodHRwczovL3d3dy5tb2UuZ28ua3IvYm9hcmRDbnRzL3ZpZXdSZW5ldy5kbz9ib2FyZElEPTI5NCZib2FyZFNlcT0xMDY4NTgmbGV2PTAiXV0='), true);
$id = 311; $f = get_post_meta($id, 'hnf_f', true);
foreach ($R as [$k, $a, $bb]) { $n = substr_count($f[$k] ?? '', $a); echo "$k $n\n"; if ($n === 1) $f[$k] = str_replace($a, $bb, $f[$k]); }
update_post_meta($id, 'hnf_f', $f);
global $wpdb; $wpdb->update($wpdb->posts, ['post_content' => hnf_tpl_html('pub-insight', $f)], ['ID' => $id]);
clean_post_cache($id);
