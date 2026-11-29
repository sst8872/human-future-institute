"""HNF 큐레이션 견본 3: 한 호 = 자료 한 편(논문·책·기사·발표 자료·정책). 실제 목록 페이지를 열어 본문만 바꿔 캡처(저장하지 않음)."""
from playwright.sync_api import sync_playwright
import time

T = 'https://inshnf.com/wp-content/themes/inshnf/images/'
U = 'https://inshnf.com/wp-content/uploads/2026/11/'
LIST = 'https://inshnf.com/pub-insight/'

CSS = r"""
.cu3{--dp:#0d1530;--gd:#b28829}
.cu3-lead{font-size:17px;line-height:1.8;color:#444;margin:0 0 26px;word-break:keep-all}
.cu3-lead b{color:#0c2e86}
.cu3 .b-search{margin:0 auto 34px}.cu3 .paging{margin-top:50px}.cu3-chips{display:flex;justify-content:center;gap:8px;margin:0 0 22px;flex-wrap:wrap}
.cu3-chips span{padding:7px 16px;border:1px solid #d6d9e3;border-radius:20px;font-size:14px;font-weight:600;color:#444;background:#fff}
.cu3-chips span.on{background:var(--dp);border-color:var(--dp);color:#fff}
.cu3-item{position:relative;background:#fbf8f1;border:1px solid #e7dfca;display:flex;flex-direction:column}
.cu3-img{position:relative;background:#222 center/cover no-repeat}
.cu3-img .ph{position:absolute;right:10px;bottom:10px;padding:3px 9px;border-radius:3px;background:rgba(0,0,0,.55);color:#fff;font-size:11px;font-weight:600}
.cu3-tag{position:absolute;left:0;top:18px;padding:7px 14px 7px 16px;background:var(--ac);color:#fff;font-size:12.5px;font-weight:800;letter-spacing:.12em}
.cu3-tag i{font-style:normal;letter-spacing:0;margin-left:6px;opacity:.85;font-weight:600}
.cu3-body{padding:28px 30px 30px;display:flex;flex-direction:column;flex:1}
.cu3-no{font-size:13px;font-weight:800;letter-spacing:.16em;color:var(--gd);margin:0}
.cu3-no time{float:right;letter-spacing:0;font-weight:500;color:#999}
.cu3-t{margin:10px 0 0;font-size:21px;line-height:1.45;font-weight:800;color:var(--dp);word-break:keep-all}
.cu3-intro{margin:14px 0 0;font-size:15.5px;line-height:1.85;color:#3a3a3a;word-break:keep-all}
.cu3-ask{margin-top:20px;padding:16px 18px;background:#fff;border-left:3px solid var(--gd);display:grid;grid-template-columns:30px 1fr;gap:10px;align-items:start}
.cu3-ask em{display:flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:50%;background:var(--gd);color:#fff;font-style:normal;font-weight:800;font-size:15px}
.cu3-ask p{margin:0;font-size:15.5px;line-height:1.65;font-weight:700;color:var(--dp);word-break:keep-all}
.cu3-ask small{display:block;font-size:12px;font-weight:700;color:var(--gd);margin-bottom:2px}
.cu3-src{margin:auto 0 0;padding-top:16px;border-top:1px dashed #cfc3a4;font-size:13px;line-height:1.7;color:#6f6a5e;word-break:break-word}
.cu3-ask+.cu3-src{margin-top:20px}
.cu3-src b{display:block;font-size:12px;color:#999;font-weight:700;margin-bottom:3px}
.cu3-src a{display:inline-block;margin-left:6px;padding:1px 10px;border:1px solid var(--ac);border-radius:14px;color:var(--ac)!important;font-weight:700;font-size:12.5px;text-decoration:none!important;white-space:nowrap}
.t-paper{--ac:#0c2e86}.t-book{--ac:#2f6b4a}.t-policy{--ac:#a07a22}.t-news{--ac:#8a3b3b}.t-talk{--ac:#2f5f7a}
.cu3-feat{display:grid;grid-template-columns:1.1fr 1fr;margin-bottom:28px}
.cu3-feat .cu3-img{min-height:460px}
.cu3-feat .cu3-body{padding:40px 44px}
.cu3-feat .cu3-t{font-size:27px}
.cu3-feat .cu3-intro{font-size:16.5px}
.cu3-feat .cu3-ask p{font-size:17px}
.cu3-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
.cu3-grid .cu3-img{aspect-ratio:16/10}
@media(max-width:1180px){.cu3-grid{grid-template-columns:1fr 1fr}.cu3-feat .cu3-body{padding:32px}}
@media(max-width:767px){.cu3-feat{display:flex}.cu3-feat .cu3-img{min-height:0;aspect-ratio:16/10}.cu3-feat .cu3-body,.cu3-body{padding:22px 20px 24px}.cu3-feat .cu3-t{font-size:22px}.cu3-grid{grid-template-columns:1fr;gap:18px}}

/* 촘촘하게 */
.cu3-grid{gap:18px!important}
.cu3-grid .cu3-img{aspect-ratio:2/1!important}
.cu3-tag{top:12px!important;padding:5px 11px 5px 12px!important;font-size:11.5px!important}
.cu3-body{padding:18px 22px 18px!important}
.cu3-no{font-size:12px!important}
.cu3-t{margin-top:6px!important;font-size:18.5px!important;line-height:1.4!important}
.cu3-intro{margin-top:8px!important;font-size:14.5px!important;line-height:1.7!important}
.cu3-ask{margin-top:12px!important;padding:10px 12px!important;grid-template-columns:24px 1fr!important;gap:8px!important}
.cu3-ask em{width:24px!important;height:24px!important;font-size:12.5px!important}
.cu3-ask small{display:inline!important;margin-right:6px}
.cu3-ask p{font-size:14.5px!important;line-height:1.55!important}
.cu3-src,.cu3-ask+.cu3-src{margin-top:12px!important;padding-top:10px!important;font-size:12px!important;line-height:1.6!important}
.cu3-src b{display:inline!important;margin-right:6px}
.cu3-src a{font-size:11.5px!important;padding:0 8px!important}
.cu3-feat{margin-bottom:18px!important}
.cu3-feat .cu3-img{min-height:300px!important}
.cu3-feat .cu3-body{padding:26px 32px!important;justify-content:center}
.cu3-feat .cu3-t{font-size:23px!important}
.cu3-feat .cu3-intro{font-size:15.5px!important}
.cu3-feat .cu3-ask p{font-size:15.5px!important}
.cu3 .b-search{margin-bottom:24px!important}.cu3-lead{margin-bottom:18px!important}
@media(max-width:767px){.cu3-feat .cu3-img{min-height:0!important;aspect-ratio:2/1}.cu3-body,.cu3-feat .cu3-body{padding:16px 16px 16px!important}.cu3-feat .cu3-t{font-size:19px!important}}

/* 제목을 그림 위에 */
.cu3-img::after{content:"";position:absolute;inset:0;background:linear-gradient(to bottom,rgba(8,14,34,0) 30%,rgba(8,14,34,.55) 62%,rgba(8,14,34,.9) 100%)}
.cu3-img .cap{position:absolute;left:0;right:0;bottom:0;z-index:2;padding:0 22px 16px}
.cu3-img .cap .cu3-no{color:#e0c473!important;margin:0}
.cu3-img .cap .cu3-no time{color:rgba(255,255,255,.7)!important}
.cu3-img .cap .cu3-t{color:#fff!important;margin-top:5px!important;text-shadow:0 1px 6px rgba(0,0,0,.35)}
.cu3-img .ph{z-index:2;top:12px;right:10px;bottom:auto!important}
.cu3-tag{z-index:2}
.cu3-grid .cu3-img{aspect-ratio:var(--ar,16/9)!important}
.cu3-feat{grid-template-columns:1.25fr 1fr!important}
.cu3-feat .cu3-img .cap{padding:0 30px 24px}
.cu3-feat .cu3-img .cap .cu3-t{font-size:26px!important}
.cu3-body{padding-top:16px!important}
.cu3-intro{margin-top:0!important}
@media(max-width:767px){.cu3-img .cap{padding:0 16px 14px}.cu3-feat .cu3-img .cap{padding:0 16px 14px}.cu3-feat .cu3-img .cap .cu3-t{font-size:20px!important}}

/* 반투명 진회색 상자 */
.cu3-img::after{display:none!important}
.cu3-img .cap{background:rgba(28,30,36,.64);padding:12px 22px 13px!important}
.cu3-img .cap .cu3-no{color:#f7e2a6!important;text-shadow:0 1px 2px rgba(0,0,0,.55)}.cu3-img .ph{display:none!important}
.cu3-img .cap .cu3-no time{color:rgba(255,255,255,.78)!important}
.cu3-img .cap .cu3-t{text-shadow:none!important;margin-top:3px!important}
.cu3-feat .cu3-img .cap{padding:16px 30px 18px!important}
@media(max-width:767px){.cu3-img .cap,.cu3-feat .cu3-img .cap{padding:10px 16px 11px!important}}

/* 소개 4줄까지 */
.cu3-intro.clamp{display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden}
.cu3-more{display:inline-block;margin-top:4px;font-size:13px;font-weight:700;color:#0c2e86;cursor:pointer}
/* 키워드 줄 */
.cu3-kw{display:flex;flex-wrap:wrap;gap:6px;margin-top:12px}
.cu3-kw a{padding:3px 10px;border-radius:14px;background:#eef2f8;color:#0c2e86!important;font-size:12.5px;font-weight:600;text-decoration:none!important;line-height:1.6}
.cu3-feat .cu3-kw a{font-size:13px}

/* 휴대폰: 지난 호는 짧은 줄(작은 그림 + 제목 + 질문), 누르면 펼침 */
@media(max-width:767px){
 .cu3-grid{gap:0!important;border-top:2px solid #0d1530}
 .cu3-grid .cu3-item.cp{border:0;border-bottom:1px solid #e3dccb;background:#fff}
 .cp .cp-row{display:grid;grid-template-columns:92px 1fr;gap:14px;padding:14px 2px;align-items:start}
 .cp .cp-th{position:relative;width:92px;height:92px;background:#222 center/cover no-repeat;border-radius:3px}
 .cp .cp-th .cu3-tag{top:0!important;left:0;padding:2px 6px!important;font-size:9.5px!important;letter-spacing:.06em}
 .cp .cp-th .cu3-tag i{display:none}
 .cp .cp-no{font-size:11px;font-weight:800;letter-spacing:.12em;color:#b28829}
 .cp .cp-no time{float:right;font-weight:500;letter-spacing:0;color:#999}
 .cp .cp-t{margin:3px 0 0;font-size:16px;font-weight:800;line-height:1.4;color:#0d1530}
 .cp .cp-q{margin:6px 0 0;font-size:13.5px;line-height:1.5;color:#5a5a5a;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
 .cp .cp-q b{color:#b28829;margin-right:4px}
 .cp .cp-open{display:block;margin-top:6px;font-size:12.5px;font-weight:700;color:#0c2e86}
 .cp .cu3-img,.cp .cu3-body{display:none}
 .cp.open .cu3-body{display:block;padding:0 2px 16px!important} .cp.open .cu3-ask{display:none!important} .cp.open .cp-q{-webkit-line-clamp:unset;color:#0d1530;font-weight:700}
}

/* 카드 구분 강화 */
.cu3-grid{gap:32px 28px!important}
.cu3-item{border:1px solid #d9ceb2!important;box-shadow:0 3px 12px rgba(13,21,48,.07)}
.cu3-feat{margin-bottom:32px!important}
@media(max-width:767px){
 .cu3-grid{gap:12px!important;border-top:0!important}
 .cu3-grid .cu3-item.cp{border:1px solid #d9ceb2!important;border-radius:4px;box-shadow:0 2px 8px rgba(13,21,48,.06)}
 .cp .cp-row{padding:12px 12px!important}
 .cp.open .cu3-body{padding:0 12px 14px!important}
}

/* 같은 줄 카드의 Q 높이 맞춤 (컴퓨터) */
@media(min-width:768px){
 .cu3-grid .cu3-intro{min-height:calc(1.7em*4);position:relative}
 .cu3-grid .cu3-intro .cu3-more{position:absolute;right:0;bottom:0;margin:0;padding-left:46px;background:linear-gradient(to right,rgba(251,248,241,0),#fbf8f1 40%)}
 .cu3-grid .cu3-ask{min-height:68px;box-sizing:border-box}
 .cu3-img .cap .cu3-t{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
}

/* 회색 상자 높이 고정: 제목 두 줄 자리를 늘 잡아 둠 */
.cu3-img .cap .cu3-t{min-height:calc(1.4em*2);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
"""


