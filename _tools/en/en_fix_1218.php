<?php
/* 인사이트 1·2호 영문 번역 다듬기 (2026-12-18). wp eval-file - < en_fix_1218.php. DB 값에서 문장만 바꿈 */
$R = json_decode(base64_decode('eyIzMTEiOiBbWyJzdW1tYXJ5X2VuIiwgInRoaXMgZXNzYXkgYXNrcyBhbmV3IGhvdyB3ZSBzaG91bGQgZGVmaW5lIHRoZSBodW1hbiBpbiB0aGUgYWdlIG9mIGFydGlmaWNpYWwgaW50ZWxsaWdlbmNlLiIsICJ0aGlzIGVzc2F5IHJldHVybnMgdG8gdGhlIHF1ZXN0aW9uIG9mIGhvdyB3ZSBzaG91bGQgZGVmaW5lIHdoYXQgaXQgbWVhbnMgdG8gYmUgaHVtYW4gaW4gdGhlIGFnZSBvZiBhcnRpZmljaWFsIGludGVsbGlnZW5jZS4iXSwgWyJib2R5X2VuIiwgImFuZCBpcyBwcm9tb3RpbmcgYSBwdWJsaWMgZGVsaWJlcmF0aW9uIHByb2Nlc3Mgb24gcmVmb3JtaW5nIHRoZSBjb2xsZWdlIGFkbWlzc2lvbnMgc3lzdGVtIiwgImFuZCBpcyBwdXJzdWluZyBhIHB1YmxpYyBkZWxpYmVyYXRpb24gcHJvY2VzcyBvbiByZWZvcm1pbmcgdGhlIGNvbGxlZ2UgYWRtaXNzaW9ucyBzeXN0ZW0iXSwgWyJib2R5X2VuIiwgImFuZCB0byBwcm9wb3NlIHByYWN0aWNhYmxlIHNvbHV0aW9ucy4iLCAiYW5kIHRvIHByb3Bvc2Ugd29ya2FibGUgc29sdXRpb25zLiJdXSwgIjM1NCI6IFtbImJvZHlfZW4iLCAiSXQgaXMgZGlzdGluY3QgZnJvbSBtZXJlIGNvbnZlcmdlbmNlLCBiZWNhdXNlIGl0IGlzIGZvcm1lZCBub3QgYnkgYWRkaW5nIHVwIGtub3dsZWRnZSBmcm9tIGRpZmZlcmVudCBkaXNjaXBsaW5lcyBidXQiLCAiSXQgZGlmZmVycyBmcm9tIHNpbXBseSBjb21iaW5pbmcgZGlzY2lwbGluZXMsIGJlY2F1c2UgaXQgaXMgZm9ybWVkIG5vdCBieSBhZGRpbmcgdXAga25vd2xlZGdlIGZyb20gZGlmZmVyZW50IGZpZWxkcyBidXQiXSwgWyJib2R5X2VuIiwgIlJhdGhlciwgaXQgZ2l2ZXMgc2NpZW5jZSBpdHMgZnVsbCBwbGFjZSBpbiBzb2NpZXR5LiIsICJSYXRoZXIsIGl0IGhlbHBzIHNjaWVuY2UgZmluZCBpdHMgcHJvcGVyIHBsYWNlIGluIHNvY2lldHkuIl1dfQ=='), true);
foreach ($R as $id => $list) {
  $f = get_post_meta((int)$id, 'hnf_f', true);
  foreach ($list as [$k, $a, $bb]) {
    $n = substr_count($f[$k], $a);
    echo "$id $k ", $n, "\n";
    if ($n === 1) $f[$k] = str_replace($a, $bb, $f[$k]);
  }
  update_post_meta((int)$id, 'hnf_f', $f);
  clean_post_cache((int)$id);
}
