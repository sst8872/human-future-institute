# 인류와미래연구소 홈페이지 — Claude 작업 안내

## 🖥️ 컴퓨터 구별 (작업 전에 get_device_info의 deviceName으로 확인)
| 장치 이름 | 컴퓨터 | 작업 폴더 | 할 수 있는 일 |
|---|---|---|---|
| `book-o7dkh035u2` | **랩탑** | `D:\인간과 미래 연구소` | 전부: 테마 디자인·게시물 수정, git commit·push·pull, **SSH 배포**(2026-11-21 18시 사용자 허용) |
| (PC에서 연결할 때 적기) | **PC** | `D:\사이트\사이트 판매\인간과 미래 연구소` | 전부(위와 같음) |

- **랩탑에서도 SSH로 직접 배포한다**(2026-11-21 18시 사용자가 허용, 이전의 「랩탑은 서버 접속 금지」 규칙은 폐기)
  - SSH는 클라우드 작업공간(`Bash`)에서는 막혀 있음 → **device_bash(랩탑 Linux VM)**에서 실행. 랩탑 폴더는 device_bash에서 `$HOME/mnt/인간과 미래 연구소`
  - 열쇠: `_tools/wp/.ssh/inshnf_laptop`(개인 열쇠)·`.pub`, 서버 주소: `_tools/wp/.deploy` — 둘 다 .gitignore에 있어 git에 안 올라감. 공개 열쇠는 hPanel → 고급 → SSH 액세스에 「claude-laptop」으로 등록
  - 마운트 폴더는 권한을 600으로 못 맞추므로 배포 때 열쇠를 `$HOME/k`로 복사해 `chmod 600` 후 사용:
    ```
    cd "$HOME/mnt/인간과 미래 연구소" && git pull --ff-only
    install -m600 _tools/wp/.ssh/inshnf_laptop $HOME/k && bash _tools/wp/deploy_wp.sh $HOME/k
    ```
  - 랩탑 폴더에서 git을 쓰려면 세션마다 device_request_delete_permission으로 삭제 권한을 받아야 함(안 받으면 .git에 잠금 파일이 남음)
- **고친 뒤 확인 질문 없이 바로 inshnf.com에 반영한다**(2026-11-21 18:41 사용자 지시: 「진행이라고 말하지 않아도 그냥 진행」). 반영 뒤 inshnf.com을 1440·1100·iPhone 13으로 확인
- SSH가 안 될 때의 대안: Chrome(Claude in Chrome) 관리 화면 → 외모 → 테마 파일 편집기(작은 수정) 또는 `build_wp.py`로 만든 `inshnf.zip`을 테마 업로드 → 「현재 테마를 업로드한 것으로 교체」
- WordPress 로그인은 사용자가 직접 한다(비밀번호를 읽거나 입력하지 않음)
- 랩탑 Chrome은 프로필이 둘이라 Claude 확장이 두 개(「Browser 1」「Browser 2」)로 잡힌다. **inshnf.com에 로그인된 쪽은 Browser 2**(2026-11-21 확인). 관리 화면이 로그인 화면(`reauth=1`)으로 튕기면 사용자에게 다시 로그인을 부탁하기 전에 `list_connected_browsers`로 다른 프로필을 쓰고 있지 않은지부터 확인

## 세션 시작 때
1. `add_repo(sst8872/human-future-institute, push)` → 클라우드에 clone해서 고치고 Claude가 직접 push
2. 랩탑 폴더 연결(device_request_folder_access) → 삭제 권한 → `git pull --ff-only`
3. 프로젝트 문서 **「claude/inshnf_WordPress_이전.md」**의 「0. 인수인계」를 읽고 이어서 작업

## 참여 신청 (11-21)
- 화면 `event-apply.html`(WP 페이지 slug `event-apply`, ID 164) → `admin-post.php?action=hnf_apply`. 처리 `_tools/wp/theme/inc/apply.php`: 글 종류 `hnf_apply`(비공개) meta `hnf_a`, 같은 행사·같은 이메일 중복 막기, 관리자 이메일 알림, 관리 화면 「연구소 관리 → 참여·집필 신청」(신청 종류별 탭·건수, 처음엔 최근 신청이 들어온 탭, 목록·CSV·삭제)
- 새 행사 신청을 열려면 `hnf_apply_events()`에 키 추가 + 신청 화면 `<input name="event">` 값
- 인사이트 집필 신청(11-22): 화면 `insight-apply.html`(WP 페이지 ID 327), event 키 `insight-writer`, 칸은 `hnf_apply_fields('insight-writer')`(제목·개요 포함, 개요는 여러 줄 600자). 안내 공지는 공지사항 › 일반 글 ID 328(작성 연구개발부)
- 글 본문에 한 줄로 `[단추 글자 | 주소]`를 쓰면 가운데 단추가 된다(write.php `HNF_BTN_RE`)