def card(cls, tag, ko, no, date, img, title, intro, q, apa, feat=False):
    return (f'<article class="cu3-item {cls}{" cu3-feat" if feat else ""}"><div class="cu3-img" style="background-image:url({img})">'
            f'<span class="cu3-tag">{tag}<i>{ko}</i></span><span class="ph">대표 이미지 자리 (GPT)</span></div>'
            f'<div class="cu3-body"><p class="cu3-no">HNF CURATION No.{no}<time>{date}</time></p><h5 class="cu3-t">{title}</h5>'
            f'<p class="cu3-intro">{intro}</p>'
            f'<div class="cu3-ask"><em>Q</em><p><small>함께 생각해 볼 질문</small>{q}</p></div>'
            f'<p class="cu3-src"><b>출처</b>{apa}<a href="#">자료 바로가기 ↗</a></p></div></article>')


BOOK = card('t-book', 'BOOK', '책', 3, '2026.12.18', T + 'hero02.jpg', 'AI는 지능이 아니라 거울이다',
            '철학자 섀넌 밸러는 생성형 AI를 인류가 남긴 데이터를 비추는 거울로 봅니다. 거울은 우리가 지나온 곳만 보여 줄 뿐이어서, 아직 가 보지 않은 길을 찾는 일은 여전히 인간의 몫이라고 말합니다.',
            'AI가 과거의 우리를 비추는 거울이라면, 우리는 그 거울에서 무엇을 보고 싶은가?',
            'Vallor, S. (2024). <i>The AI mirror: How to reclaim our humanity in an age of machine thinking</i>. Oxford University Press.', True)
