<?php
/* HNF 큐레이션 No.19~23 (2026-12-29 작성, 사용자와 문구 다듬음). No.19는 12-29 바로 게시, 나머지는 WordPress 예약 발행(이틀 간격, 오전에 시각을 달리해서 — 사용자 지시).
   서버에서: wp eval-file - < seed4.php  (그림은 ~/hnf_setup/curation-NN.jpg). 다시 돌려도 같은 호수 글은 고쳐 씀 */
require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
$H = getenv('HOME') . '/hnf_setup/';
$tid = get_category_by_slug('pub-curation')->term_id;
$kids = [];
foreach (['1' => '논문', '2' => '책', '3' => '기사', '4' => '보도자료', '5' => '정책·보고서'] as $n => $nm) $kids[$nm] = get_category_by_slug('pub-curation-' . $n)->term_id;
$D = [
 [19, '정책·보고서', '2026-12-29 09:37:00', 'curation-19.jpg', '대한민국 인공지능 윤리원칙',
  '2026년 정부가 관계부처 합동으로 확정한 윤리원칙으로, 인공지능 기본법 제27조에 따라 제정되었다. 인간의 존엄성, 사회의 공공선, 인류의 지속가능성을 3대 가치로 하고, 7대 원칙과 함께 AI 공급자, 이용자, 정부·사회의 역할을 제시한다.',
  'AI 이용자의 윤리적 책임은 학교 교육에서 어떻게 다루어져야 하는가?', '#AI윤리원칙 #3대가치 #AI이용자',
  '관계부처 합동. (2026). *대한민국 인공지능 윤리원칙*. 과학기술정보통신부. https://www.korea.kr/archive/expDocView.do?docId=41882',
  'https://www.korea.kr/archive/expDocView.do?docId=41882', '한옥 처마와 하늘'],
 [20, '논문', '2026-12-31 10:48:00', 'curation-20.jpg', 'The global landscape of AI ethics guidelines',
  '2019년 Nature Machine Intelligence에 실린 논문으로, AI 윤리 지침 84건을 분석했다. 여러 지침에 공통으로 나타난 원칙은 투명성, 정의와 공정성, 무해성, 책임, 프라이버시였으며, 이를 해석하고 실행하는 방식은 지침마다 차이가 있었다.',
  'AI 윤리 지침의 공통 원칙은 교육 현장의 지침으로 어떻게 구체화될 수 있는가?', '#AI윤리 #윤리지침 #원칙과이행',
  'Jobin, A., Ienca, M., et al. (2019). The global landscape of AI ethics guidelines. *Nature Machine Intelligence*, *1*(9), 389–399. https://doi.org/10.1038/s42256-019-0088-2',
  'https://doi.org/10.1038/s42256-019-0088-2', '등고선처럼 겹친 종이 지형'],
 [21, '논문', '2027-01-02 08:27:00', 'curation-21.jpg', 'ChatGPT for good? On opportunities and challenges of large language models for education',
  '2023년 Learning and Individual Differences에 실린 논평으로, 대규모 언어 모델이 교육에 주는 기회와 과제를 학생과 교사의 관점에서 살펴본다. 교사와 학습자가 이 기술과 그 한계를 이해하는 역량과 리터러시를 갖추어야 한다고 본다.',
  '대규모 언어 모델의 한계를 이해하는 역량은 교과 교육에서 어떻게 길러져야 하는가?', '#대규모언어모델 #ChatGPT #AI리터러시',
  'Kasneci, E., Sessler, K., et al. (2023). ChatGPT for good? On opportunities and challenges of large language models for education. *Learning and Individual Differences*, *103*, 102274. https://doi.org/10.1016/j.lindif.2023.102274',
  'https://doi.org/10.1016/j.lindif.2023.102274', '대화 말풍선'],
 [22, '정책·보고서', '2027-01-04 11:36:00', 'curation-22.jpg', 'The Future of Jobs Report 2025',
  '2025년 세계경제포럼이 발표한 일자리 전망 보고서로, 55개 경제권의 고용주 1,000여 곳을 조사했다. 2030년까지 생기고 사라지는 일자리가 현재의 22%에 이르고, 노동자 기술의 39%가 바뀌거나 쓸모없어질 것으로 전망한다.',
  '노동자의 기술이 빠르게 바뀐다면 학교 교육과정은 어떤 기준으로 내용을 골라야 하는가?', '#일자리의미래 #기술변화 #세계경제포럼',
  'World Economic Forum. (2025). *The future of jobs report 2025*. https://www.weforum.org/publications/the-future-of-jobs-report-2025/',
  'https://www.weforum.org/publications/the-future-of-jobs-report-2025/', '노을 속 건설 크레인'],
 [23, '정책·보고서', '2027-01-06 09:12:00', 'curation-23.jpg', 'International AI Safety Report 2026',
  '2026년 발표된 국제 보고서로, 범용 AI의 능력과 새로 나타나는 위험, 안전 관리의 현황에 관한 과학적 근거를 종합하고 있다. 2023년 영국 AI 안전 정상회의를 계기로 해마다 발간되고 있다.',
  '범용 AI의 위험에 관한 과학적 평가는 교육 정책 결정에 어떻게 반영되어야 하는가?', '#AI안전 #범용AI #국제보고서',
  'Bengio, Y., Clare, S., et al. (2026). *International AI safety report 2026*. https://internationalaisafetyreport.org/publication/international-ai-safety-report-2026',
  'https://internationalaisafetyreport.org/publication/international-ai-safety-report-2026', '밤바다를 비추는 등대'],
];
foreach ($D as [$no, $kid, $date, $img, $title, $intro, $q, $tags, $apa, $link, $alt]) {
    $old = get_posts(['cat' => $tid, 'posts_per_page' => -1, 'post_status' => 'any', 'meta_key' => 'hnf_cu_no', 'meta_value' => $no]);
    $f = ['issue' => (string) $no, 'intro' => $intro, 'q' => $q, 'tags' => $tags, 'apa' => $apa, 'link' => $link];
    $arr = ['post_type' => 'post', 'post_status' => 'future', 'post_title' => $title, 'post_category' => [$kids[$kid]],
        'post_date' => $date, 'post_date_gmt' => get_gmt_from_date($date), 'edit_date' => true, 'post_excerpt' => $intro,
        'post_content' => hnf_tpl_html('pub-curation', $f), 'comment_status' => 'closed', 'ping_status' => 'closed'];
    if ($old) { $arr['ID'] = $old[0]->ID; $id = wp_update_post(wp_slash($arr), true); } else $id = wp_insert_post(wp_slash($arr), true);
    if (is_wp_error($id)) { echo $id->get_error_message(); exit; }
    $of = get_post_meta($id, 'hnf_f', true);
    $th = is_array($of) ? (int) ($of['thumb'] ?? 0) : 0;
    if ($th && get_post($th) && strpos(basename((string) get_post_meta($th, '_wp_attached_file', true)), pathinfo($img, PATHINFO_FILENAME)) !== 0) $th = 0;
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
    global $wpdb; $wpdb->update($wpdb->posts, ['post_modified' => $date, 'post_modified_gmt' => get_gmt_from_date($date)], ['ID' => $id]); clean_post_cache($id);
    echo "No.$no 글 $id 그림 $th " . get_post_status($id) . ' ' . get_post_field('post_date', $id) . "\n";
}
