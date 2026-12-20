# HNF 큐레이션 설계 (2026-11-29 결정, 11-30 사이트 신설·첫 5편 게시, 12-18 No.6~13 게시·전체 재점검, 12-20 No.14~18 게시·예약)

연구진이 고른 자료를 한 호에 한 편씩, 짧은 소개와 「함께 나눌 질문」으로 전하는 게시판. **2026-11-30 inshnf.com/pub-curation/ 에 신설**(자료 › HNF 인사이트 다음).

- 구조·코드: 저장소 CLAUDE.md 「HNF 큐레이션 (11-30 신설)」(게시판 종류 `curation`, 글쓰기 칸, 스크립트 `_tools/curation/seed.php`(No.1~5)·`seed2.php`(No.6~13)·`fix_1218.php`(12-18 재대조 수정)·`seed3.php`(No.14~18))
- 견본 도구(옛): `_tools/curation_mock/`, 견본 자료 10편: 프로젝트 문서 「claude/HNF_큐레이션_견본자료_AI와교육.md」
- **발행 주기: 이틀 간격**(12-20 사용자). 여러 편을 한꺼번에 만들어 WordPress 예약 발행(post_status future, 09:00 KST)으로 걸어 둔다. 날짜가 정확해야 함 — 예약 뒤 `wp cron event list --hook=publish_future_post`로 확인

## 자료 고르는 기준 (12-18 사용자와 정함)
- 큐레이션은 **값어치 있는 자료를 골라 보여 주는 메뉴**. 날짜를 채우려고 하루 한 편씩 고르지 않는다
- 고르는 기준: ① 오래 남을 자료(고전급, 논의의 출발점) ② 여러 나라·기관이 따르는 국제 기준·틀 ③ 연구소 주제(2026 「인간 개념의 재정의」, 교육대학교 연구소, 우리 교육에 직접 영향)와 맞는 것
- 빼는 것: 한 나라·한 과목 실험 같은 단일 연구(예: Bastani 등 PNAS 2025, MIT 뇌파 연구, Microsoft 설문), 이미 실린 자료와 내용이 겹치는 것, 책(12-18 「책은 아닌 것 같아요」), 너무 오래되어 시의성이 떨어지는 틀(OECD Learning Compass 2030). 2021년 자료는 괜찮음
- 한 기관 자료가 몰리지 않게(12-20: UNESCO가 많다고 해 생성형 AI 지침을 뺌)
- 자료끼리 순서·흐름으로 이어질 필요는 없음
- **하나라도 틀리면 사이트 전체의 신뢰가 무너진다**(사용자, 12-18). 게시 뒤에도 링크·서지·내용을 한 번 더 점검

## 게시한 것
### No.1~5 (11-26~11-30, 하루 한 편, 글 418·420·422·424·426)
- No.1 모두를 위한 인공지능(AI) 인재양성 방안 발표 — 교육부 보도자료(2025.11.10)
- No.2 OECD Digital Education Outlook 2026 — DOI 10.1787/062a7394-en(OECD 페이지로 바로 감, 2026.1.19 발행)
- No.3 인공지능 발전과 신뢰 기반 조성 등에 관한 기본법 — 법률 제20676호(2025.1.21 제정, 2026.1.22 시행)
- No.4 대학 AI 활용 윤리 가이드라인 — 김자미(연구책임), 유길상(공동연구) (2026), 한국대학교육협의회 발행(2026.8.21)
- No.5 인공지능(AI) 교과, 교원이 주도하여 교육자료부터 인정교과서까지 만든다 — 교육부 보도자료(2026.8.27)
- 12-18 원문 재대조로 고친 것: No.1 방안 이름을 원문대로 「모두를 위한 인공지능(AI) 인재양성 방안(AI for All)」(AI로 줄였던 것), 「두 축」→ 원문의 「주요 목표」 / No.3 「기본 사항을 정한다」→ 제1조 원문 「기본적인 사항을 규정한다」 / No.4 「핵심원칙」→ 원문 띄어쓰기 「핵심 원칙」, 저자 「김자미, 유길상 등」→ 「김자미, 유길상」(연구조원은 저자 아님) / No.5 「초등 6, 중학교 2, 고등학교 8」→ 원문 「초등학교 6개, 중학교 2개, 고등학교 8개」
- No.2·3 소개 내용은 원문(OECD 요약, 법 제1·2·31조)과 맞음