POLICY = card('t-policy', 'POLICY', '정책', 2, '2026.12.11', U + 'news-opening2.jpg', '생성형 AI, 학교에 들이기 전에 먼저 검증하라',
              '유네스코가 처음 내놓은 생성형 AI 교육 지침입니다. 정부에는 개인정보 보호와 사용 연령 기준 검토를, 학교에는 도구의 윤리적·교육적 적합성 검증을 요구합니다.',
              '도구를 들이기 전의 ‘검증’은 누구의 몫이어야 할까? 정부, 학교, 아니면 교사?',
              'Miao, F., Holmes, W. (2023). <i>Guidance for generative AI in education and research</i>. UNESCO. https://doi.org/10.54675/EWZM9535')
PAPER = card('t-paper', 'PAPER', '논문', 1, '2026.12.04', T + 'hero_slide3.jpg', 'ChatGPT는 교육에 득이 될까?',
             '독일 대학 연구진이 학생과 교사 양쪽의 자리에서 대규모 언어 모델의 교육적 가능성과 위험을 짚은 논평입니다. 쓰느냐 막느냐보다 원리와 한계를 이해하는 역량을 먼저 길러야 한다고 말합니다.',
             'AI를 쓰는 법과 AI 없이 생각하는 법, 학교는 무엇을 먼저 가르쳐야 할까?',
             'Kasneci, E., Sessler, K., Küchemann, S., Bannert, M., Dementieva, D., Fischer, F., Gasser, U., Groh, G., Günnemann, S., Hüllermeier, E., Krusche, S., Kutyniok, G., Michaeli, T., Nerdel, C., Pfeffer, J., Poquet, O., Sailer, M., Schmidt, A., Seidel, T., . . . Kasneci, G. (2023). ChatGPT for good? On opportunities and challenges of large language models for education. <i>Learning and Individual Differences, 103</i>, 102274. https://doi.org/10.1016/j.lindif.2023.102274')


