import re, html, random, sys, os
D='/tmp/hx/Contents/'
front=open('/tmp/hb/front.md',encoding='utf-8').read()
mid=open('/tmp/hb/full3.md',encoding='utf-8').read().split('## Ⅱ.',1)[1].split('## 참고문헌')[0]
mid='## Ⅱ.'+mid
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
 cp(45,1200,'#A8823A',True)]
def pp(i,al='JUSTIFY',pb=0,prev=0,nxt=0,ls=160,left=0,ind=0,kwn=0):
    return ('<hh:paraPr id="%d" tabPrIDRef="0" condense="0" fontLineHeight="0" snapToGrid="1" suppressLineNumbers="0" checked="0">'
    '<hh:align horizontal="%s" vertical="BASELINE"/><hh:heading type="NONE" idRef="0" level="0"/>'
    '<hh:breakSetting breakLatinWord="KEEP_WORD" breakNonLatinWord="KEEP_WORD" widowOrphan="0" keepWithNext="%d" keepLines="0" pageBreakBefore="%d" lineWrap="BREAK"/>'
    '<hh:autoSpacing eAsianEng="0" eAsianNum="0"/><hh:margin><hc:intent value="%d" unit="HWPUNIT"/><hc:left value="%d" unit="HWPUNIT"/><hc:right value="0" unit="HWPUNIT"/><hc:prev value="%d" unit="HWPUNIT"/><hc:next value="%d" unit="HWPUNIT"/></hh:margin>'
    '<hh:lineSpacing type="PERCENT" value="%d" unit="HWPUNIT"/><hh:border borderFillIDRef="2" offsetLeft="0" offsetRight="0" offsetTop="0" offsetBottom="0" connect="0" ignoreMargin="0"/></hh:paraPr>')%(i,al,kwn,pb,ind,left,prev,nxt,ls)
P=dict(chap=40,chq=41,qt=42,sn=43,sq=44,body=45,ref=46,refh=47,right=48,fld=49,item=50,rowd=51,rowt=52,mon=53,qt2=54)
paras=[pp(40,'LEFT',1,16000,2600,150),pp(41,'LEFT',0,0,1000,150,left=3600,ind=-3600),pp(42,'LEFT',1,0,1100,145,left=4200,ind=-4200,kwn=1),
 pp(43,'LEFT',0,1300,450,160,kwn=1),pp(44,'LEFT',0,800,250,160,kwn=1),pp(45,'JUSTIFY',0,0,600,180),
 pp(46,'JUSTIFY',0,0,500,150,left=2400,ind=-2400),pp(47,'LEFT',1,0,1400,150),pp(48,'RIGHT',0,0,200,170),
 pp(49,'LEFT',0,150,0,150),pp(50,'JUSTIFY',0,0,300,170,left=1600,ind=-1600),pp(51,'LEFT',0,500,100,150,kwn=1),
 pp(52,'JUSTIFY',0,0,0,150,left=1400),pp(53,'LEFT',0,1400,300,150,kwn=1),pp(54,'LEFT',0,1800,1100,145,left=4200,ind=-4200,kwn=1)]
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
    return Pp(para,'<hp:run charPrIDRef="%d"><hp:t>%s<hp:tab width="1500" leader="0" type="1"/></hp:t></hp:run>'%(lc,esc(label))+runs(title,tc))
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
        elif l.startswith('- '): out.append(Pp(P['item'],runs(l[2:],C['body'])))
        elif l.startswith('@row '):
            f=[x.strip() for x in l[5:].split('|')]
            out.append(Pp(P['rowd'],runs(f[0]+'   '+f[1],C['rowd'])))
            out.append(Pp(P['rowt'],runs(f[2],C['rowt'])))
            if len(f)>3: out.append(Pp(P['rowt'],runs(f[3],C['fld'])))
        else: out.append(Pp(P['body'],runs(l,C['body'])))
s=open(D+'section1.xml',encoding='utf-8').read()
s=s.replace('부록: 주간 포럼 주제 배치표','부록: 포럼 주제 배치표')
pages=['4','5','6','6','7','8','9','10','11','12','13','14','15','16','17','18','19','20','21','22','23','26','29']
i=s.find('>목차<'); toc=s[i:]; parts=toc.split('<hp:t>00</hp:t>')
assert len(parts)==len(pages)+1, len(parts)
toc=''.join(p+('<hp:t>%s</hp:t>'%pages[k] if k<len(pages) else '') for k,p in enumerate(parts))
s=s[:i]+toc
s=s.replace('</hs:sec>',''.join(out)+'</hs:sec>')
open(D+'section1.xml','w',encoding='utf-8').write(s)
print(len(out))
