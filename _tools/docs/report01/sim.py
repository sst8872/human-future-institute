import re,sys
from PIL import ImageFont
F='/usr/share/fonts/opentype/noto/NotoSansCJK-Regular.ttc'
fonts={}
def w(t,pt,scale):
    k=pt
    if k not in fonts: fonts[k]=ImageFont.truetype(F,int(pt*10),index=1)  # KR
    return fonts[k].getlength(t)/10*0.3528*scale  # mm
W=166.0
def lines(t,pt,scale,width=W):
    words=t.split(' ');n=1;cur=''
    for wd in words:
        c=(cur+' '+wd) if cur else wd
        if w(c,pt,scale)<=width: cur=c
        else: n+=1;cur=wd
    return n
def ht(t,pt,ls,prev,nxt,scale): return prev+lines(t,pt,scale)*pt*0.3528*ls/100+nxt
md=open(sys.argv[1],encoding='utf-8').read()
body=float(sys.argv[2]); bls=float(sys.argv[3]); scale=float(sys.argv[4])
H=lambda u:u/283.46
for qb in re.split(r'\n(?=### )',md)[1:]:
    qb=qb.split('\n## ')[0]; L=[l.strip() for l in qb.split('\n') if l.strip()]
    tot=ht(L[0][4:],15,145,0,H(1400),scale)
    for l in L[1:]:
        if l.startswith('####'): tot+=ht(l[5:],11.5,160,H(2600),H(600),scale)
        elif l.startswith('**'): tot+=ht(l[2:-2],body,160,H(1800),H(400),scale)
        elif l.startswith('주요 발표 분야'): tot+=ht(l,9.5,150,H(200),H(0),scale)
        else: tot+=ht(l,body,bls,0,H(500),scale)
    print(L[0][4:8], round(tot), 'mm of 249')