PH_INTRO = {'t-news':'연구진이 고른 기사를 2~3줄로 소개하는 자리입니다. 무엇을 다룬 기사인지, 왜 지금 함께 읽어 볼 만한지를 짧게 적습니다.',
 't-talk':'정부나 공공 기관이 낸 보도자료를 2~3줄로 소개하는 자리입니다. 무엇을 발표했고 어떤 점을 눈여겨볼지 짧게 적습니다.',
 't-paper':'연구진이 고른 논문을 2~3줄로 소개하는 자리입니다. 연구 질문과 결론, 이 연구가 던지는 의미를 짧게 적습니다.',
 't-book':'연구진이 고른 책을 2~3줄로 소개하는 자리입니다. 저자가 말하려는 바와 지금 이 책을 읽을 이유를 짧게 적습니다.',
 't-policy':'연구진이 고른 정책 문서나 보고서를 2~3줄로 소개하는 자리입니다. 무엇을 정하거나 권고하는지 짧게 적습니다.'}
APA_PH = {'t-news':'저자. (연도, 월 일). 기사 제목. <i>매체 이름</i>. https://…','t-talk':'교육부. (연도, 월 일). <i>보도자료 제목</i> [보도자료]. https://…',
 't-paper':'저자. (연도). 논문 제목. <i>학술지 이름, 권</i>(호), 쪽. https://doi.org/…','t-book':'저자. (연도). <i>책 제목</i>. 출판사.','t-policy':'기관. (연도). <i>보고서 제목</i>. https://…'}
