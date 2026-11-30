<?php
/* 제2차 주간 포럼 공지(학술 행사) 올리기 — 1차 공지(글 142)와 같은 모양. 그림·PDF는 ~/hnf_setup/ */
require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
$H = getenv('HOME') . '/hnf_setup/';
$title = '제2차 주간 포럼 「기술이 묻는 본질적 질문」 참여 안내';
$old = get_posts(['title' => $title, 'post_type' => 'post', 'post_status' => 'any', 'posts_per_page' => 1]);
$f = [
 'ev_date' => '2026. 12. 8.(화) 19:00~20:00',
 'ev_place' => '온라인(Zoom) · 접속 정보는 본문 아래 참고',
 'ev_target' => '대학 연구자, 교원, 예비교사 등 관심 있는 누구나',
 'ev_apply' => '홈페이지 참여 신청 (본문 「참여 신청」 참고)',
 'body' => '인류와미래연구소 제2차 주간 포럼을 엽니다. 이번 포럼에서는 박은미 기획운영부장이 「기술이 묻는 본질적 질문」을 주제로 발제하고, 참석자 여러분과 함께 이야기를 나누고자 합니다.

## 포럼 취지
인공지능이 데이터로 지식을 만들고 판단까지 대신하는 시대, 기술은 우리에게 인간의 지능은 무엇이며 인간과 기계의 경계는 어디인지를 묻고 있습니다. 이번 포럼에서는 기술이 던지는 이 본질적 질문을 함께 나누고자 합니다.

## 주요 내용
- AI 시대, HI(Human Intelligence)는 어떻게 정의되어야 하는가
- 실험 없이 데이터로 지식을 생성하는 AI를 과학자라 할 수 있는가
- AI가 발견한 지식을 우리가 이해했다고 말할 수 있는가
- 어디까지가 인간이고, 어디부터가 기계인가

## 진행 방식
- 주최: 춘천교육대학교 초등교육연구원
- 주관: 인류와미래연구소
- 발제: 박은미 (인류와미래연구소 기획운영부장)
- Zoom 화상회의로 진행하며, 발제 뒤 질의응답과 자유 토론이 이어집니다.

관심 있는 분들의 많은 참여를 바랍니다.

## 참여 신청
아래 주소에서 소속, 직위, 전공, 성명, 이메일, 전화번호를 적어 신청해 주세요. **사전 신청을 해 주신 분들께 발표 자료를 보내 드립니다.**

- 참여 신청: https://inshnf.com/event-apply/

## Zoom 접속 정보
- 회의 참가: https://us06web.zoom.us/j/85087856709?pwd=zsHWYvIF9yI376DF3COqUr0k8kuvHW.1
- 회의 ID: 850 8785 6709

## 문의
인류와미래연구소 · 033-260-6461 · hjyoon@cnue.ac.kr',
];
$cat = get_category_by_slug('news-notice-2')->term_id;
$now = current_time('mysql');
$arr = ['post_type' => 'post', 'post_status' => 'publish', 'post_title' => $title, 'post_category' => [$cat],
  'post_content' => '', 'comment_status' => 'closed', 'ping_status' => 'closed'];
if ($old) { $id = $old[0]->ID; $f0 = get_post_meta($id, 'hnf_f', true); $f['photos'] = $f0['photos'] ?? []; $files = get_post_meta($id, 'hnf_files', true) ?: []; $arr['ID'] = $id; }
else { $arr['post_date'] = $now; $arr['post_date_gmt'] = get_gmt_from_date($now); $id = wp_insert_post(wp_slash($arr), true); if (is_wp_error($id)) { echo $id->get_error_message(); exit; } $files = []; }
if (empty($f['photos'])) {
  foreach (['Weekly_Forum_No2_Poster.jpg', 'Weekly_Forum_No2_Poster.pdf'] as $fn) {
    $t = $H . $fn . '.tmp'; copy($H . $fn, $t);
    $a = media_handle_sideload(['name' => $fn, 'tmp_name' => $t], $id);
    if (is_wp_error($a)) { echo $a->get_error_message(); exit; }
    wp_update_post(['ID' => $a, 'post_title' => 'Weekly Forum No.2 Poster']);
    if (substr($fn, -3) === 'jpg') { $f['photos'] = [$a]; update_post_meta($a, '_wp_attachment_image_alt', '제2차 주간 포럼 포스터 — 기술이 묻는 본질적 질문, 2026. 12. 8.(화) 19:00, 온라인(Zoom)'); }
    else $files = [$a];
  }
}
$arr['ID'] = $id; $arr['post_content'] = hnf_tpl_html('news-notice', $f);
wp_update_post(wp_slash($arr));
update_post_meta($id, 'hnf_f', $f); update_post_meta($id, 'hnf_files', $files); update_post_meta($id, 'hnf_writer', '연구개발부');
set_post_thumbnail($id, $f['photos'][0]);
stick_post($id); unstick_post(142);   // 지난 1차 공지는 고정 풂
echo "post $id ", get_permalink($id), " photo ", $f['photos'][0], " pdf ", $files[0], "\n";
