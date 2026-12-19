<?php
/* 제1차 학제 간 연구자 간담회 공지(학술 행사, 12-19) — 포럼 공지와 같은 틀, 포스터는 밝은 판(_tools/poster/meeting-01). 그림·PDF는 ~/hnf_setup/ */
require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
$H = getenv('HOME') . '/hnf_setup/';
$title = '제1차 학제 간 연구자 간담회 참여 안내';
$old = get_posts(['title' => $title, 'post_type' => 'post', 'post_status' => 'any', 'posts_per_page' => 1]);
$f = [
 'ev_date' => '2026. 12. 29.(화) 17:00~19:00',
 'ev_place' => '온라인(Zoom) · 접속 정보는 본문 아래 참고',
 'ev_target' => '과학교육·인문학·사회과학·교육학·과학기술 분야 연구자',
 'ev_apply' => '홈페이지 참여 신청 (본문 「참여 신청」 참고)',
 'body' => '인류와미래연구소 제1차 학제 간 연구자 간담회를 엽니다. 이번 간담회에서는 HNF 연구보고서 [2026-1호]에 제시한 본질적 질문 12개의 초안을 두고 여러 분야 연구자의 의견을 듣고자 합니다.

## 간담회 취지
연구소는 HNF 연구보고서 [2026-1호]에서 기술, 인문과 사회, 교육의 세 관점으로 본질적 질문 12개를 정리하여 초안으로 내놓았습니다. 이 질문들이 인간 개념의 재정의라는 물음을 제대로 담고 있는지는 한 분야의 시각만으로 판단하기 어렵습니다. 이번 간담회에서는 과학교육, 인문학, 사회과학, 교육학, 과학기술 분야의 연구자를 모시고 초안에 대한 의견을 듣습니다. 각 분야에서 보기에 더하거나 다듬어야 할 질문은 없는지 함께 살펴보고자 합니다.

## 주요 내용
- 본질적 질문 12개(초안) 소개
- 분야별 연구자 의견 청취
- 질문의 보완 방향 논의

## 진행 방식
- 주최: 춘천교육대학교 초등교육연구원
- 주관: 인류와미래연구소
- 사회: 김지영 (인류와미래연구소 미래혁신부장)
- Zoom 화상회의로 진행합니다.

여러 분야 연구자의 많은 참여를 바랍니다.

## 참여 신청
아래 주소에서 소속, 직위, 전공, 성명, 이메일, 전화번호를 적어 신청해 주세요. **사전 신청을 해 주신 분들께 간담회 자료와 접속 안내를 보내 드립니다.**

- 참여 신청: https://inshnf.com/meeting-apply/

## Zoom 접속 정보
- 회의 참가: https://us06web.zoom.us/j/86374142817?pwd=8CvCSuKqQFbf0zNfdPFaNtVci4yVzp.1
- 회의 ID: 863 7414 2817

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
  foreach (['1st_Meeting_Poster.jpg', '1st_Meeting_Poster.pdf'] as $fn) {
    $t = $H . $fn . '.tmp'; copy($H . $fn, $t);
    $a = media_handle_sideload(['name' => $fn, 'tmp_name' => $t], $id);
    if (is_wp_error($a)) { echo $a->get_error_message(); exit; }
    wp_update_post(['ID' => $a, 'post_title' => '1st Meeting Poster']);
    if (substr($fn, -3) === 'jpg') { $f['photos'] = [$a]; update_post_meta($a, '_wp_attachment_image_alt', '제1차 학제 간 연구자 간담회 포스터 — 기술 변혁의 시대, 인간 개념의 재정의, 2026. 12. 29.(화) 17:00, 온라인(Zoom)'); }
    else $files = [$a];
  }
}
$arr['ID'] = $id; $arr['post_content'] = hnf_tpl_html('news-notice', $f);
wp_update_post(wp_slash($arr));
update_post_meta($id, 'hnf_f', $f); update_post_meta($id, 'hnf_files', $files); update_post_meta($id, 'hnf_writer', '연구개발부');
set_post_thumbnail($id, $f['photos'][0]);
echo "post $id ", get_permalink($id), " photo ", $f['photos'][0], " pdf ", $files[0], "\n";