KO = {'t-news':('NEWS','기사'),'t-talk':('PRESS','보도자료'),'t-paper':('PAPER','논문'),'t-book':('BOOK','책'),'t-policy':('POLICY','정책')}
IMGS = [T+'hero05.jpg',T+'hero04.jpg',T+'hero01.jpg',T+'hero03.jpg',T+'sv-future.jpg',T+'sv-research.jpg',T+'hero_slide3.jpg']
def ph(cls,no,date,img,feat=False):
    tg,ko=KO[cls]
    return card(cls,tg,ko,no,date,img,f'({ko} 제목 자리)',PH_INTRO[cls],'함께 생각해 볼 질문이 들어가는 자리입니다. 한두 줄로 적습니다.',APA_PH[cls],feat)
PAPER = PAPER.replace('Kasneci, E., Sessler, K., Küchemann, S., Bannert, M., Dementieva, D., Fischer, F., Gasser, U., Groh, G., Günnemann, S., Hüllermeier, E., Krusche, S., Kutyniok, G., Michaeli, T., Nerdel, C., Pfeffer, J., Poquet, O., Sailer, M., Schmidt, A., Seidel, T., . . . Kasneci, G. (2023).','Kasneci, E., Sessler, K., et al. (2023).')

LONG = '연구진이 고른 기사를 소개하는 자리입니다. 이 카드는 일부러 소개를 길게 써서, 4줄을 넘으면 어떻게 보이는지 보여 드리는 견본입니다. 화면에서는 4줄까지만 보이고 끝에 「…」가 붙으며, 아래 「더 보기」를 누르면 나머지 글이 펼쳐집니다. 글쓰기 칸에 글자 수 제한을 두면 이런 경우는 드물어집니다.'
types=['t-talk','t-news','t-paper','t-policy','t-book']
imgs=[T+'hero03.jpg','BRIGHT',IMGS[1],IMGS[2],IMGS[4],IMGS[5],T+'hero05.jpg',IMGS[0],T+'hero02.jpg',T+'sv-about.jpg',T+'hero04.jpg',T+'sv-events.jpg',T+'hero01.jpg']
import datetime
def date(no):
    d=datetime.date(2026,12,4)+datetime.timedelta(weeks=no-1); return d.strftime('%Y.%m.%d')
