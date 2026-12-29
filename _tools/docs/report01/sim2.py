import re,sys
sys.argv=['x','/dev/null','11','180','1.0']
exec(open('/tmp/hb/sim.py').read().split('md=open')[0])
H=lambda u:u/283.46
def block(L,scale):
    tot=0
    for l in L:
        if l.startswith('### '): tot+=ht(l[4:],15,145,0,H(1100),scale)
        elif l.startswith('#### '): tot+=ht(l[5:],11.5,160,H(1300),H(450),scale)
        elif l.startswith('**'): tot+=ht(l[2:-2],11,160,H(800),H(250),scale)
        elif l.startswith('>> '): tot+=ht(l,11,170,0,H(200),scale)
        elif l.startswith('- '): tot+=lines(l[2:],11,scale,W-5.6)*11*0.3528*1.7+H(300)
        elif l.startswith('## '): tot+=ht(l[3:],22,150,0,H(1400),scale)
        else: tot+=ht(l,11,180,0,H(600),scale)
    return tot
for f in ['front.md','back.md']:
    md=open('/tmp/hb/'+f,encoding='utf-8').read()
    for sc in (1.0,0.92):
        parts=re.split(r'\n(?=### |## )',md)
        print(f,sc,[ (p.split('\n')[0][:12], round(block([l.strip() for l in p.split('\n') if l.strip()],sc))) for p in parts if not p.startswith('## Ⅰ') and not p.startswith('## Ⅴ')])
for sc in (1.0,0.92):
    R=[l for l in open('/tmp/hb/refs.md',encoding='utf-8').read().split('\n') if l.strip() and not l.startswith('##')]
    t=ht('참고문헌',22,150,0,H(1400),sc)+sum(lines(r.replace('*',''),10,sc,W-8.5)*10*0.3528*1.5+H(500) for r in R)
    print('refs',sc,round(t),'pages',t/249)
    A=[l for l in open('/tmp/hb/appx.md',encoding='utf-8').read().split('\n') if l.strip()]
    t=0
    for l in A:
        if l.startswith('## '): t+=ht(l[3:],22,150,0,H(1400),sc)
        elif l.startswith('#### '): t+=ht(l[5:],11.5,150,H(1400),H(300),sc)
        elif l.startswith('@row'):
            f=[x.strip() for x in l[5:].split('|')]
            t+=ht(f[0]+'   '+f[1],10.5,150,H(500),H(100),sc)+lines(f[2],10.5,sc,W-5)*10.5*0.3528*1.5+ (lines(f[3],9.5,sc,W-5)*9.5*0.3528*1.5 if len(f)>3 else 0)
        else: t+=ht(l,11,180,0,H(600),sc)
    print('appx',sc,round(t),t/249)
