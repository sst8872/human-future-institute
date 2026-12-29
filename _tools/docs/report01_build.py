import re, html, random, sys
md=open(sys.argv[1],encoding='utf-8').read()
md=re.sub(r'\\([\[\]~*_#&<>().-])',r'\1',md)
D='/tmp/hx/Contents/'
h=open(D+'header.xml',encoding='utf-8').read()
tmpl=re.search(r'<hh:charPr id="30".*?</hh:charPr>',h,re.S).group(0)
def cp(i,ht,col,b=False,it=False):
    x=tmpl.replace('id="30"','id="%d"'%i).replace('height="1050"','height="%d"'%ht).replace('#2D3748',col)
    extra=('<hh:bold/>' if b else '')+('<hh:italic/>' if it else '')
    return x.replace('<hh:strikeout',extra+'<hh:strikeout')
CH={'body':32,'qt':33,'ql':34,'sn':35,'sq':36,'ref':37,'refi':38,'ch':39,'chn':40,'chq':41}
chars=[cp(32,1100,'#2D3748'),cp(33,1500,'#0A1438',True),cp(34,1500,'#A8823A',True),
 cp(35,1150,'#1D3A8A',True),cp(36,1100,'#0A1438',True),cp(37,1000,'#2D3748'),cp(38,1000,'#2D3748',False,True),
 cp(39,2200,'#0A1438',True),cp(40,2200,'#A8823A',True),cp(41,1200,'#2D3748')]
def pp(i,al='JUSTIFY',pb=0,prev=0,nxt=0,ls=160,left=0,ind=0,kwn=0):
    return ('<hh:paraPr id="%d" tabPrIDRef="0" condense="0" fontLineHeight="0" snapToGrid="1" suppressLineNumbers="0" checked="0">'
    '<hh:align horizontal="%s" vertical="BASELINE"/><hh:heading type="NONE" idRef="0" level="0"/>'
    '<hh:breakSetting breakLatinWord="KEEP_WORD" breakNonLatinWord="KEEP_WORD" widowOrphan="0" keepWithNext="%d" keepLines="0" pageBreakBefore="%d" lineWrap="BREAK"/>'
    '<hh:autoSpacing eAsianEng="0" eAsianNum="0"/><hh:margin><hc:intent value="%d" unit="HWPUNIT"/><hc:left value="%d" unit="HWPUNIT"/><hc:right value="0" unit="HWPUNIT"/><hc:prev value="%d" unit="HWPUNIT"/><hc:next value="%d" unit="HWPUNIT"/></hh:margin>'
    '<hh:lineSpacing type="PERCENT" value="%d" unit="HWPUNIT"/><hh:border borderFillIDRef="2" offsetLeft="0" offsetRight="0" offsetTop="0" offsetBottom="0" connect="0" ignoreMargin="0"/></hh:paraPr>')%(i,al,kwn,pb,ind,left,prev,nxt,ls)
PA={'chap':40,'chq':41,'qt_pb':42,'sn':43,'sq':44,'body':45,'ref':46,'refh':47}
paras=[pp(40,'LEFT',1,6000,2400,150),pp(41,'LEFT',0,0,900,150,left=0),pp(42,'LEFT',1,0,1100,145,kwn=1),
 pp(43,'LEFT',0,1300,450,160,kwn=1),pp(44,'LEFT',0,800,250,160,kwn=1),pp(45,'JUSTIFY',0,0,600,190),
 pp(46,'JUSTIFY',0,0,500,150,left=2400,ind=-2400),pp(47,'LEFT',1,0,1400,150)]
assert 'id="32"' not in re.sub(r'<hh:charPr id="30".*','',h,flags=re.S) or True
h=re.sub(r'(<hh:charProperties itemCnt=")(\d+)',lambda m:m.group(1)+str(int(m.group(2))+len(chars)),h)
h=h.replace('</hh:charProperties>',''.join(chars)+'</hh:charProperties>')
h=re.sub(r'(<hh:paraProperties itemCnt=")(\d+)',lambda m:m.group(1)+str(int(m.group(2))+len(paras)),h)
h=h.replace('</hh:paraProperties>',''.join(paras)+'</hh:paraProperties>')
open(D+'header.xml','w',encoding='utf-8').write(h)

def esc(t): return html.escape(t,quote=False)
def runs(text,base,ital=None):
    out=[]
    for k,seg in enumerate(re.split(r'\*([^*]+)\*',text)):
        if not seg: continue
        c=ital if (k%2 and ital) else base
        out.append('<hp:run charPrIDRef="%d"><hp:t>%s</hp:t></hp:run>'%(c,esc(seg)))
    return ''.join(out)
def P(para,rx):
    return '<hp:p id="%d" paraPrIDRef="%d" styleIDRef="0" pageBreak="0" columnBreak="0" merged="0">%s</hp:p>'%(random.randint(10**8,2*10**9),para,rx)
# parse
body=md.split('## Ⅱ.',1)[1]; body='## Ⅱ.'+body
chunks=re.split(r'\n(?=## )',body)
out=[]
for ch in chunks:
    lines=[l for l in ch.split('\n')]
    title=lines[0][3:].strip()
    if title=='참고문헌':
        out.append(P(PA['refh'],runs('참고문헌',CH['ch'])))
        for l in lines[1:]:
            if l.strip(): out.append(P(PA['ref'],runs(l.strip(),CH['ref'],CH['refi'])))
        continue
    num,name=title.split(' ',1)
    qs=re.findall(r'^### (Q\d+)\. (.+)$',ch,re.M)
    out.append(P(PA['chap'],runs(num+' ',CH['chn'])+runs(name,CH['ch'])))
    for q,t in qs: out.append(P(PA['chq'],runs(q+'.  ',CH['ql'].__index__() and 31)+runs(t,CH['chq'])))
    for qb in re.split(r'\n(?=### )',ch)[1:]:
        ql=qb.split('\n'); m=re.match(r'### (Q\d+)\. (.+)',ql[0])
        out.append(P(PA['qt_pb'],runs(m.group(1)+'. ',CH['ql'])+runs(m.group(2),CH['qt'])))
        for l in ql[1:]:
            l=l.strip()
            if not l: continue
            if l.startswith('#### '): out.append(P(PA['sn'],runs(l[5:],CH['sn'])))
            elif l.startswith('**') and l.endswith('**'): out.append(P(PA['sq'],runs(l[2:-2],CH['sq'])))
            else: out.append(P(PA['body'],runs(l,CH['body'])))
s=open(D+'section1.xml',encoding='utf-8').read()
s=s.replace('</hs:sec>',''.join(out)+'</hs:sec>')
open(D+'section1.xml','w',encoding='utf-8').write(s)
# preview text
pt=open('/tmp/hx/Preview/PrvText.txt',encoding='utf-8').read()
print(len(out),'paras added')