## 기본 규칙
- 사이트: https://inshnf.com (WordPress, 테마 `inshnf`) · 옛 사이트 https://sst8872.github.io/human-future-institute/
- 디자인 원본은 이 저장소의 HTML·CSS·JS. WordPress 테마는 `_tools/wp/build_wp.py`로 만들고 `bash _tools/wp/deploy_wp.sh <SSH 열쇠>`로 올림
- 글꼴은 고딕 Pretendard만(명조 금지). 로고 그림은 원본 그대로
- 고친 뒤 Playwright로 1440·1100·iPhone 13 확인(가로 넘침 0, 모바일 메뉴 실제 탭)
- 커밋 메시지는 한국어로, 무엇을 고쳤는지
- 비밀번호는 Claude가 읽거나 입력하지 않음
- 소스 주석에 다른 기관 사이트 이름(벤치마킹 대상)을 쓰지 않음 — 공개 소스라 베꼈다는 오해를 살 수 있음(11-22 정리)
- 용어: 학술 행사·인간 개념·미래 교육·관련 기관(띄어 씀). 규정 본문과 해시태그는 예외. 시리즈 이름 「HNF 보고서」(12-29 「HNF 연구보고서」에서 바꿈)「HNF 정책제언」은 고유명사

## 영문 소개 사이트 (11-22)
- 주소 inshnf.com/en/ (WP 부모 페이지 `en` ID 338, 하위 greeting·vision·strategy·people·research·projects·contact = 339~345)
- 원본 글은 `_tools/en/make_en.py` → 실행하면 `en*.html` 생성 → 평소처럼 build·배포. `page.php`가 하위 페이지를 `부모-자식` 틀(en-greeting.php)로 그림
- 국문 머리글 사이트맵 옆 KOR|ENG(모든 컴퓨터 폭), 휴대폰 전체 메뉴 머리의 ENG(컴퓨터 화면은 감춤), 바닥글 English. 게시판(공지·소식)은 국문만
- 이름 로마자·직위·소속 영문, 연구 과제 영문 제목은 연구소 확인 필요
- 11-22 추가: 영문 Organization(/en/organization/)·Members' Research(/en/results/). Members' Research는 「구성원 연구 성과」 게시판 글을 그대로 가져와 영문 칸(영문 제목·영문 저자·영문 게재지, 글쓰기 화면에 있음)을 보여 줌(`inc/en.php` `hnf_en_results`). 새 글을 올릴 때 영문 칸을 채우면 영문 사이트에도 나옴
- 발전전략 표는 영문만 휴대폰에서 칸을 위아래로 쌓음(`.en-matrix`)
- 11-23 영문 Insight: /en/insight/(WP 페이지 ID 366, 부모 en) 목록, /en/insight/<글 번호>/ 글 보기(`inc/en.php` `hnf_en_insight`, 재작성 규칙 → 바꾸면 `wp rewrite flush`). 국문 인사이트 글의 영문 칸(title_en·author_en·summary_en·quote_en·thumb_en·body_en·refs_en·tags_en, 글쓰기 화면 아래쪽)에 영문 제목·본문이 있으면 나옴. 1·2호 번역 완료(영문 표지 371·369, 영문 그림 368·370은 `hnf_dpr`=2)
- 도표 그림은 폭 640×2배로 만들고 첨부 meta `hnf_dpr`=2 → 화면에서 640으로 보여 그림 속 글자가 본문(15px)과 비슷해짐
- 한국인 이름을 영문으로 옮길 때 하이픈(-)을 쓰지 않음: 이름은 붙여 쓰고(Heojeong Yoon), 참고 문헌 이니셜도 C.W.처럼 하이픈 없이(Cho, C.W.) — 11-23 사용자 지시

## 구성원 연구 성과 그림 (12-20)
- 글 180(초등 예비교사의 과학수업 시연…) 그림을 `res-noticing3.jpg`(ChatGPT, 대학생 예비교사가 과학 수업 시연)로 바꿈(첨부 550, 스크립트 `_tools/results/noticing_img_1220.php`). 예비교사는 대학생이므로 젊은 사람으로(사용자 지시)
- 연구 성과 그림에는 「AI 생성 이미지」 표시를 넣지 않는다(12-20 사용자 지시, 인사이트 표지는 넣음)

## 첫 화면 소식 띠 (11-23)
- 첫 화면 사진 글은 왼쪽 아래(`.visual.hv-ed`, css/identity.css 끝), 사진 아래 띠 3칸 `inc/strip.php` `hnf_home_strip()`(index.html `<!--HNF:home-strip-->` 자리)
- 자동: 인사이트 최신 2편 + 공지사항 › 학술 행사(news-notice-2) 최신 1건(모자라면 공지·소식). 관리 화면 「연구소 관리 → 첫 화면 소식 띠」에서 칸마다 글·머리 글자·아래 글자 선택(option `hnf_strip`), 고른 글이 없어지면 그 칸은 자동
- 휴대폰은 띠를 옆으로 넘겨 봄. 첫 화면 맨 위에서는 「맨 위로」 단추 감춤(body.hv-top). 영문 첫 화면(en.html)은 그대로

