<?php
/* 인사이트 1호 참고 문헌 링크 바로잡기 (2026-12-18): 지식샘터 PDF가 서비스 중지 → 교육부 누리집 원문, OECD 옛 주소 → 현재 주소. wp eval-file - < insight01_links.php */
$R = json_decode(base64_decode('W1sicmVmcyIsICJodHRwczovL2VkdWNhdG9yLmVkdW5ldC5uZXQvc3ViL3N1YjEvZGlnaXRhbF9kb3duXzAwMS5wZGYiLCAiaHR0cHM6Ly93d3cubW9lLmdvLmtyL2JvYXJkQ250cy92aWV3UmVuZXcuZG8/Ym9hcmRJRD03Mjc2OSZib2FyZFNlcT05NDU1MSZsZXY9MCJdLCBbInJlZnNfZW4iLCAiaHR0cHM6Ly9lZHVjYXRvci5lZHVuZXQubmV0L3N1Yi9zdWIxL2RpZ2l0YWxfZG93bl8wMDEucGRmIiwgImh0dHBzOi8vd3d3Lm1vZS5nby5rci9ib2FyZENudHMvdmlld1JlbmV3LmRvP2JvYXJkSUQ9NzI3NjkmYm9hcmRTZXE9OTQ1NTEmbGV2PTAiXSwgWyJyZWZzIiwgImh0dHBzOi8vd3d3Lm9lY2Qub3JnL2VkdWNhdGlvbi8yMDMwLXByb2plY3QvIiwgImh0dHBzOi8vd3d3Lm9lY2Qub3JnL2VuL2Fib3V0L3Byb2plY3RzL2Z1dHVyZS1vZi1lZHVjYXRpb24tYW5kLXNraWxscy0yMDMwLmh0bWwiXSwgWyJyZWZzX2VuIiwgImh0dHBzOi8vd3d3Lm9lY2Qub3JnL2VkdWNhdGlvbi8yMDMwLXByb2plY3QvIiwgImh0dHBzOi8vd3d3Lm9lY2Qub3JnL2VuL2Fib3V0L3Byb2plY3RzL2Z1dHVyZS1vZi1lZHVjYXRpb24tYW5kLXNraWxscy0yMDMwLmh0bWwiXSwgWyJib2R5X2VuIiwgImluIGl0cyAyMDIzIERpZ2l0YWwtQmFzZWQgRWR1Y2F0aW9uIElubm92YXRpb24gUGxhbiIsICJpbiBpdHMgMjAyMyBEaWdpdGFsLWRyaXZlbiBFZHVjYXRpb24gUmVmb3JtIFBsYW4iXV0='), true);
$id = 311; $f = get_post_meta($id, 'hnf_f', true);
foreach ($R as [$k, $a, $bb]) { $n = substr_count($f[$k] ?? '', $a); echo "$k $n\n"; if ($n === 1) $f[$k] = str_replace($a, $bb, $f[$k]); }
update_post_meta($id, 'hnf_f', $f);
global $wpdb; $wpdb->update($wpdb->posts, ['post_content' => hnf_tpl_html('pub-insight', $f)], ['ID' => $id]);
clean_post_cache($id);
