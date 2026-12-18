<?php
/* HNF 큐레이션 첫 5편 올리기 (2026-11-30). 서버에서: wp eval-file seed.php  (그림은 ~/hnf_setup/curation-0N.jpg)
/* 12-18 이후 소개글은 fix_1218.php·fix_1218b.php가 최신(이 파일 소개글은 옛 것) */
   다시 돌려도 같은 호수 글은 고쳐 씀. */
require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
$H = getenv('HOME') . '/hnf_setup/';
// 1) 분류
$top = get_category_by_slug('pub-curation');
$tid = $top ? $top->term_id : wp_insert_term('HNF 큐레이션', 'category', ['slug' => 'pub-curation'])['term_id'];
$kids = [];
foreach (['1' => '논문', '2' => '책', '3' => '기사', '4' => '보도자료', '5' => '정책·보고서'] as $n => $nm) {
    $k = get_category_by_slug('pub-curation-' . $n);
    $kids[$nm] = $k ? $k->term_id : wp_insert_term($nm, 'category', ['slug' => 'pub-curation-' . $n, 'parent' => $tid])['term_id'];
}
// 2) 페이지
$pg = get_page_by_path('pub-curation');
if (!$pg) { $pid = wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'HNF 큐레이션', 'post_name' => 'pub-curation', 'comment_status' => 'closed']); echo "page $pid\n"; }
else echo "page {$pg->ID} (있음)\n";
// 3) 글
$D = [
 [1, '보도자료', '2026-11-26 09:00:00', 'curation-01b.jpg', '모두를 위한 인공지능(AI) 인재양성 방안 발표',
  '2025년 교육부가 발표한 「모두를 위한 인공지능(AI) 인재양성 방안(AI for All)」으로, 국민 누구나 AI를 쉽게 활용할 수 있도록 전 생애주기에 걸쳐 보편적 AI 교육을 확대하고, 혁신인재, 융합인재 등 다층적 AI 인재를 양성하는 것을 주요 목표로 한다.',
  '보편적 AI 교육이 시행된다면 어떤 역량이 먼저 길러져야 하는가?', '#AI인재양성 #보편적AI교육 #평생교육',
  '교육부. (2025, 11월 10일). *모두를 위한 인공지능(AI) 인재양성 방안 발표* [보도자료]. https://www.moe.go.kr/boardCnts/viewRenew.do?boardID=294&boardSeq=104462&lev=0&m=020402',
  'https://www.moe.go.kr/boardCnts/viewRenew.do?boardID=294&boardSeq=104462&lev=0&m=020402', '로봇 손'],
 [2, '정책·보고서', '2026-11-27 09:00:00', 'curation-02.jpg', 'OECD Digital Education Outlook 2026: Exploring Effective Uses of Generative AI in Education',
  '2026년 OECD가 발표한 디지털 교육 전망 보고서로, 생성형 AI는 분명한 교수 원칙 아래 쓰일 때 학습을 돕는다고 분석한다. 교육적 지도 없이 쓰면 수행만 나아질 뿐 학습 향상(learning gains)으로 이어지지 않고, 메타인지적 나태의 위험이 있다고 본다.',
  '생성형 AI로 과제 수행 역량이 향상된다면 이를 진정한 향상이라 할 수 있는가?', '#생성형AI #학습효과 #OECD',
  'OECD. (2026). *OECD digital education outlook 2026: Exploring effective uses of generative AI in education*. https://doi.org/10.1787/062a7394-en',
  'https://doi.org/10.1787/062a7394-en', '노트북 앞에서 생각에 잠긴 학습자'],
 [3, '정책·보고서', '2026-11-28 09:00:00', 'curation-03.jpg', '인공지능 발전과 신뢰 기반 조성 등에 관한 기본법',
  '2026년 1월 22일 시행된 인공지능 기본법으로, 인공지능의 건전한 발전과 신뢰 기반 조성에 필요한 기본적인 사항을 규정한다. 인공지능, 고영향 인공지능, 생성형 인공지능을 정의하고, 생성형 AI 결과물 표시 등 투명성 확보 의무를 둔다.',
  'AI가 만든 결과물임을 표시하는 것만으로 신뢰가 확보될 수 있는가?', '#AI기본법 #투명성 #고영향AI',
  '인공지능 발전과 신뢰 기반 조성 등에 관한 기본법, 법률 제20676호 (2025). https://www.law.go.kr/법령/인공지능발전과신뢰기반조성등에관한기본법/(20676,20250121)',
  'https://www.law.go.kr/법령/인공지능발전과신뢰기반조성등에관한기본법/(20676,20250121)', '정의의 여신상'],
 [4, '정책·보고서', '2026-11-29 09:00:00', 'curation-04.jpg', '대학 AI 활용 윤리 가이드라인',
  '2026년 교육부가 한국대학교육협의회와 함께 발표한 윤리 지침으로, 대학이 자체 AI 활용 지침을 세울 때 참고하도록 했다. 학문적 진실성, 인간 중심성과 책임성, 투명성과 신뢰성, 공정성, 정보 보호 및 보안의 5대 핵심 원칙을 제시한다.',
  'AI 활용 환경에서 대학의 학문적 진실성은 어떻게 확보되어야 하는가?', '#대학 #AI윤리 #학문적진실성',
  '김자미, 유길상. (2026). *대학 AI 활용 윤리 가이드라인*. 한국대학교육협의회. https://www.moe.go.kr/boardCnts/viewRenew.do?boardID=333&boardSeq=107002&lev=0&m=0303',
  'https://www.moe.go.kr/boardCnts/viewRenew.do?boardID=333&boardSeq=107002&lev=0&m=0303', '대학 강의실'],
 [5, '보도자료', '2026-11-30 09:00:00', 'curation-05b.jpg', '인공지능(AI) 교과, 교원이 주도하여 교육자료부터 인정교과서까지 만든다',
  '2026년 교육부가 발표한 보도자료로, 공모로 선정한 AI 관련 16개 과목(초등학교 6개, 중학교 2개, 고등학교 8개)의 교과서를 교원이 직접 집필하는 「교원 주도형 교과서」로 개발한다. 2027년 1학기 시범 적용을 거쳐 2028년 3월부터 학교 수업에 적용된다.',
  'AI 기술이 빠르게 바뀌는 상황에서 교과서에는 어떤 내용을 담아야 하는가?', '#AI교과 #인정교과서 #교원참여',
  '교육부. (2026, 8월 27일). *인공지능(AI) 교과, 교원이 주도하여 교육자료부터 인정교과서까지 만든다* [보도자료]. https://www.moe.go.kr/boardCnts/viewRenew.do?boardID=294&boardSeq=107049&lev=0&m=020402',
  'https://www.moe.go.kr/boardCnts/viewRenew.do?boardID=294&boardSeq=107049&lev=0&m=020402', '둥근 서가에 책이 가득한 도서관'],
];
foreach ($D as [$no, $kid, $date, $img, $title, $intro, $q, $tags, $apa, $link, $alt]) {
    $old = get_posts(['cat' => $tid, 'posts_per_page' => -1, 'post_status' => 'any', 'meta_key' => 'hnf_cu_no', 'meta_value' => $no]);
    $f = ['issue' => (string) $no, 'intro' => $intro, 'q' => $q, 'tags' => $tags, 'apa' => $apa, 'link' => $link];
    $arr = ['post_type' => 'post', 'post_status' => 'publish', 'post_title' => $title, 'post_category' => [$kids[$kid]],
        'post_date' => $date, 'post_date_gmt' => get_gmt_from_date($date), 'edit_date' => true, 'post_excerpt' => $intro,
        'post_content' => hnf_tpl_html('pub-curation', $f), 'comment_status' => 'closed', 'ping_status' => 'closed'];
    if ($old) { $arr['ID'] = $old[0]->ID; $id = wp_update_post(wp_slash($arr), true); } else $id = wp_insert_post(wp_slash($arr), true);
    if (is_wp_error($id)) { echo $id->get_error_message(); exit; }
    $of = get_post_meta($id, 'hnf_f', true);
    $th = is_array($of) ? (int) ($of['thumb'] ?? 0) : 0;
    if (!$th || !get_post($th)) {
        $t = $H . $img . '.tmp'; copy($H . $img, $t);
        $th = media_handle_sideload(['name' => $img, 'tmp_name' => $t], $id);
        if (is_wp_error($th)) { echo $th->get_error_message(); exit; }
        update_post_meta($th, '_wp_attachment_image_alt', $alt);
    }
    $f['thumb'] = $th;
    update_post_meta($id, 'hnf_f', $f);
    update_post_meta($id, 'hnf_cu_no', $no);
    update_post_meta($id, 'hnf_writer', '연구개발부');
    set_post_thumbnail($id, $th);
    echo "No.$no 글 $id 그림 $th " . get_the_date('Y.m.d', $id) . "\n";
}