## 이름 변경 (11-23)
- 연구소 이름 「인류와미래연구소」, 영문 「Institute for Humanity & Future」(HNF·로고 그림·도메인 inshnf.com 유지). 학술 주제도 「인류와 미래」(Humanity & Future)로 바꿈(11-23). 제1차 주간 포럼 제목도 「인류와 미래 담론에 대한 연구소의 역할」로 바꿈(포스터·신청 화면 포함)
- 로고 글자 그림은 `_tools/make_logo_horizontal.py`·`make_logo_vertical.py`(Pretendard: `npm pack pretendard` → /tmp/pt)로 SVG를 만들고 Playwright로 PNG. 포스터는 `_tools/poster/forum-01/poster_blue.html`
- DB는 `wp search-replace`로 바꿈(바꾸기 전 해당 행은 서버 `~/hnf_setup/before_rename.json`에 보관). `wp db export`는 서버에서 막혀 있음
- 랩탑·PC 작업 폴더 이름(「인간과 미래 연구소」)은 경로라서 그대로
- **파일을 같은 이름으로 덮어쓰면 사이트 앞단 캐시(CDN)가 예전 파일을 계속 내보낼 수 있다**(11-23 양식 한글 파일에서 확인). 첨부 파일·그림을 바꿀 때는 새 이름(예: `-v2`)으로 올리고 첨부 정보·본문 주소를 바꾼다(또는 사용자에게 hPanel → CDN → Flush cache 부탁)

## 11-23 확정 문구 (국문 / 영문)
- 비전: 기술 변혁의 시대, 인류의 내일을 묻는 미래 담론 선도 / Leading future discourse that asks what tomorrow holds for humanity in an era of technological transformation
- 설립 목적 01: 기술이 인류의 능력과 삶의 경계를 바꾸는 시대에… / reshaping the capabilities of humanity and the boundaries of our lives · 02: …인류가 자연과 더불어 지속할 수 있는 미래를 위해… / toward a future in which humanity can live sustainably with nature
- 인사말 제목·첫 화면 05(OUR BELIEF): 기술의 속도보다 방향을 묻습니다 / We ask about the direction of technology, not just its speed. 첫 화면 03: 2026 THEME 「인공지능 등 신기술과 / 인간 개념의 재정의」
- 「인간」(본성·존엄·가치)과 「인류」(사람 전체의 삶·능력·미래·자연과의 공존)를 구분해 씀. 「인간 중심의 미래 담론」 「인간의 가치를 중심에 둔」은 쓰지 않음
- 학술 주제 2029 「인류와 기계의 공존」(Coexistence of Humanity and Machines), 2031 「인류의 삶과 생태 공동체의 과제」(The Life of Humanity and the Challenges of the Ecological Community)
- 인사이트 1호 핵심 문구: 앞으로는 인류가 무엇을 할 수 있는가보다 무엇을 소중히 여기고 어떻게 더불어 살아가는가를 함께 따져 보아야 합니다
- 휴대폰에서 <br>이 감춰지는 곳(.c-lead·.grt-lead·.v-banner strong·.clm-title)은 <br> 앞에 띄어쓰기
- **문구·이름을 바꾼 뒤 점검 범위(11-23 로그인 화면 옛 로고를 놓친 뒤 정함)**: ① 공개 페이지 전부를 캐시 피하는 주소와 **일반 주소** 둘 다 ② 로그인 화면(wp-login.php)·404·검색·/feed/·/wp-sitemap.xml ③ CSS가 불러오는 그림(`url(...)`)·테마 images 전체 OCR(tesseract kor+eng) ④ 같은 이름으로 덮어쓴 파일이 어디서 쓰이는지(쓰이면 새 이름으로) ⑤ 첨부 파일 글자(hwp·docx·pdf) ⑥ DB 전체 검색(`wp db search`, 수정 이력 revision은 공개 안 됨)

## 한글 문서 만들기 (11-23)
- **python-hwpx로 그림을 넣으면 한글에서 잘려 보인다**: 한글은 `hp:imgClip`(그리고 imgDim)을 **픽셀×75** 단위로 읽는데 python-hwpx는 HWPUNIT(표시 크기)로 쓴다 → 그림 왼쪽 위 일부만 보임. PNG에 DPI를 넣는 것(`png_for_hwp`)으로는 안 고쳐졌다. 고치려면 imgClip right·bottom을 그림 픽셀 폭·높이×75로 바꾸고 imgDim을 지운다(아직 `make_hwp.py`에 넣지 않음)
- 지금 확실한 길: docx(docx-js)로 만들기 → 랩탑 한글(호워드 hword.exe가 docx를 연다) → 「한글 문서(*.hwp)」로 저장 → 한글 2020(hwp.exe)에서 열어 「한글 표준 문서(*.hwpx)」로 저장 → 필요하면 hwpx XML 보정(`_tools/docs/fix_committee_hwpx.py`: 표 뒤 빈 줄은 표를 「글자처럼 취급」, 줄 배치 `linesegarray`는 지워 한글이 다시 계산)
- computer use: 한글 2020·호워드 허락됨(full). 파일 대화 상자는 「파일 이름」 칸에만 입력 가능(전체 경로를 쳐도 됨). 쪽 수는 상태 표시줄 「1/2쪽」, 전체 쪽 보기는 오른쪽 아래 배율 막대를 끌어서. 끝나면 computer_release_lock
- 사용자에게는 **hwpx 하나만** 보낸다(두 파일 보내지 말 것)
- 공문 글꼴: 함초롬돋움(한글 기본, 무료)

