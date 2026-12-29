<?php
/* 제5차 포럼 공지(학술 행사) — 2027년 키워드 1 「인식의 주체」. 그림·PDF는 ~/hnf_setup/. HNF_PUBLISH=1이면 게시, 아니면 임시 글 */
require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
$H = getenv('HOME') . '/hnf_setup/';
$title = '제5차 포럼 「AI 시대, 앎의 주체는 누구인가」 참여 안내';
$old = get_posts(['title' => $title, 'post_type' => 'post', 'post_status' => 'any', 'posts_per_page' => 1]);
$f = [
 'ev_date' => '2027. 1. 12.(화) 17:00~18:00',
 'ev_place' => '온라인(Zoom) · 접속 정보는 본문 아래 참고',
 'ev_target' => '대학 연구자, 교원, 예비교사 등 관심 있는 누구나',
 'ev_apply' => '홈페이지 참여 신청 (본문 「참여 신청」 참고)',
 'body' => '인류와미래연구소 제5차 포럼을 엽니다. 이번 포럼에서는 춘천교육대학교 나지연 교수가 「AI 시대, 앎의 주체는 누구인가」를 주제로 발제하고, 참석자 여러분과 함께 이야기를 나누고자 합니다.

## 포럼 취지
과학 연구에 AI가 활용되는 것은 더 이상 놀라운 일이 아닙니다. 이러한 변화 속에서 무엇을 안다고 할 수 있는지, 앎의 주체는 누구인지 살펴볼 필요가 있습니다. 이번 포럼에서는 과학 지식의 생성 및 정당화 과정을 통해, AI 시대 앎의 주체에 대해 함께 이야기를 나누고자 합니다.

## 주요 내용
- AI의 지식 생산과 과학 지식의 정당화
- 과학의 본성 관점에서 본 AI 시대의 지식
- 앎의 주체로서 인간과 AI의 역할
- 키워드 「인식의 주체」를 둘러싼 물음과 논의 방향

## 진행 방식
- 주최: 춘천교육대학교 초등교육연구원
- 주관: 인류와미래연구소
- 발제: 나지연 (춘천교육대학교 과학교육과)
- Zoom 화상회의로 진행하며, 발제 뒤 질의응답과 자유 토론이 이어집니다.

관심 있는 분들의 많은 참여를 바랍니다.

## 참여 신청
아래 주소에서 소속, 직위, 전공, 성명, 이메일, 전화번호를 적어 신청해 주세요. **사전 신청을 해 주신 분들께 발표 자료를 보내 드립니다.**

- 참여 신청: https://inshnf.com/event-apply/

## Zoom 접속 정보
- 회의 참가: https://us06web.zoom.us/j/86538915162?pwd=metgWD9BD7O5EjSKGYEIZVIoucgHgw.1
- 회의 ID: 865 3891 5162

## 문의
인류와미래연구소 · 033-260-6461 · hjyoon@cnue.ac.kr',
];
$pub = getenv('HNF_PUBLISH') ? 'publish' : 'draft';
$cat = get_category_by_slug('news-notice-2')->term_id;
$now = current_time('mysql');
$arr = ['post_type' => 'post', 'post_status' => $pub, 'post_title' => $title, 'post_category' => [$cat],
  'post_content' => '', 'comment_status' => 'closed', 'ping_status' => 'closed', 'post_date' => $now, 'post_date_gmt' => get_gmt_from_date($now)];
if ($old) { $id = $old[0]->ID; $f0 = get_post_meta($id, 'hnf_f', true); $f['photos'] = $f0['photos'] ?? []; $files = get_post_meta($id, 'hnf_files', true) ?: []; $arr['ID'] = $id; }
else { $id = wp_insert_post(wp_slash($arr), true); if (is_wp_error($id)) { echo $id->get_error_message(); exit; } $files = []; }
if (getenv('HNF_NEW_POSTER')) { foreach (array_merge($f['photos'] ?? [], $files) as $o) wp_delete_attachment($o, true); $f['photos'] = []; $files = []; }   // 임시 글 때 올린 포스터를 새 파일로
if (empty($f['photos'])) {
  foreach (['5th_Forum_Poster_v2.jpg', '5th_Forum_Poster_v2.pdf']   // 12-29 제목 위 줄 「2027년 연차계획 1st Keyword」로 바꿔 새 이름(CDN) as $fn) {
    $t = $H . $fn . '.tmp'; copy($H . $fn, $t);
    $a = media_handle_sideload(['name' => $fn, 'tmp_name' => $t], $id);
    if (is_wp_error($a)) { echo $a->get_error_message(); exit; }
    wp_update_post(['ID' => $a, 'post_title' => '5th Forum Poster']);
    if (substr($fn, -3) === 'jpg') { $f['photos'] = [$a]; update_post_meta($a, '_wp_attachment_image_alt', '제5차 포럼 포스터 — AI 시대, 앎의 주체는 누구인가, 2027. 1. 12.(화) 17:00, 온라인(Zoom)'); }
    else $files = [$a];
  }
}
$arr['ID'] = $id; $arr['post_content'] = hnf_tpl_html('news-notice', $f);
wp_update_post(wp_slash($arr));
update_post_meta($id, 'hnf_f', $f); update_post_meta($id, 'hnf_files', $files); update_post_meta($id, 'hnf_writer', '연구개발부');
set_post_thumbnail($id, $f['photos'][0]);
if ($pub === 'publish') {   // 고정: 다가오는 학술 행사 맨 위, 상시 안내 3건
  $s = array_values(array_diff(get_option('sticky_posts', []), [$id, 468]));
  array_unshift($s, $id); update_option('sticky_posts', $s);
}
echo "post $id [$pub] ", get_permalink($id), " photo ", $f['photos'][0], " pdf ", $files[0], " sticky ", implode(',', get_option('sticky_posts', [])), "\n";
