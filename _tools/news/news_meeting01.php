<?php
/* 연구소 소식: 제1차 학제 간 연구자 간담회 개최 (2026-12-29, 사용자와 문구 확정)
   서버에서: wp eval-file - < news_meeting01.php  (그림 ~/hnf_setup/news-meeting01.jpg). 다시 돌리면 같은 제목 글을 고쳐 씀 */
require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
$H = getenv('HOME') . '/hnf_setup/';
$img = 'news-meeting01-v2.jpg';
$date = '2026-12-29 21:40:00';
$title = '인류와미래연구소, 제1차 학제 간 연구자 간담회 개최';
$sub = '본질적 질문을 키워드의 형태로 재구성, 2027년 한 해 동안 선정된 키워드 중심으로 포럼 기획 및 운영 예정';
$body = <<<'B'
**본질적 질문을 키워드의 형태로 재구성, 2027년 한 해 동안 선정된 키워드 중심으로 포럼 기획 및 운영 예정**

인류와미래연구소는 12월 29일(화) 오후 5시부터 7시까지 온라인(Zoom)으로 제1차 학제 간 연구자 간담회를 개최하였다. 이번 간담회는 춘천교육대학교 초등교육연구원이 주최하고 인류와미래연구소가 주관하였으며, 김지영 미래혁신부장이 사회를 맡았다.

이번 간담회에서는 연구소가 네 차례 포럼 개최를 통해 선정한 본질적 질문 12개(초안)를 여러 분야 연구자와 공유하고 의견을 수렴하였다.

## 본질적 질문 12개, 키워드 12개로 재구성

연구소는 간담회에서 수렴한 의견을 바탕으로 키워드를 도출하였다. 이는 발제자가 전공 분야와 연구 관심에 따라 포럼 주제를 자율적으로 설계할 수 있도록 하기 위한 것이다. 키워드는 기술, 사회, 교육의 세 관점에 따라 각 4개로 구성된다.

- **기술을 보는 본질적 질문을 위한 키워드** — 인식의 주체, 초지능, 인간성, AI 윤리
- **사회를 읽는 본질적 질문을 위한 키워드** — 행위주체성, 인지 외주화, 디지털 격차, 공존
- **교육을 위한 본질적 질문을 위한 키워드** — 학습의 본질, 교사 전문성, 지식의 본성, 미래 역량

## 2027년 키워드 중심 포럼 24회 운영 예정

연구소는 키워드별 논의의 필요성과 범위, 예시 질문을 담은 「[HNF 보고서 1호] 2027 연차계획서」를 발간한다. 2027년에는 키워드를 매월 하나씩 선정하여 격주로 포럼을 개최할 예정이다. 포럼은 1월 12일 제5차 포럼부터 12월 28일 제28차 포럼까지 총 24회로 운영되며, 발제자는 키워드의 범위 안에서 예시 질문을 선택하거나 새로운 물음을 설정하여 주제를 구성하게 된다.

윤회정 소장은 "키워드 중심의 포럼은 여러 분야의 연구자가 서로 다른 학문적 관점에서 주제를 발제하고 함께 검토하는 자리가 될 것"이라며 "2027년 한 해의 논의를 바탕으로 인류와 미래에 관한 연구를 꾸준히 이어 가겠다"고 밝혔다.

첫 포럼인 제5차 포럼은 2027년 1월 12일(화) 오후 5시 온라인으로 개최된다. 나지연 춘천교육대학교 과학교육과 교수가 첫 번째 키워드인 「인식의 주체」를 바탕으로 「AI 시대, 앎의 주체는 누구인가」를 주제로 발제할 예정이다.

- 참여 신청: https://inshnf.com/event-apply/

문의: 인류와미래연구소 033-260-6461, hjyoon@cnue.ac.kr
B;
$f = ['body' => $body];
$old = get_posts(['title' => $title, 'post_type' => 'post', 'post_status' => 'any', 'posts_per_page' => 1]);
$arr = ['post_type' => 'post', 'post_status' => 'publish', 'post_title' => $title, 'post_category' => [10],
    'post_date' => $date, 'post_date_gmt' => get_gmt_from_date($date), 'edit_date' => true, 'post_excerpt' => $sub,
    'comment_status' => 'closed', 'ping_status' => 'closed', 'post_content' => ''];
if ($old) { $arr['ID'] = $old[0]->ID; $id = wp_update_post(wp_slash($arr), true); } else $id = wp_insert_post(wp_slash($arr), true);
if (is_wp_error($id)) { echo $id->get_error_message(); exit; }
$of = get_post_meta($id, 'hnf_f', true);
$th = is_array($of) ? (int) ($of['thumb'] ?? 0) : 0;
if (!$th || !get_post($th)) {
    $t = $H . $img . '.tmp'; copy($H . $img, $t);
    $th = media_handle_sideload(['name' => $img, 'tmp_name' => $t], $id);
    if (is_wp_error($th)) { echo $th->get_error_message(); exit; }
    update_post_meta($th, '_wp_attachment_image_alt', '의자가 둘러놓인 빈 회의실');
}
$f['thumb'] = $th;
update_post_meta($id, 'hnf_f', $f);
update_post_meta($id, 'hnf_writer', '기획운영부');
set_post_thumbnail($id, $th);
wp_update_post(['ID' => $id, 'post_content' => hnf_tpl_html('news-stories', $f)]);
global $wpdb; $wpdb->update($wpdb->posts, ['post_modified' => $date, 'post_modified_gmt' => get_gmt_from_date($date)], ['ID' => $id]); clean_post_cache($id);
echo "글 $id 그림 $th " . get_post_status($id) . ' ' . get_post_field('post_date', $id) . ' ' . get_permalink($id) . "\n";