## HNF 시리즈 이름 (11-29)
- 연구소가 펴내는 시리즈는 이름 앞에 HNF를 붙임: 「HNF 인사이트」(영문 HNF Insight), 「HNF 연구보고서」(붙여 씀, 장평 100% — 1050px 컴퓨터 메뉴에서도 한 줄. 장평을 줄이는 안은 사용자와 비교 뒤 쓰지 않기로 함). 다음에 만들 「HNF 큐레이션」도 같은 방식(견본만 만듦, 게시판은 아직)
- 메뉴·경로 막대·페이지 큰 제목에서는 `<span class="hnf-s">HNF</span>&nbsp;인사이트`(작은 금색 HNF, css/identity.css `.hnf-s`). 본문 문장·글 꼬리표·`<title>`은 보통 글자 「HNF 인사이트」
- 영문 첫 화면 링크 상자(.en-links)는 span이 설명 줄로 바뀌므로 보통 글자 `HNF&nbsp;Insight`
- DB: 분류 19 이름, 페이지 22·327·366 제목, 공지 328 바꿈. 규정 조문 속 「인사이트」와 지난 회의 기록(글 238)은 그대로 둠
- build_wp.py는 게시판 제목(h3) 안의 태그를 지우고 읽음

## 제1차 주간 포럼·개소일 (11-30 확정)
- 개소일 2026. 11. 30.(월). 제1차 주간 포럼도 같은 날 19:00~20:00, 온라인(Zoom)
- 주최 춘천교육대학교 초등교육연구원 / 주관 인류와미래연구소 (포럼·신청 페이지, 공지 142, 소식 241, 포스터)
- 포스터 v8(`images/Weekly_Forum_No1_Poster*.jpg`, `files/Weekly_Forum_No1_Poster.pdf`, 11-30 사용자 지시): 아래는 진한 바탕 그대로, 주최 = 춘천교육대학교 로고를 **흰색으로**(`cnue_signature_white.png`, 원본 알파를 흰색으로 채움) + 흰 글자 「초등교육연구원」, 주관 = 연구소 흰 로고(logo_w.svg). 연구소 로고가 아래에 있으므로 **왼쪽 위 연구소 로고는 뺌**(오른쪽 위 WEEKLY FORUM No.1만)
- **주최 로고는 초등교육연구원 누리집(https://lab.cnue.ac.kr/lab/index.do) 머리의 로고를 쓴다**(11-30 사용자 지시: 「춘천교육대학교」 아래 영문이 딱 맞게 들어간 로고, `_tools/poster/forum-01/cnue_signature.png`, 243×62). 그 사이트처럼 로고 옆에 「초등교육연구원」을 적는다. v5에 쓴 교표만 떼어 낸 그림(cnue_symbol.png)은 쓰지 않음
- 로고 원본이 작아(243×62) 원래 크기로만 쓴다. 큰 인쇄물에는 대학 홍보 부서에 고해상도 파일 요청

## HNF 큐레이션 (11-30 신설)
- 메뉴: 자료 › HNF 인사이트 다음(`pub-curation.html`, WP 페이지 417, 분류 `pub-curation`, 하위 -1 논문·-2 책·-3 기사·-4 보도자료·-5 정책·보고서)
- 게시판 종류 `curation`(`inc/boards.php` `hnf_curation`·`hnf_cu_card`): 첫 쪽 7편(최신 호 크게 + 6), 다음 쪽 9편, 휴대폰은 지난 호 짧은 줄(누르면 펼침). 글 보기 없이 카드에서 「자료 바로가기 ↗」. CSS는 css/identity.css 끝 `.cu-*`
- 글쓰기 칸(`hnf_fields('pub-curation')`): 호수·대표 그림(2:1)·소개(150자)·질문(60자)·키워드·출처(APA, `*기울임*`)·자료 바로가기 주소. 제목 = 원출처 제목 그대로
- 첫 5편(No.1~5, 11-26~11-30, 글 418·420·422·424·426): `_tools/curation/seed.php`(다시 돌리면 같은 호수 글을 고쳐 씀), 그림 `_tools/curation/img/`(Unsplash, images/CREDITS.txt)
- No.6~13(12-01~12-16 이틀 간격, 글 473·475·477·479·481·483·485·487, 그림 474~488 짝수): `_tools/curation/seed2.php`. 고른 기준(12-18 사용자와 정함): 하루 한 편 채우기가 아니라 **값어치 있는 자료만**(오래 남을 자료·국제 기준·연구소 주제와 맞는 것), 책은 넣지 않음, 단일 실험 논문처럼 의미가 약한 것은 뺌. 12-18 재점검: No.7 그림은 앵무새가 낯설어 보인다고 해 금속 활자(curation-07b)로, 제목은 원출처 기록 표기 그대로(No.8·10·11 소문자), No.10 저자는 UNESCO 기록대로 단체 저자 UNESCO(엮은이 표기 없음), No.12 바로가기는 DOI가 Crossref 선택 화면으로 가서 OECD 페이지 주소로(출처의 DOI는 그대로). 링크는 curl이 아니라 실제 브라우저로 열어 확인(UNESCO·ACM은 curl에 403). 12-18 소개글 끝맺음을 「~하고 있다」 등 자연스러운 문장으로 다듬음(`fix_1218b.php`, 소개글 최신본). **`wp eval-file ~/hnf_setup/파일.php`가 아무 출력 없이 실행되지 않은 일이 있음 → `wp eval-file - < 파일`로 돌리고 DB 값을 다시 읽어 확인** 소개글은 원문 대조로 용어를 원문 그대로(예: 핵심 가치 넷 가운데 하나만 쓰지 않기, 「기여한다」를 「기초 자료」로 키우지 않기)
- No.14~18(12-20 작성, 글 528·530·532·534·536, 그림 529~537 홀수): `_tools/curation/seed3.php`. 유럽평의회 AI 협약(12-18)·AI Index 2026(12-20)은 바로 게시, EU 인공지능법(12-22)·OECD AI 권고(12-24)·UNESCO 학생 AI 역량 프레임워크(12-26)는 **WordPress 예약 발행**(post_status future, 시각은 들쑥날쑥하게 — 12-20 사용자 지시: 18일 10:42, 20일 08:51, 22일 09:17, 24일 11:06, 26일 08:34, `wp cron event list --hook=publish_future_post`로 확인). 사용자 지시: 이틀 간격, 날짜가 정확해야 함, UNESCO 자료가 많아 생성형 AI 지침은 뺌, 학생용 프레임워크는 마지막에. 대표 그림은 **이미 쓴 그림과 겹치지 않게(CREDITS.txt의 photo 번호로 확인), 그림 속에 읽히는 글자가 없게**(12-20 No.14가 No.3과 같은 정의의 여신상, No.15 그림에 관계없는 영어 글자 → 바꿈). 소개·질문은 「AI가 쓴 글 같지 않게」 다시 다듬음(같은 틀 되풀이·번역투·「~의」 겹침·「~앞서 있을 때 무엇부터」 같은 꼴 금지)
- No.19~23(12-29 작성, 글 565·567·569·571·573, 그림 566~574 짝수): `_tools/curation/seed4.php`, No.19는 12-29 09:37로 바로 게시, 나머지는 예약 발행(12-31 10:48, 1-2 08:27, 1-4 11:36, 1-6 09:12 — 오전, 시각은 매번 다르게). 대한민국 인공지능 윤리원칙(2026.8.21)·Jobin 등 AI 윤리 지침 분석(2019)·Kasneci 등 ChatGPT for good?(2023)·WEF Future of Jobs 2025·International AI Safety Report 2026. 사용자가 짚은 AI 문체: 「~으로 모이지만, ~는 크게 다르다」 같은 맞세움, 「두 번째 판이다」, 필자·위원장 같은 꼭 필요 없는 정보, 「~의 위임으로 작성되었다」「~요청으로 만들어지기 시작한」
- **대표 그림: 사람이 나오면 가능하면 동양인, 그렇지 않으면 차라리 사람 없는 그림**(11-30 사용자 지시)
- **이전 큐레이션에서 쓴 그림은 절대 다시 쓰지 않는다**(12-20 사용자 지시). 새 그림을 고르면 `images/CREDITS.txt`의 photo 번호와 대조하고, 비슷한 소재(정의의 여신상 등)도 피한다. 그림 속에 읽히는 글자가 없는지도 확인
- 소개·질문 쓰는 규칙은 프로젝트 문서 「claude/HNF_큐레이션_설계.md」. APA: 저자와 발행처가 같으면 발행처 생략(OECD), 보도자료는 교육부 누리집 원문 주소, 법령은 국가법령정보센터 제정판 주소

## 제2차 주간 포럼 (11-30 게시)
- 「기술이 묻는 본질적 질문」 2026. 12. 8.(화) 19:00~20:00, 온라인(Zoom 850 8785 6709, 암호는 주소에 포함), 발제 박은미(기획운영부장), 주최·주관은 1차와 같음. 주제는 HNF 연구보고서 [2026-1호] Ⅱ장(Q1~Q4)
- 공지 글 435(학술 행사, 맨 위 고정 — 1차 공지 142는 고정 풂), 포스터 그림 436·PDF 437. 스크립트 `_tools/forum/forum02_notice.php`
- 포스터 `_tools/poster/forum-02/poster.html`(짙은 청록, 배경 `bg_gpt.jpg`는 ChatGPT로 그림), 파일 `images/Weekly_Forum_No2_Poster*.jpg`·`files/Weekly_Forum_No2_Poster.pdf`
- 주간 포럼 페이지(event-forum.html)는 다음 포럼 상자를 2차로, 「지난 주간 포럼」 표에 1차. 참여 신청(event-apply.html, 페이지 164)은 event `forum-02`(apply.php). 첫 화면 행사안내 배너 `images/event02_forum.jpg`
- **다음 포럼도 같은 순서**: 포스터 → 공지 글(고정 바꾸기) → event-forum 다음 상자·지난 표 → event-apply 제목·일시·발제·event 키 + apply.php 키 + 페이지 164 제목 → index 행사안내 배너

## 제3차 주간 포럼 (12-08 게시)
- 「사회를 읽는 본질적 질문」(보고서 Ⅲ장) 2026. 12. 15.(화) 17:30~18:30, Zoom 859 3190 4705, 발제 **방담이(연구개발부장)** — 12-08 김지영에서 바뀜. 공지 글 442(고정, 2차 435 고정 풂), 포스터는 발제자를 고쳐 새 이름 `Weekly_Forum_No3_Poster_1215.*`로 다시 올림, 스크립트 `_tools/forum/forum03_notice.php`
- 포스터 `_tools/poster/forum-03/poster.html`(짙은 자주, 배경 `bg_gpt.jpg` ChatGPT). 참여 신청 event `forum-03`, 첫 화면 배너 `images/event03_forum.jpg`, 지난 포럼 표에 2차(관점 「기술」)
- 공지 「주요 내용」은 질문 문장을 그대로 쓰지 않고 넓은 주제를 **명사형**으로(사용자 지시, 「~하기」 금지)
- **ChatGPT 그림 가져오기**: 이 크롬 프로필은 내려받기가 막혀 있음 → 그림을 탭에 원래 크기로 띄우고(`document.documentElement.innerHTML`로 img만, overflow hidden, 마우스는 hover로 그림 밖) 위·아래(margin-top -468px) 두 번 화면을 찍어(save_to_disk, scale 1) 이어 붙임. Zoom이 켜져 있으면 컴퓨터 화면 제어(Zoom 창을 감춤)는 쓰지 않음

## 「주간 포럼」 → 「포럼」 (12-08 사용자 지시)
- 사이트 전체에서 「주간 포럼」을 「포럼」으로(메뉴·페이지 제목·공지·신청·첫 화면·해시태그 #포럼·관리 화면). 포스터 글자도 「제N차 포럼」「FORUM No.N」, 파일 이름 `Forum_NoN_Poster.jpg/_s.jpg/.pdf`(옛 Weekly_Forum_* 은 지움)
- 포럼 페이지 설명은 「매주 한 가지 물음으로」 → 「여러 물음으로 나누어 차례로」
- DB는 `_tools/forum/rename_forum.php`(바꾸기 전 행은 서버 `~/hnf_setup/before_forum_rename.json`). 공지 글 주소(슬러그)도 새 제목으로, 옛 주소는 WordPress가 넘겨 줌
- 아래 기록 속 「주간 포럼」「Weekly_Forum」은 그때 이름이라 그대로 둠

## 포럼 영문 회차 표기 1st·2nd·3rd (12-18 사용자 지시)
- 영문 표기만 서수로: 포스터 꼭대기 「1st FORUM」(회차 글자만 금색), 포럼 페이지 날짜 상자 「3rd FORUM」. 한글 「제N차 포럼」은 그대로
- 포스터 파일 이름 `1st_Forum_Poster.jpg/_s.jpg/.pdf`(2nd, 3rd 같음), 첨부 제목 「1st Forum Poster」. 스크립트 `_tools/forum/ordinal_posters.php`
- 다음 포럼부터: 4th, 5th … (11th·12th·13th, 21st·22nd·23rd 주의)

## 제1차 학제 간 연구자 간담회 (12-19 게시)
- 2026. 12. 29.(화) 17:00~19:00, Zoom 863 7414 2817, 사회 김지영(미래혁신부장). HNF 연구보고서 [2026-1호] 본질적 질문 12개(초안)에 대한 분야별 연구자 의견 청취. 주최·주관은 포럼과 같음
- 공지 글 509(학술 행사, 12-19 사용자 지시로 맨 위 고정 — 고정 글은 option sticky_posts 순서대로 보임(boards.php orderby post__in), 순서 468·509·328·141·140 — 4차 포럼 바로 아래. 12-29 4차 포럼이 끝나 고정 풂 → 509·328·141·140. 일반 분류 고정 글은 금색 「상시」 표시, 학술 행사는 남색 「공지」), 스크립트 `_tools/meeting/meeting01_notice.php`. 참여 신청은 따로 페이지 `meeting-apply.html`(WP 페이지 slug meeting-apply), event 키 `meeting-01`. 간담회 페이지(event-meeting) 카드에 신청·안내 글 단추 → 끝난 뒤(1-1) 「종료」(badge gray, data-cat close)로 바꾸고 단추는 「안내 글」(509) + 「관련 소식」(연구소 소식 글 580). 12-30 고정 풂 → sticky 554·328·141·140
- 포스터 `_tools/poster/meeting-01/poster.html`: 포럼(어두운 그림)과 다른 상아색 종이 바탕(ChatGPT `bg_gpt.jpg`) + 금색 이중 테두리 + 큰 숫자 12 줄. 처음 만든 Q1~Q12 칸 도표는 촌스럽다고 해 뺌. 파일 `1st_Meeting_Poster_v5.*`(12-19 소개는 「…이 초안에 대한 의견을 듣고자 합니다.」로 끝냄 — 사용자 지시)

## 제4차 포럼 (12-18 게시)
- 「교육을 위한 본질적 질문」(보고서 Ⅳ장) 2026. 12. 22.(화) 17:30~18:30, Zoom 846 0117 3104, 발제 **임수민(전남대학교 창의융합학부, 원소속으로 표기)** — 12-19 윤회정에서 바뀜(포스터 새 이름 `4th_Forum_Poster_v3.*`). 공지 글 468(고정, 3차 442 고정 풂), 포스터 그림 469·PDF 470, 스크립트 `_tools/forum/forum04_notice.php`
- 포스터 `_tools/poster/forum-04/poster.html`(짙은 숲빛 초록, 배경 `bg_gpt.jpg` ChatGPT: 펼친 책에서 자라나는 빛의 가지). 파일 `4th_Forum_Poster.*`. 참여 신청 event `forum-04`, 첫 화면 배너 `images/event04_forum.jpg`, 지난 포럼 표에 3차(관점 「인문과 사회」)
- 공지 468의 등록일·수정일은 사용자 지시로 2026-12-16 09:00, 1·2·3차 공지(142·435·442)와 신청 페이지 164의 수정 시각도 같은 때로 맞춤(공지 목록 「최종 수정일」 2026.12.16)
- 공지 맨 위 고정(12-18 사용자 지시, 12-19 다가오는 학술 행사도 고정): 다가오는 학술 행사 공지(간담회 509·포럼 468) + 상시 안내 3건(인사이트 집필진 328·업무협약 제안 141·연계 사업 제안 140). 신설 안내(160)는 고정 풂. option `sticky_posts`. 다음 포럼 때는 포럼 공지만 새 글로 바꿈
- 배포 스크립트(rsync -e ssh)가 랩탑의 새 안전장치에 막힘 → 사용자 승인 뒤 `CLAUDE_ALLOW_CODE=1 bash _tools/wp/deploy_wp.sh $HOME/k`(12-18 승인)

## HNF 인사이트 3호·격주 발행 (12-18)
- 3호 「스스로 생각하며 느리게 학습한다는 것」(12-19 「AI 시대,」 뺌 — 2호와 앞부분이 같아서, 영문도 「in the Age of AI」 뺌) 필자 방담이(연구개발부장, 가톨릭대학교 학부대학 교수), 글 498, 그림 499(`_tools/insight/insight03-cover.png`, ChatGPT 인상주의 유화풍 겨울 도서관 — 화가 이름·명화 소재를 넣으면 ChatGPT가 거절하므로 「impressionist oil painting」 화풍만 적음, 꽃병은 사용자 지시로 뺌). 스크립트 `_tools/insight/insight03.php`(meta `hnf_ins_no`=3), 원고·문체 규칙 `_tools/insight/insight03_draft.md`
- **3호 날짜는 우선 2026-12-18 21:00, 사용자가 나중에 바꾸기로 함.** 2호(354) 날짜는 2026-12-14 09:00(수정 시각도)
- 인사이트는 **격주 발행**(사용자 지시): pub-insight 머리 문구 「격주로 발행되며」, 첫 화면 영문 「HNF Biweekly Insight」, 예시 공지 「HNF 인사이트 필진 모집」
- 3호 영문판(12-18): `_tools/insight/insight03_en.py`→`insight03_en.php`, 영문 표지 그림 500(`insight03-cover-en.png`, 「AI-generated image」). 참고 문헌 유길상은 DBpia·한국정보기술학회 기록대로 「Yoo, G.S.」, 김자미는 고려대 기록 「Kim, J.M.」
- 영문 Insight 글(/en/insight/<번호>/) 링크 미리보기: `hnf_og()`가 title_en·summary_en·thumb_en 그림·en_US로(12-18). 1·2호 영문 번역 다듬기 `_tools/en/en_fix_1218.php`(DB 문장만 바꿈)
- 원고는 사용자가 「AI가 쓴 글 같다」를 여러 번 짚어 고침 — 다음 호도 `insight03_draft.md` 끝의 문체 규칙을 따른다

## 「HNF 연구보고서」 → 「HNF 보고서」 (12-29 사용자 지시)
- 메뉴·경로 막대·페이지 제목은 `<span class="hnf-s">HNF</span>&nbsp;보고서`, `<title>`은 「HNF 보고서」. 1호 이름은 「[HNF 보고서 1호] 2027 연차계획서」(한글 파일 표지·쪽 머리글도 같음, 영문 표지 2027 Annual Plan)
- 해시태그 #연구보고서, 지난 포스터 그림 속 글자는 그대로 둠
- 1호 한글 파일(12-29 _1229_4): 발간사·Ⅰ 서론(1~3)·Ⅱ~Ⅳ(질문마다 한 쪽: 배경 및 필요성 / 개요 및 주요 쟁점)·Ⅴ 2027년 추진 계획(계획서라 결론·제언 없음)·참고문헌(APA 39편)·부록 포럼 주제 배치표. 본문 11pt 줄 간격 170%, 소제목 위 간격 넓게, 질문 번호 뒤 탭 금지(보통 띄어쓰기), 목차 쪽 번호는 쪽 배치 계산으로 채움(한글에서 확인 필요). 원고·스크립트 `_tools/docs/report01/`(cover.py → build2.py, sim.py로 쪽 높이 계산). 파일 이름은 뒤에 `_날짜_번호`
- **하위 질문 기준(12-29 사용자 지시)**: 질문마다 가·나 두 개, 둘에 답하면 큰 질문에 답이 되도록(내포·외연, 기준·적용, 기제·대응처럼 이어지게). 포럼에서 학자·교육자·전문가가 발표할 수 있게 학술 논쟁에 근거한 구체적 물음 + 근거 문헌 + 「주요 발표 분야」. 비전문가적 전제(예: 실험이 없으면 과학 지식이 아니다) 금지, 학술 문체. 2027년 포럼: 매달 둘째·넷째 화요일, 제5차(1.12) ~ 제28차(12.28), Q1→1월 … Q12→12월

## 제5차 포럼 (12-29 게시) · 2027년 키워드 포럼 첫 회
- 「AI 시대, 앎의 주체는 누구인가」 2027. 1. 12.(화) 17:00~18:00, Zoom 865 3891 5162(암호는 주소에 포함), 발제 나지연(춘천교육대학교 과학교육과, 연구소 직함 안 씀). 키워드 1 「인식의 주체」
- 공지 글 554(학술 행사, 맨 위 고정 — sticky 554·509·328·141·140), 포스터 그림 562·PDF 563(`5th_Forum_Poster_v2.*`, 12-29 제목 위 줄을 「2027 1st Keyword」로 — 1st만 다른 색, 「키워드 1」「주제어」「연차계획」 표기는 사용자가 거절), 스크립트 `_tools/forum/forum05_notice.php`(HNF_PUBLISH=1이면 게시, HNF_NEW_POSTER=1이면 포스터 다시 올림)
- 포스터 `_tools/poster/forum-05/poster.html`(짙은 청동빛, 배경 `bg_gpt.jpg` ChatGPT: 수식·도표가 적힌 펼친 노트에서 빛이 피어오름 — 노트를 위쪽, 글을 아래쪽에 배치). 코드로 그린 연결망 시안(make_bg.py)은 사용자가 마음에 안 든다고 해 안 씀. 첫 화면 배너 `images/event05_forum.jpg`는 같은 그림 위쪽을 자름
- 포럼 취지 확정 문구(사용자와 다듬음): 「과학 연구에 AI가 활용되는 것은 더 이상 놀라운 일이 아닙니다. 이러한 변화 속에서 무엇을 안다고 할 수 있는지, 앎의 주체는 누구인지 살펴볼 필요가 있습니다. 이번 포럼에서는 과학 지식의 생성 및 정당화 과정을 통해, AI 시대 앎의 주체에 대해 함께 이야기를 나누고자 합니다.」 — 사용자는 질문을 잇달아 던지는 문장, 「다시 생각해 보게 됩니다」, 「요즘은/그러다 보니」 같은 말투를 AI 같다고 봄
- 포럼 페이지 「포럼이란」에 2027년은 키워드 열두 개를 한 달에 하나씩 다룬다는 문장 추가, 지난 포럼 표에 4차(관점 「교육」)
- 2027년 포럼 제목은 키워드를 그대로 쓰지 않고 발제자 연구에 맞춘 물음으로(5차는 키워드 1을 발제자 전공인 과학의 본성 쪽으로). Ⅱ장 키워드는 「너무 교육 같지 않게」(사용자 지시)
