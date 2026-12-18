<?php
/* HNF 큐레이션 원문 재대조 수정 (2026-12-18). wp eval-file fix_1218.php — 수정 시각은 그대로 둠 */
$N = json_decode('{"418": {"intro": "2025년 교육부가 발표한 「모두를 위한 인공지능(AI) 인재양성 방안(AI for All)」으로, 국민 누구나 AI를 쉽게 활용할 수 있도록 전 생애주기에 걸쳐 보편적 AI 교육을 확대하고, 혁신인재, 융합인재 등 다층적 AI 인재를 양성하는 것을 주요 목표로 한다."}, "422": {"intro": "2026년 1월 22일 시행된 인공지능 기본법으로, 인공지능의 건전한 발전과 신뢰 기반 조성에 필요한 기본적인 사항을 규정한다. 인공지능, 고영향 인공지능, 생성형 인공지능을 정의하고, 생성형 AI 결과물 표시 등 투명성 확보 의무를 둔다."}, "424": {"intro": "2026년 교육부가 한국대학교육협의회와 함께 발표한 윤리 지침으로, 대학이 자체 AI 활용 지침을 세울 때 참고하도록 했다. 학문적 진실성, 인간 중심성과 책임성, 투명성과 신뢰성, 공정성, 정보 보호 및 보안의 5대 핵심 원칙을 제시한다.", "apa": "김자미, 유길상. (2026). *대학 AI 활용 윤리 가이드라인*. 한국대학교육협의회. https://www.moe.go.kr/boardCnts/viewRenew.do?boardID=333&boardSeq=107002&lev=0&m=0303"}, "426": {"intro": "2026년 교육부가 발표한 보도자료로, 공모로 선정한 AI 관련 16개 과목(초등학교 6개, 중학교 2개, 고등학교 8개)의 교과서를 교원이 직접 집필하는 「교원 주도형 교과서」로 개발한다. 2027년 1학기 시범 적용을 거쳐 2028년 3월부터 학교 수업에 적용된다."}, "485": {"intro": "2026년 유럽연합 집행위원회와 OECD가 함께 발표한 초·중등 AI 리터러시 프레임워크로, 4개 영역 19개 역량을 제시한다. 이 프레임워크는 PISA 2029에 새로 도입되는 미디어와 AI 리터러시 평가에도 활용된다."}}', true);
global $wpdb;
foreach ($N as $id => $ch) {
    $p = get_post($id); $f = get_post_meta($id, 'hnf_f', true);
    foreach ($ch as $k => $v) $f[$k] = $v;
    update_post_meta($id, 'hnf_f', $f);
    $wpdb->update($wpdb->posts, ['post_content' => hnf_tpl_html('pub-curation', $f), 'post_excerpt' => $f['intro']], ['ID' => $id]);
    clean_post_cache($id);
    echo "$id ", mb_strlen($f['intro']), "자 ", get_post($id)->post_modified, "\n";
}
