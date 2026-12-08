<?php
/* 제3차 주간 포럼 공지(학술 행사) 올리기 — 2차 공지(글 435)와 같은 모양. 그림·PDF는 ~/hnf_setup/ */
require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
$H = getenv('HOME') . '/hnf_setup/';
$title = '제3차 주간 포럼 「사회를 읽는 본질적 질문」 참여 안내';
$old = get_posts(['title' => $title, 'post_type' => 'post', 'post_status' => 'any', 'posts_per_page' => 1]);
$f = [
 'ev_date' => '2026. 12. 15.(화) 17:30~18:30',
 'ev_place' => '온라인(Zoom) · 접속 정보는 본문 아래 참고',
 'ev_target' => '대학 연구자, 교원, 예비교사 등 관심 있는 누구나',
 'ev_apply' => '홈페이지 참여 신청 (본문 「참여 신청」 참고)',
 'body' => '인류와미래연구소 제3차 주간 포럼을 엽니다. 이번 포럼에서는 방담이 연구개발부장이 「사회를 읽는 본질적 질문」을 주제로 발제하고, 참석자 여러분과 함께 이야기를 나누고자 합니다.

## 포럼 취지
알고리즘이 판단을 대신하고 기술의 격차가 삶의 격차로 이어지는 시대, 우리는 일과 삶의 의미, 개인의 주체성, 공동체가 함께 짊어질 책무를 다시 묻게 됩니다. 이번 포럼에서는 사회를 읽는 본질적 질문을 함께 나누고자 합니다.

## 주요 내용
- 기술 변화 속 일과 삶의 의미에 대한 재검토
- 알고리즘 사회에서 개인의 주체성
- 기술 격차와 공동체의 책무
- 질문 후보에 대한 논의와 사회를 읽는 본질적 질문의 정립

## 진행 방식
- 주최: 춘천교육대학교 초등교육연구원
- 주관: 인류와미래연구소
- 발제: 방담이 (인류와미래연구소 연구개발부장)
- Zoom 화상회의로 진행하며, 발제 뒤 질의응답과 자유 토론이 이어집니다.

관심 있는 분들의 많은 참여를 바랍니다.

## 참여 신청
아래 주소에서 소속, 직위, 전공, 성명, 이메일, 전화번호를 적어 신청해 주세요. **사전 신청을 해 주신 분들께 발표 자료를 보내 드립니다.**

- 참여 신청: https://inshnf.com/event-apply/

## Zoom 접속 정보
- 회의 참가: https://us06web.zoom.us/j/85931904705?pwd=BnVImp9Tlgm6trOepRMSrtbVECa2lx.1
- 회의 ID: 859 3190 4705

## 문의
인류와미래연구소 · 033-260-6461 · hjyoon@cnue.ac.kr',
];
$cat = get_category_by_slug('news-notice-2')->term_id;
$now = current_time('mysql');
$arr = ['post_type' => 'post', 'post_status' => 'publish', 'post_title' => $title, 'post_category' => [$cat],
  'post_content' => '', 'comment_status' => 'closed', 'ping_status' => 'closed'];
if ($old) { $id = $old[0]->ID; $f0 = get_post_meta($id, 'hnf_f', true); $f['photos'] = $f0['photos'] ?? []; $files = get_post_meta($id, 'hnf_files', true) ?: []; $arr['ID'] = $id; }
else { $arr['post_date'] = $now; $arr['post_date_gmt'] = get_gmt_from_date($now); $id = wp_insert_post(wp_slash($arr), true); if (is_wp_error($id)) { echo $id->get_error_message(); exit; } $files = []; }
if (getenv('HNF_NEW_POSTER')) { foreach (array_merge($f['photos'] ?? [], $files) as $o) wp_update_post(['ID' => $o, 'post_parent' => 0]); $f['photos'] = []; $files = []; }   // 포스터를 새 파일로 바꿀 때(옛 첨부는 떼기만)
if (empty($f['photos'])) {
  foreach (['Weekly_Forum_No3_Poster_1215.jpg', 'Weekly_Forum_No3_Poster_1215.pdf'] as $fn) {
    $t = $H . $fn . '.tmp'; copy($H . $fn, $t);
    $a = media_handle_sideload(['name' => $fn, 'tmp_name' => $t], $id);
    if (is_wp_error($a)) { echo $a->get_error_message(); exit; }
    wp_update_post(['ID' => $a, 'post_title' => 'Weekly Forum No.3 Poster']);
    if (substr($fn, -3) === 'jpg') { $f['photos'] = [$a]; update_post_meta($a, '_wp_attachment_image_alt', '제3차 주간 포럼 포스터 — 사회를 읽는 본질적 질문, 2026. 12. 15.(화) 17:30, 온라인(Zoom)'); }
    else $files = [$a];
  }
}
$arr['ID'] = $id; $arr['post_content'] = hnf_tpl_html('news-notice', $f);
wp_update_post(wp_slash($arr));
update_post_meta($id, 'hnf_f', $f); update_post_meta($id, 'hnf_files', $files); update_post_meta($id, 'hnf_writer', '연구개발부');
set_post_thumbnail($id, $f['photos'][0]);
stick_post($id); unstick_post(435);   // 지난 2차 공지는 고정 풂
echo "post $id ", get_permalink($id), " photo ", $f['photos'][0], " pdf ", $files[0], "\n";
