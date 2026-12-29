import re, html, random, sys, os
D='/tmp/hx/Contents/'
front=open('/tmp/hb/front.md',encoding='utf-8').read()
mid=open('/tmp/hb/kw.md',encoding='utf-8').read()
back=open('/tmp/hb/back.md',encoding='utf-8').read()
refs=open('/tmp/hb/refs.md',encoding='utf-8').read()
appx=open('/tmp/hb/appx.md',encoding='utf-8').read()
md=front+'\n\n'+mid+'\n\n'+back+'\n\n'+refs+'\n\n'+appx
h=open(D+'header.xml',encoding='utf-8').read()
tmpl=re.search(r'<hh:charPr id="30".*?</hh:charPr>',h,re.S).group(0)
def cp(i,ht,col,b=False,it=False):
    x=tmpl.replace('id="30"','id="%d"'%i).replace('height="1050"','height="%d"'%ht).replace('#2D3748',col)
    return x.replace('<hh:strikeout',('<hh:italic/>' if it else '')+('<hh:bold/>' if b else '')+'<hh:strikeout')
C=dict(body=32,qt=33,ql=34,sn=35,sq=36,ref=37,refi=38,ch=39,chn=40,chq=41,fld=42,rowd=43,rowt=44,chql=45)
chars=[cp(32,1100,'#2D3748'),cp(33,1500,'#0A1438',True),cp(34,1500,'#A8823A',True),cp(35,1150,'#1D3A8A',True),
 cp(36,1100,'#0A1438',True),cp(37,1000,'#2D3748'),cp(38,1000,'#2D3748',False,True),cp(39,2200,'#0A1438',True),
 cp(40,2200,'#A8823A',True),cp(41,1200,'#2D3748'),cp(42,950,'#6B7486'),cp(43,1050,'#1D3A8A',True),cp(44,1050,'#2D3748'),
 cp(45,1200,'#A8823A',True),cp(46,1050,'#C0392B',True),cp(47,1000,'#C0392B')]
def pp(i,al='JUSTIFY',pb=0,prev=0,nxt=0,ls=160,left=0,ind=0,kwn=0):
    return ('<hh:paraPr id="%d" tabPrIDRef="0" condense="0" fontLineHeight="0" snapToGrid="1" suppressLineNumbers="0" checked="0">'
    '<hh:align horizontal="%s" vertical="BASELINE"/><hh:heading type="NONE" idRef="0" level="0"/>'
    '<hh:breakSetting breakLatinWord="KEEP_WORD" breakNonLatinWord="KEEP_WORD" widowOrphan="0" keepWithNext="%d" keepLines="0" pageBreakBefore="%d" lineWrap="BREAK"/>'
    '<hh:autoSpacing eAsianEng="0" eAsianNum="0"/><hh:margin><hc:intent value="%d" unit="HWPUNIT"/><hc:left value="%d" unit="HWPUNIT"/><hc:right value="0" unit="HWPUNIT"/><hc:prev value="%d" unit="HWPUNIT"/><hc:next value="%d" unit="HWPUNIT"/></hh:margin>'
    '<hh:lineSpacing type="PERCENT" value="%d" unit="HWPUNIT"/><hh:border borderFillIDRef="2" offsetLeft="0" offsetRight="0" offsetTop="0" offsetBottom="0" connect="0" ignoreMargin="0"/></hh:paraPr>')%(i,al,kwn,pb,ind,left,prev,nxt,ls)
P=dict(chap=40,chq=41,qt=42,sn=43,sq=44,body=45,ref=46,refh=47,right=48,fld=49,item=50,rowd=51,rowt=52,mon=53,qt2=54)
paras=[pp(40,'LEFT',1,16000,2600,150),pp(41,'LEFT',0,0,1000,150),pp(42,'LEFT',1,0,1400,145,kwn=1),
 pp(43,'LEFT',0,2600,600,160,kwn=1),pp(44,'LEFT',0,1800,400,160,kwn=1),pp(45,'JUSTIFY',0,0,500,170),
 pp(46,'JUSTIFY',0,0,500,150,left=2400,ind=-2400),pp(47,'LEFT',1,0,1400,150),pp(48,'RIGHT',0,0,200,170),
 pp(49,'LEFT',0,150,0,150),pp(50,'JUSTIFY',0,0,300,170,left=1600,ind=-1600),pp(51,'LEFT',0,500,100,150,kwn=1),
 pp(52,'JUSTIFY',0,0,0,150,left=1400),pp(53,'LEFT',0,2600,500,150,kwn=1),pp(54,'LEFT',0,3000,1400,145,kwn=1),pp(55,'LEFT',0,0,150,160,left=1700,ind=-1700)]