SHORT={'(보도자료 제목 자리)': 'AI 교과서, 교육자료로 바뀐 뒤', '(기사 제목 자리)': '일자리 22%가 바뀐다면', '(논문 제목 자리)': '교사는 AI를 어떻게 믿는가', '(책 제목 자리)': '미래는 선택의 대상이다', '(국내 논문 제목 자리)': '교사는 AI를 어떻게 믿는가'}
def item(no,feat=False):
    if no==3: return BOOK.replace(' cu3-feat','')
    if no==2: return POLICY
    if no==1: return PAPER
    c={16:'t-news',15:'t-talk',14:'t-news',13:'t-policy',12:'t-paper',11:'t-book',10:'t-talk',9:'t-news',8:'t-paper',7:'t-policy',6:'t-book',5:'t-news',4:'t-talk'}[no]; h=ph(c,no,date(no),imgs[no%len(imgs)],feat)
    for a_,b_ in SHORT.items(): h=h.replace(a_,b_)
    if no==14: h=h.replace(PH_INTRO['t-news'],LONG)
    if no==13: h=h.replace('(정책 제목 자리)','원래 보고서 제목을 그대로 길게 옮겨 적은 경우: 디지털 기반 교육혁신 방안의 추진 성과와 향후 과제에 관한 종합 보고서')
    return h
PAGE=int(__import__('os').environ.get('PAGE','1'))
if PAGE==1:
    nos=list(range(16,9,-1)); feat=item(16,True); rest=[item(n) for n in nos[1:]]
else:
    feat=''; rest=[item(n) for n in range(9,0,-1)]
ON = ' class="on"'
PAGER = '<div class="paging"><a class="arr">«</a><a class="arr">‹</a>' + ''.join('<a' + (ON if i == PAGE else '') + '>' + str(i) + '</a>' for i in (1, 2)) + '<a class="arr">›</a><a class="arr">»</a></div>'
HTML = ('<div class="cu3"><p class="cu3-lead"><b>HNF 큐레이션</b>은 연구진이 고른 논문·책·기사·보도자료·정책 문서를 한 호에 한 편씩, <br>짧은 소개와 함께 생각해 볼 질문으로 전합니다.</p>'
        '<div class="cu3-chips"><span class="on">전체</span><span>논문</span><span>책</span><span>기사</span><span>보도자료</span><span>정책·보고서</span></div>'
        'SEARCH' + feat + '<div class="cu3-grid">' + ''.join(rest) + '</div>' + PAGER + '</div>')

