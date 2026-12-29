import re
f='Contents/section0.xml'; s=open(f,encoding='utf-8').read()
for a,b in [('<hp:t>HNF 연구보고서</hp:t>','<hp:t>HNF 보고서</hp:t>'),('type="2"/>[2026-1호]</hp:t>','type="2"/>[1호]</hp:t>'),('<hp:t>인공지능 시대<hp:lineBreak/>인간 개념의 재정의</hp:t>','<hp:t>2027 연차계획서</hp:t>'),('Redefining the Concept of the Human in the Age of AI:<hp:lineBreak/>','2027 Annual Plan:<hp:lineBreak/>')]:
    assert a in s; s=s.replace(a,b)
s=re.sub(r'<hp:linesegarray>.*?</hp:linesegarray>','',s,flags=re.S); open(f,'w',encoding='utf-8').write(s)
f='Contents/section1.xml'; s=open(f,encoding='utf-8').read()
a='HNF연구보고서 [2026-1호]  |  인공지능 시대 인간 개념의 재정의'; assert a in s; s=s.replace(a,'[HNF 보고서 1호]  |  2027 연차계획서'); open(f,'w',encoding='utf-8').write(s)
h=open('Contents/header.xml',encoding='utf-8').read(); m=re.search(r'<hh:paraPr id="21".*?</hh:paraPr>',h,re.S).group(0)
h=h.replace(m,m.replace('<hc:prev value="30000"','<hc:prev value="34320"')); open('Contents/header.xml','w',encoding='utf-8').write(h)
p=open('Preview/PrvText.txt',encoding='utf-8').read()
for a,b in [('HNF 연구보고서 [2026-1호]','HNF 보고서 [1호]'),('인공지능 시대인간 개념의 재정의','2027 연차계획서'),('Redefining the Concept of the Human in the Age of AI:','2027 Annual Plan:'),('주간 포럼','포럼')]: p=p.replace(a,b)
open('Preview/PrvText.txt','w',encoding='utf-8').write(p)