h=re.sub(r'(<hh:charProperties itemCnt=")(\d+)',lambda m:m.group(1)+str(int(m.group(2))+len(chars)),h).replace('</hh:charProperties>',''.join(chars)+'</hh:charProperties>')
h=re.sub(r'(<hh:paraProperties itemCnt=")(\d+)',lambda m:m.group(1)+str(int(m.group(2))+len(paras)),h).replace('</hh:paraProperties>',''.join(paras)+'</hh:paraProperties>')
open(D+'header.xml','w',encoding='utf-8').write(h)
esc=lambda t: html.escape(t,quote=False)
def runs(text,base,ital=None):
    o=[]
    for k,seg in enumerate(re.split(r'\*([^*]+)\*',text)):
        if seg: o.append('<hp:run charPrIDRef="%d"><hp:t>%s</hp:t></hp:run>'%((ital if (k%2 and ital) else base),esc(seg)))
    return ''.join(o)
def Pp(para,rx): return '<hp:p id="%d" paraPrIDRef="%d" styleIDRef="0" pageBreak="0" columnBreak="0" merged="0">%s</hp:p>'%(random.randint(10**8,2*10**9),para,rx)
def tab(): return '<hp:run charPrIDRef="%d"><hp:t><hp:tab width="1000" leader="0" type="1"/></hp:t></hp:run>'
out=[]
def label_title(label,title,lc,tc,para):
    return Pp(para,'<hp:run charPrIDRef="%d"><hp:t>%s </hp:t></hp:run>'%(lc,esc(label))+runs(title,tc))
for ch in re.split(r'\n(?=## )','\n'+md.strip()):
    ch=ch.strip()
    if not ch: continue
    lines=[l.strip() for l in ch.split('\n') if l.strip()]
    title=lines[0][3:]
    if title.startswith(('Ⅰ','Ⅱ','Ⅲ','Ⅳ','Ⅴ')):
        num,name=title.split(' ',1)
        out.append(Pp(P['chap'],runs(num+' ',C['chn'])+runs(name,C['ch'])))
        for l in lines[1:]:
            if l.startswith('### '):
                lab,t=l[4:].split(' ',1); out.append(label_title(lab,t,C['chql'],C['chq'],P['chq']))
        body=lines[1:]; nopb=num in ('Ⅰ.','Ⅴ.'); first=[True]
    else:
        nopb=False; first=[True]
        out.append(Pp(P['refh'],runs(title,C['ch']))); body=lines[1:]
        if title=='참고문헌':
            for l in body: out.append(Pp(P['ref'],runs(l,C['ref'],C['refi'])))
            continue
    for l in body:
        if l.startswith('### '):
            lab,t=l[4:].split(' ',1); out.append(label_title(lab,t,C['ql'],C['qt'],P['qt2'] if (nopb and not first[0]) else P['qt'])); first[0]=False
        elif l.startswith('#### '):
            out.append(Pp(P['mon'] if title.startswith('부록') else P['sn'],runs(l[5:],C['sn'])))
        elif l.startswith('**') and l.endswith('**'): out.append(Pp(P['sq'],runs(l[2:-2],C['sq'])))
        elif l.startswith('주요 발표 분야'): out.append(Pp(P['fld'],runs(l,C['fld'])))
        elif l.startswith('>> '): out.append(Pp(P['right'],runs(l[3:],C['body'])))
        elif re.match(r'- \d+\) ',l): out.append(Pp(55,runs(l[2:],C['body'])))
        elif l.startswith('- '): out.append(Pp(P['item'],runs(l[2:],C['body'])))
        elif l.startswith('@row '):
            f=[x.strip() for x in l[5:].split('|')]
            out.append(Pp(P['rowd'],runs(f[0]+'   '+f[1],C['rowd'])))
            out.append(Pp(P['rowt'],runs(f[2],C['rowt'])))
            if len(f)>3: out.append(Pp(P['rowt'],runs(f[3],C['fld'])))
        else: out.append(Pp(P['body'],runs(l,C['body'])))