JS = r"""
(html) => {
  document.querySelectorAll('.sub-title h3').forEach(h=>h.innerHTML='<span class="hnf-s">HNF</span>&nbsp;큐레이션');
  const deps=document.querySelectorAll('.lnb .dep button'); if(deps[1]) deps[1].innerHTML='<span class="hnf-s">HNF</span>&nbsp;큐레이션<i class="chev"></i>';
  document.querySelector('.hnf-region[data-region=intro]').remove();
  const se=document.querySelector('.b-search').outerHTML; document.querySelector('.board-wrap').outerHTML=html.replace('SEARCH',se); document.querySelectorAll('.cu3-intro').forEach(p=>{p.classList.add('clamp'); if(p.scrollHeight>p.clientHeight+2){(innerWidth>=768?p.insertAdjacentHTML('beforeend','<span class="cu3-more">더 보기 ▾</span>'):p.insertAdjacentHTML('afterend','<span class="cu3-more">더 보기 ▾</span>'));}});const KW={16:['#기사','#AI교육'],15:['#보도자료','#디지털시민성'],14:['#기사','#AI교과서','#교실'],13:['#정책','#AI기본법'],12:['#논문','#인간개념'],11:['#책','#미래학'],10:['#보도자료','#미래교실'],9:['#기사','#기술격차'],8:['#국내연구','#교사'],7:['#정책','#기후'],6:['#책','#기술철학'],5:['#기사','#AI윤리'],4:['#보도자료','#학제간연구'],3:['#AI미러','#인간성','#기술철학'],2:['#생성형AI','#교육정책','#UNESCO'],1:['#ChatGPT','#AI리터러시','#교사역량']};
document.querySelectorAll('.cu3-item').forEach(it=>{const no=+(it.querySelector('.cu3-no').firstChild.textContent.match(/No\.(\d+)/)||[0,0])[1];const k=KW[no]||[];if(!k.length)return;const d=document.createElement('p');d.className='cu3-kw';d.innerHTML=k.map(t=>'<a href="#">'+t+'</a>').join('');it.querySelector('.cu3-ask').after(d);});document.querySelectorAll('.cu3-item').forEach(it=>{const im=it.querySelector('.cu3-img'),cap=document.createElement('div');cap.className='cap';cap.append(it.querySelector('.cu3-no'),it.querySelector('.cu3-t'));im.append(cap);});;if(innerWidth<768){document.querySelectorAll('.cu3-grid .cu3-item').forEach((it,ix)=>{it.classList.add('cp');const im=it.querySelector('.cu3-img');const bg=im.style.backgroundImage;const tag=it.querySelector('.cu3-tag').outerHTML;const no=it.querySelector('.cu3-no').outerHTML.replace('cu3-no','cp-no');const t=it.querySelector('.cu3-t').textContent;const q=it.querySelector('.cu3-ask p').lastChild.textContent;it.insertAdjacentHTML('afterbegin',`<div class="cp-row"><div class="cp-th">${tag}</div><div>${no}<p class="cp-t">${t}</p><p class="cp-q"><b>Q</b>${q}</p><span class="cp-open">${ix===0?'접기 ▴':'펼쳐 보기 ▾'}</span></div></div>`); it.querySelector('.cp-th').style.backgroundImage=bg; if(ix===0) it.classList.add('open');});}
}
"""


def run():
    with sync_playwright() as p:
        b = p.chromium.launch()
        for tag, ctx in [('pc', dict(viewport={'width': 1440, 'height': 900})),
                         ('m', dict(**p.devices['iPhone 13']))]:
            c = b.new_context(**ctx); pg = c.new_page()
            pg.goto(LIST + '?nc=%d' % time.time(), wait_until='networkidle', timeout=90000)
            pg.route('**/bright.jpg', lambda r: r.fulfill(path='/tmp/mock/bright.jpg', content_type='image/jpeg')); pg.add_style_tag(content=CSS+':root{--ar:'+__import__('os').environ.get('AR','16/9')+'}.cu3-feat .cu3-img{min-height:'+__import__('os').environ.get('FH','300')+'px!important}'); pg.evaluate(JS, HTML.replace('BRIGHT','https://inshnf.com/bright.jpg')); pg.wait_for_timeout(1500)
            end = pg.evaluate("document.querySelector('.cu3 .paging').getBoundingClientRect().bottom+scrollY")
            w = pg.viewport_size['width']
            pg.set_viewport_size({'width': w, 'height': int(end + 80)}); pg.wait_for_timeout(800)
            pg.screenshot(path=f'/tmp/mock/cph_{PAGE}_{tag}_'+__import__('os').environ.get('AR','16/9').replace('/','x')+'.png', clip={'x': 0, 'y': 0, 'width': w, 'height': int(end + 50)})
            print(tag, 'cap h', pg.evaluate("[...document.querySelectorAll('.cu3-grid .cu3-item .cap')].slice(0,6).map(e=>Math.round(e.getBoundingClientRect().height))"), 'card h', pg.evaluate("[...document.querySelectorAll('.cu3-grid .cu3-item')].slice(0,3).map(e=>Math.round(e.getBoundingClientRect().height))"), 'feat', pg.evaluate("(document.querySelector('.cu3-feat')?Math.round(document.querySelector('.cu3-feat').getBoundingClientRect().height):0)"), 'overflow', pg.evaluate('document.documentElement.scrollWidth-innerWidth'))
            c.close()
        b.close()


run()