### No.6~13 (12-01~12-16, 이틀 간격, 글 473~487 홀수)
- No.6 (12.01) Recommendation on the Ethics of Artificial Intelligence — UNESCO (2022 발행, 2021.11.23 채택), unesdoc pf0000381137
- No.7 (12.03) On the Dangers of Stochastic Parrots: Can Language Models Be Too Big? — Bender, Gebru 등, FAccT '21, pp. 610–623, DOI 10.1145/3442188.3445922
- No.8 (12.05) Reimagining our futures together: a new social contract for education — International Commission on the Futures of Education (2021), DOI 10.54675/ASRB4722
- No.9 (12.07) AI competency framework for teachers — Miao, Cukurova (2024), DOI 10.54675/ZJTE2084
- No.10 (12.09) AI and the future of education: disruptions, dilemmas and directions — UNESCO (2025, UNESDOC 기록의 단체 저자. 엮은이는 공식 기록에 없어 쓰지 않음), DOI 10.54675/KECK1261
- No.11 (12.11) A new direction for students in an AI world: Prosper, prepare, protect — Burns, Winthrop 등 (2026.1.14), Brookings
- No.12 (12.13) Empowering Learners for the Age of AI: An AI Literacy Framework for Primary and Secondary Education — OECD, European Union (2026.6, 보고서의 권장 인용 표기), DOI 10.1787/65cd27d4-en. 바로가기는 OECD 페이지(DOI는 Crossref 선택 화면으로 감). 19개 역량은 원문 PDF로 셈(Engage 7, Create 4, Manage 4, Shape 4)
- No.13 (12.16) ‘교육분야 인공지능 윤리원칙’ 개정안 시안 발표 — 교육부 보도자료(2026.12.16, boardSeq 108103)
- 원문 대조로 고친 것: No.6 핵심 가치는 넷(「…을 비롯한 네 가지 가치」), 정책 분야 11개(8번 교육과 연구) / No.7 「의미와 관계없이 언어 형식을 이어 붙이는」(without any reference to meaning) / No.10 필자는 사상가, 교육 지도자, 정책 결정자 21명, pedagogical dilemmas → 「교육학적 딜레마」 / No.12 끝 문장은 「이 프레임워크는 PISA 2029에 새로 도입되는 미디어와 AI 리터러시 평가에도 활용된다」(contributes to the Innovative Domain of PISA 2029. 앞서 쓴 「…영역의 평가에 기여한다」는 뜻이 모호하고 어색하다는 지적으로 고침) / No.13 「AI 없이 수행해야 할 기초학습」은 기본원칙이 아니라 **교수자 역할** 문장 / 제목은 원출처 기록 표기 그대로(No.8·10·11 소문자)
- 대표 그림: Unsplash 무료, 사람 없는 그림(지구본, 금속 활자(12-18 앵무새가 낯설어 보인다고 해 바꿈), 빈 교실 둘, 이정표, 공책, 회로 기판, 나침반)

