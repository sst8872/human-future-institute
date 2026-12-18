<?php
/* HNF 큐레이션 No.6~13 올리기 (2026-12-18 작성, 날짜 12-01~12-16). 서버에서: wp eval-file seed2.php  (그림은 ~/hnf_setup/curation-NN.jpg)
/* 12-18 이후 소개글은 fix_1218.php·fix_1218b.php가 최신(이 파일 소개글은 옛 것) */
   원문 대조(12-18): 소개글 용어는 원문 그대로, 출처는 원문 서지에서 확인. 다시 돌려도 같은 호수 글은 고쳐 씀. */
require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
$H = getenv('HOME') . '/hnf_setup/';
$tid = get_category_by_slug('pub-curation')->term_id;
$kids = [];
foreach (['1' => '논문', '2' => '책', '3' => '기사', '4' => '보도자료', '5' => '정책·보고서'] as $n => $nm) $kids[$nm] = get_category_by_slug('pub-curation-' . $n)->term_id;
$D = [
 [6, '정책·보고서', '2026-12-01 09:00:00', 'curation-06.jpg', 'Recommendation on the Ethics of Artificial Intelligence',
  '2021년 유네스코 총회에서 193개 회원국이 채택한 권고로, 인공지능 윤리에 관한 최초의 국제 규범이다. 인권과 인간 존엄성의 존중을 비롯한 네 가지 가치를 바탕으로, 교육과 연구를 포함한 11개 정책 분야의 실천 과제를 담고 있다.',
  '인간 존엄성 존중의 원칙은 교육 현장에서 어떻게 실천될 수 있는가?', '#AI윤리 #인간존엄성 #UNESCO',
  'UNESCO. (2022). *Recommendation on the ethics of artificial intelligence*. https://unesdoc.unesco.org/ark:/48223/pf0000381137',
  'https://unesdoc.unesco.org/ark:/48223/pf0000381137', '나무 받침대 위의 오래된 지구본'],
 [7, '논문', '2026-12-03 09:00:00', 'curation-07b.jpg', 'On the Dangers of Stochastic Parrots: Can Language Models Be Too Big?',
  '2021년 FAccT 학회에서 발표된 논문으로, 대규모 언어 모델의 위험을 다룬다. 개발에 드는 환경적, 재정적 비용과 학습 데이터의 편향을 지적하고, 의미와 관계없이 언어 형식을 이어 붙이는 모델을 「확률적 앵무새」라고 규정한다.',
  '의미를 이해하지 못하는 언어 모델의 글을 교육에서 어떻게 다루어야 하는가?', '#언어모델 #확률적앵무새 #AI윤리',
  'Bender, E. M., Gebru, T., et al. (2021). On the dangers of stochastic parrots: Can language models be too big? In *Proceedings of the 2021 ACM Conference on Fairness, Accountability, and Transparency* (pp. 610–623). ACM. https://doi.org/10.1145/3442188.3445922',
  'https://doi.org/10.1145/3442188.3445922', '흩어진 금속 활자'],
 [8, '정책·보고서', '2026-12-05 09:00:00', 'curation-08.jpg', 'Reimagining our futures together: a new social contract for education',
  '2021년 유네스코 교육의 미래 국제위원회가 발표한 보고서로, 교육을 위한 새로운 사회계약을 제안한다. 평생에 걸쳐 양질의 교육을 받을 권리를 보장하고, 공공의 노력이자 공동재로서 교육을 강화해야 한다는 두 원칙을 기초로 한다.',
  '교육을 공동재로 볼 때 AI 도입은 어떤 기준으로 결정되어야 하는가?', '#교육의미래 #사회계약 #공동재',
  'International Commission on the Futures of Education. (2021). *Reimagining our futures together: A new social contract for education*. UNESCO. https://doi.org/10.54675/ASRB4722',
  'https://doi.org/10.54675/ASRB4722', '햇빛이 드는 빈 교실'],
 [9, '정책·보고서', '2026-12-07 09:00:00', 'curation-09.jpg', 'AI competency framework for teachers',
  '2024년 유네스코가 발표한 교사 AI 역량 프레임워크로, 인공지능 시대에 교사에게 필요한 15개 역량을 5개 차원으로 정리하였다. AI 활용 기술뿐 아니라 인간 중심 사고방식과 AI 윤리를 교사 역량에 포함한다.',
  'AI를 활용하는 수업에서 교사의 고유한 역할은 무엇인가?', '#교사역량 #AI교수법 #UNESCO',
  'Miao, F., Cukurova, M. (2024). *AI competency framework for teachers*. UNESCO. https://doi.org/10.54675/ZJTE2084',
  'https://doi.org/10.54675/ZJTE2084', '칠판과 책상이 놓인 빈 교실'],
 [10, '정책·보고서', '2026-12-09 09:00:00', 'curation-10.jpg', 'AI and the future of education: disruptions, dilemmas and directions',
  '2025년 유네스코가 발표한 논집으로, 여러 나라의 사상가, 교육 지도자, 정책 결정자가 쓴 글 21편을 수록하였다. AI가 교육에 제기하는 철학적, 윤리적, 교육학적 딜레마를 다양한 관점에서 논의한다.',
  'AI가 지식을 생산하는 시대에 학교 교육의 목적은 무엇인가?', '#교육의목적 #AI와교육 #UNESCO',
  'UNESCO. (2025). *AI and the future of education: Disruptions, dilemmas and directions*. https://doi.org/10.54675/KECK1261',
  'https://doi.org/10.54675/KECK1261', '노을 진 하늘 아래 이정표'],
 [11, '정책·보고서', '2026-12-11 09:00:00', 'curation-11.jpg', 'A new direction for students in an AI world: Prosper, prepare, protect',
  '2026년 브루킹스 연구소가 발표한 보고서로, 50개국에서 1년간 진행한 연구를 바탕으로 생성형 AI가 학생에게 미치는 위험이 현재로서는 이점보다 크다고 분석한다. 대응 방안으로 번영, 준비, 보호의 세 축과 12개 권고를 제시한다.',
  '생성형 AI의 위험이 이점보다 크다면 학교는 어떤 원칙으로 활용해야 하는가?', '#생성형AI #학생 #Brookings',
  'Burns, M., Winthrop, R., et al. (2026). *A new direction for students in an AI world: Prosper, prepare, protect*. Brookings Institution. https://www.brookings.edu/articles/a-new-direction-for-students-in-an-ai-world-prosper-prepare-protect/',
  'https://www.brookings.edu/articles/a-new-direction-for-students-in-an-ai-world-prosper-prepare-protect/', '책상 위에 펼친 공책과 연필'],
 [12, '정책·보고서', '2026-12-13 09:00:00', 'curation-12.jpg', 'Empowering Learners for the Age of AI: An AI Literacy Framework for Primary and Secondary Education',
  '2026년 유럽연합 집행위원회와 OECD가 함께 발표한 초·중등 AI 리터러시 프레임워크로, 4개 영역 19개 역량을 제시한다. 이 프레임워크는 PISA 2029에 새로 도입되는 미디어와 AI 리터러시 평가에도 활용된다.',
  'AI 리터러시를 평가할 때 측정하기 어려운 역량은 무엇인가?', '#AI리터러시 #PISA2029 #OECD',
  'OECD, European Union. (2026). *Empowering learners for the age of AI: An AI literacy framework for primary and secondary education*. OECD Publishing. https://doi.org/10.1787/65cd27d4-en',
  'https://www.oecd.org/en/publications/empowering-learners-for-the-age-of-ai_65cd27d4-en.html', '회로 기판'],
 [13, '보도자료', '2026-12-16 09:00:00', 'curation-13.jpg', '‘교육분야 인공지능 윤리원칙’ 개정안 시안 발표',
  '2026년 교육부가 발표한 보도자료로, 2022년 제정한 교육분야 인공지능 윤리원칙의 개정 시안을 담고 있다. 인간중심성, 교육의 공공선, 교육의 지속가능성을 3대 핵심가치로 하며, 교수자가 AI 없이 수행해야 할 기초학습의 기회를 보장하도록 하였다.',
  'AI 없이 수행해야 할 기초학습의 범위는 어떻게 정해야 하는가?', '#AI윤리원칙 #인간중심성 #교육부',
  '교육부. (2026, 12월 16일). *‘교육분야 인공지능 윤리원칙’ 개정안 시안 발표* [보도자료]. https://www.moe.go.kr/boardCnts/viewRenew.do?boardID=294&boardSeq=108103&lev=0&m=020402',
  'https://www.moe.go.kr/boardCnts/viewRenew.do?boardID=294&boardSeq=108103&lev=0&m=020402', '창가에 놓인 나침반'],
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
    // 그림을 바꾼 호(새 파일 이름)는 새로 올림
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
    // 수정 시각도 게시일로(「최종 수정일」이 오늘로 나오지 않게)
    global $wpdb; $wpdb->update($wpdb->posts, ['post_modified' => $date, 'post_modified_gmt' => get_gmt_from_date($date)], ['ID' => $id]); clean_post_cache($id);
    echo "No.$no 글 $id 그림 $th " . get_the_date('Y.m.d', $id) . "\n";
}