s=open(D+'section1.xml',encoding='utf-8').read()
s=s.replace('부록: 주간 포럼 주제 배치표','부록: 포럼 주제 배치표').replace('결론 및 제언','2027년 추진 계획')
for a,b in [('AI 시대, HI(Human Intelligence)는 어떻게 정의되어야 하는가', '1. 인식의 주체'), ('실험 없이 데이터로 지식을 생성하는 AI를 과학자라 할 수 있는가', '2. 초지능'), ('AI가 발견한 지식을 우리가 이해했다고 말할 수 있는가', '3. 인간성'), ('어디까지가 인간이고, 어디부터가 기계인가', '4. AI 윤리'), ('일하지 않아도 되는 시대에 인간은 무엇으로 삶의 의미를 찾는가', '5. 행위주체성'), ('알고리즘이 대신 판단하는 시대에 개인의 주체성을 지키는 힘은 어디에서 오는가', '6. 인지 외주화'), ('느린 질문과 빠른 답 사이에서 우리는 무엇을 선택해야 하는가', '7. 디지털 격차'), ('기술의 격차가 인지의 격차로 이어질 때 우리에게는 어떤 책무가 있는가', '8. 공존'), ('정답이 넘치는 시대에 학생에게 진정으로 필요한 배움은 무엇인가', '9. 학습의 본질'), ('교실에 들어온 기술, 교사의 역할은 무엇인가', '10. 교사 전문성'), ('데이터로 과학을 만드는 시대, 과학교육이 지켜야 할 본질은 무엇인가', '11. 지식의 본성'), ('교육은 미래세대를 위해 무엇을 준비해야 하는가', '12. 미래 역량'), ('기술이 묻는 본질적 질문', '기술을 보는 본질적 질문을 위한 키워드'), ('사회를 읽는 본질적 질문', '사회를 읽는 본질적 질문을 위한 키워드'), ('교육을 위한 본질적 질문', '교육을 위한 본질적 질문을 위한 키워드')]: s=s.replace('<hp:t>'+a+'<','<hp:t>'+b+'<',1)
pages=['4','5','6','6','7','8','9','11','13','15','17','18','20','22','24','26','27','29','31','33','35','37','40']
i=s.find('>목차<'); toc=s[i:]; parts=toc.split('<hp:t>00</hp:t>')
assert len(parts)==len(pages)+1, len(parts)
toc=''.join(p+('<hp:t>%s</hp:t>'%pages[k] if k<len(pages) else '') for k,p in enumerate(parts))
s=s[:i]+toc

from PIL import ImageFont
FT=ImageFont.truetype('/usr/share/fonts/opentype/noto/NotoSansCJK-Regular.ttc',1000,index=1)
FB=ImageFont.truetype('/usr/share/fonts/opentype/noto/NotoSansCJK-Bold.ttc',1000,index=1)
def tw(t,ht,b=False): return (FB if b else FT).getlength(t)*ht/1000*1.12
i=s.find('>목차<'); toc=s[i:]
def fixp(p):
    p=re.sub(r'<hp:t>(<hp:tab width="3118" leader="0" type="1"/>)Q(\d+)\. </hp:t></hp:run><hp:run charPrIDRef="30"><hp:t>\d+\. ',lambda m:'<hp:t>'+m.group(1)+m.group(2)+'. </hp:t></hp:run><hp:run charPrIDRef="30"><hp:t>',p)
    texts=re.findall(r'<hp:t>(.*?)</hp:t>',p,re.S)
    if 'leader="2"' not in p: return p
    x=0.0
    for t in texts:
        pre=t.split('<hp:tab width',1)[0] if 'leader="2"' in t else re.sub(r'<[^>]+>','',t)
        m=re.match(r'<hp:tab width="(\d+)" leader="0"',t)
        if m: x+=int(m.group(1)); pre=re.sub(r'<[^>]+>','',t)
        if 'leader="2"' in t:
            x+=tw(re.sub(r'<[^>]+>','',pre),1100,True); break
        x+=tw(pre,1050)
    num=re.sub(r'<[^>]+>','',texts[-1])
    w=int(47056-x-tw(num,1050)-500)
    p=re.sub(r'(<hp:tab width=")\d+(" leader="2")',lambda m:m.group(1)+str(max(w,500))+m.group(2),p)
    return re.sub(r'<hp:linesegarray>.*?</hp:linesegarray>','',p,flags=re.S)
toc=re.sub(r'<hp:p .*?</hp:p>',lambda m:fixp(m.group(0)),toc,flags=re.S)
toc=re.sub(r'<hp:linesegarray>.*?</hp:linesegarray>','',toc,flags=re.S)
s=s[:i]+toc

mp=[Pp(27,runs('[작업 메모] 집필 분담 (발간 전 삭제)',46)),Pp(27,runs('Ⅰ. 서론 — 방담이     Ⅱ. 기술을 보는 본질적 질문을 위한 키워드 — 김지영',47)),Pp(27,runs('Ⅲ. 사회를 읽는 본질적 질문을 위한 키워드 — 박은미',47)),Pp(27,runs('Ⅳ. 교육을 위한 본질적 질문을 위한 키워드 — 윤회정',47))]
ps=re.findall(r'<hp:p [^>]*paraPrIDRef="27"[^>]*>.*?</hp:p>',s,re.S)[:4]
for a,b in zip(ps,mp): s=s.replace(a,b,1)
s=s.replace('</hs:sec>',''.join(out)+'</hs:sec>')
open(D+'section1.xml','w',encoding='utf-8').write(s)
print(len(out))
