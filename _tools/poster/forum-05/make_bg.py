# (안 씀) 처음 시안 배경: 빛나는 한 점으로 모여드는 지식의 연결망. 최종은 ChatGPT 그림 bg_gpt.jpg
import numpy as np, math, random
from PIL import Image, ImageDraw, ImageFilter
def render(W,H,fx,fy,seed=5):
    rng=np.random.default_rng(seed)
    y,x=np.mgrid[0:H,0:W]
    base=np.zeros((H,W,3))
    top=np.array([34,24,14]);bot=np.array([12,8,5])
    t=(y/H)[...,None]; base=top*(1-t)+bot*t
    d=np.sqrt(((x-fx*W)/W)**2+((y-fy*H)/H)**2)[...,None]
    base+=np.array([120,78,30])*np.exp(-(d/0.16)**2)*0.55
    img=Image.fromarray(np.clip(base,0,255).astype('uint8')).convert('RGBA')
    lay=Image.new('RGBA',(W,H),(0,0,0,0)); dr=ImageDraw.Draw(lay)
    pts=[]
    for i in range(520):
        r=abs(rng.normal(0,0.30)); a=rng.uniform(0,2*math.pi)
        px=fx*W+math.cos(a)*r*W*0.9; py=fy*H+math.sin(a)*r*H*0.75
        if px<W*0.38 and rng.random()<0.85: continue
        if 0<px<W and 0<py<H: pts.append((px,py,r))
    P=np.array([(p[0],p[1]) for p in pts])
    for i,(px,py,r) in enumerate(pts):
        dd=np.hypot(P[:,0]-px,P[:,1]-py); nn=np.argsort(dd)[1:4]
        for j in nn:
            al=int(max(0,120-r*260))
            if al>8: dr.line([(px,py),tuple(P[j])],fill=(230,190,120,al),width=1)
    for (px,py,r) in pts:
        s=max(1.2,3.4-r*6); al=int(max(40,235-r*420))
        col=(255,214,140,al) if rng.random()<0.3 else (235,225,205,al)
        dr.ellipse([px-s,py-s,px+s,py+s],fill=col)
    # 초점으로 향하는 가는 빛줄기
    for k in range(26):
        a=rng.uniform(0,2*math.pi); L=rng.uniform(0.25,0.7)*W
        sx=fx*W+math.cos(a)*L; sy=fy*H+math.sin(a)*L*0.8
        if sx<W*0.4: continue
        dr.line([(sx,sy),(fx*W,fy*H)],fill=(255,210,130,22),width=1)
    glow=lay.filter(ImageFilter.GaussianBlur(3))
    img=Image.alpha_composite(img,glow); img=Image.alpha_composite(img,lay)
    g=Image.new('RGBA',(W,H),(0,0,0,0)); gd=ImageDraw.Draw(g)
    for rr,al in [(120,18),(60,40),(26,90),(10,200)]:
        gd.ellipse([fx*W-rr,fy*H-rr,fx*W+rr,fy*H+rr],fill=(255,222,150,al))
    img=Image.alpha_composite(img,g.filter(ImageFilter.GaussianBlur(14)))
    return img.convert('RGB')
render(1240,1754,0.80,0.105).save('bg.jpg',quality=92)
render(1400,1000,0.74,0.40,seed=8).save('banner.jpg',quality=90)