### No.14~18 (12-18~12-26, 이틀 간격, 글 528·530·532·534·536, 12-20 작성)
- 12-20 사용자와 정함: 학생용 역량 틀(No.9와 짝)은 맨 마지막. No.14·15는 바로 게시, No.16~18은 WordPress 예약 발행
- No.14 (12.18) Council of Europe Framework Convention on Artificial Intelligence and Human Rights, Democracy and the Rule of Law — Council of Europe (2024), CETS No. 225, rm.coe.int/1680afae3c. 「인간의 존엄과 개인의 자율성」은 제3장 첫 원칙 제7조 제목
- No.15 (12.20) Artificial Intelligence Index Report 2026 — Sajadieh, Fattorini 등 (2026, 저자는 보고서 「How to Cite」. 제목은 12-20 사용자 지시로 표지·arXiv 제목에 맞춤(인용 권장 제목은 「The AI Index 2026 Annual Report」)), 9개 장 확인(아홉 번째 판), DOI 10.48550/arXiv.2606.15708, 바로가기 HAI 페이지. 교육 장(7장): 미국 고교·대학생 5명 중 4명 학업에 AI, 학교 정책은 못 따라감
- No.16 (12.22 예약) Regulation (EU) 2024/1689 … (Artificial Intelligence Act) — 2024. 6. 13., OJ L 2024/1689. 제1조 제1항(human-centric and trustworthy AI), 부속서 III 제3호(입학·학습 성과 평가 등 고위험), 제5조 제1항 (f)(교육기관 감정 추론 금지, 의료·안전 예외). 카드 제목은 개정 법령 목록만 뺌
- No.17 (12.24 예약) Recommendation of the Council on Artificial Intelligence — OECD/LEGAL/0449, 2019. 5. 22. 채택, 2024. 5. 3. 개정, 「the first intergovernmental standard on AI」, 원칙 1.1~1.5와 권고 2.1~2.5
- No.18 (12.26 예약) AI competency framework for students — Miao, Shiohira, Lao (2024, UNESDOC 기록), DOI 10.54675/JKJB9835. 4영역 12역량 3단계(UNESCO 요약문 「12 competencies across four dimensions」「Understand, Apply, and Create」), 「responsible users and co-creators of AI」. 12-20 재점검: 처음 쓴 「교사용 프레임워크와 함께 개발되었다」는 원문에서 근거 문장을 찾지 못해 뺌
- 대표 그림(Unsplash, 사람 없음): 만년필 펜촉, 입체 막대그래프, EU 깃발, 빈 회의실, 색연필. 12-20 처음 고른 No.14 정의의 여신상은 No.3과 **같은 그림**이었고, No.15 자료 분석 화면은 그림 속에 글과 관계없는 영어 글자가 읽혀 둘 다 바꿈

## 대표 그림 규칙
- Unsplash 무료(license=free), 사람이 나오면 가능하면 동양인, 아니면 사람 없는 그림(11-30)
- **이전 큐레이션에서 쓴 그림은 절대 다시 쓰지 않는다**(12-20 사용자). 고른 뒤 `images/CREDITS.txt`의 photo 번호와 대조. 비슷한 소재(정의의 여신상, 빈 교실 등)도 되도록 피함
- 그림 속에 읽히는 글자(영어 문구, 화면 수치, 상표)가 없게. 2:1(1600×800)로 받아 화면과 같은 크기로 보고 확인
- 그림을 바꿀 때는 새 파일 이름(`curation-NNb.jpg`)으로(CDN 캐시)

## 소개글 쓰는 규칙 (11-30·12-18·12-20 사용자와 정함)
- 첫머리: **「연도 + 기관이 발표한 ~로/으로,」**
  - 정부 발표는 발표 연도. 법률은 시행일로. 여러 기관이면 「~와 함께」
- 「~이다」 평서체, 150자 이내(띄어쓰기 포함)
- **원문을 열어 확인하고 쓴다. 원문 용어를 훼손하지 않는다**(사용자가 가장 중요하다고 함). 고유한 이름(방안·법·원칙 이름)은 줄이거나 띄어쓰기를 바꾸지 않음. 원문보다 강하게 쓰지 않음, 여러 개 가운데 하나만 골라 「핵심」이라 하지 않음. 확인 못 한 내용은 넣지 않음. 시안 단계 숫자는 쓰지 않음
- **사람이 쓴 문장처럼**(12-18): 「맨 앞에 두고」「목소리를 그대로 들려준다」「맞닿아 있다」「그래도 늦지 않았다며」「내다보며」 같은 비유·번역투, 「~에서 새로 평가하는 ~ 영역의 평가에 기여한다」처럼 영어를 그대로 옮겨 뜻이 흐린 문장 금지. 「~을 핵심 가치로 한다」「~을 담고 있다」「~에도 활용된다」처럼 담백하게
- **여러 편을 한꺼번에 쓸 때(12-20)**: 모든 편이 같은 틀(「~로, ~이다. ~하며, ~을 ~한다」)을 되풀이하지 않게 문장 끝을 섞는다. 번역투(「~전반에 걸친」「~의 촉진을 목적으로」「~을 위한 ~ 관리」), 「~의」 겹침(「인간 중심의 신뢰할 수 있는 인공지능의 활용 촉진」) 금지. 다 쓴 뒤 「이 글을 주고 AI가 썼냐고 물으면 뭐라고 답할지」로 점검
- **가운뎃점(·)은 원문에 있을 때만.** 나열은 쉼표
- 영어 원어 병기는 꼭 필요한 것 하나 정도

## 질문 쓰는 규칙
- **학술적 표현, 「~하는가?」 꼴**. 60자 이내. 비유(「드러나야」「들여야」「~보다 앞서 있을 때」) 쓰지 않음
- 자료의 핵심 내용을 한 걸음 더 따지는 의미 있는 물음. 조건을 앞에 두는 꼴이 자연스러움
- 여러 편의 질문 끝이 모두 「무엇인가?」가 되지 않게
- 양자택일·따옴표 강조·번역투 쓰지 않음
- 12-20 예: 「학생의 AI 사용이 학교 정책보다 앞서 있을 때 학교는 무엇부터 정해야 하는가?」(AI 문체) → 「학교의 AI 활용 정책에는 어떤 내용이 담겨야 하는가?」

## 출처(APA)·링크 규칙
- 저자: 1~2명 쉼표, 3명 이상 앞 두 명 + et al.(국내 자료는 「등」). 국내 보고서는 연구책임·공동연구만 저자(연구조원 제외)
- **공식 서지 기록에 없는 저자·엮은이는 쓰지 않음**(2차 인용에만 있는 정보 금지). 보고서에 「How to Cite」가 있으면 그 저자 순서
- 보도자료: 기관. (연도, 월 일). *제목* [보도자료]. 교육부 누리집 원문 주소(boardSeq는 목록 페이지 onclick에서)
- 보고서: 저자. (연도). *제목*. 발행처. URL — 저자와 발행처가 같으면 발행처 생략
- 학회 논문: 저자. (연도). 제목. In *학회 논문집* (pp. ). 발행처. DOI
- 법령: 법령 이름, 법률 제○호 (연도). 국가법령정보센터 제정판 주소. EU 규정은 「Regulation (EU) 번호 of … (약칭). (연도). *Official Journal of the European Union*, L, 번호. ELI 주소」
- 조약: 기관. (연도). *제목* (CETS No. ○). 공식 PDF 주소
- 권고처럼 채택 연도와 발행 연도가 다르면 출처는 발행 연도, 소개글은 채택 연도
- 바로가기 주소는 **실제 브라우저로 열어** 제목 확인(UNESCO·ACM·OECD는 curl에 403). DOI가 선택 화면으로 가면 기관 페이지 주소로
- 교육부 첨부(hwpx·pdf)는 랩탑 device_bash curl로 내려받아 본문 대조(교육부 누리집은 가끔 curl에 「유효하지 않은 요청」 → 브라우저로)
- 게시 뒤 라이브 카드 글자를 DB 원문과 그대로 비교(제목·소개·질문·출처·키워드), 고치기 전 표현이 남지 않았는지도 확인

## 화면 (11-29 결정대로 구현)
- 종류 5가지(띠 색): 논문 PAPER #0c2e86 · 책 BOOK #2f6b4a · 기사 NEWS #8a3b3b · 보도자료 PRESS #2f5f7a · 정책·보고서 POLICY #a07a22
- 카드: 대표 그림 2:1 + 반투명 진회색 상자(호수·날짜·제목 두 줄 고정) → 소개 → Q 질문 → 키워드 → 출처 + 「자료 바로가기 ↗」
- 컴퓨터 첫 쪽 7편(최신 호 크게 + 3×2), 다음 쪽 9편. 휴대폰: 최신 호 큰 카드, 지난 호 짧은 줄(누르면 펼침)

## 아직 정할 것
- 영문 사이트 게재 여부(HNF Curation)
