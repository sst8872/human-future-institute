# HNF 큐레이션 견본 (2026-11-29)

실제 inshnf.com의 「HNF 인사이트」 목록 페이지를 열어 본문만 바꿔 캡처하는 견본 도구다. 사이트에는 아무것도 저장하지 않는다.

```
AR=2/1 FH=260 PAGE=1 python3 mock.py   # 첫 쪽(이번 호 1 + 지난 호 6)
AR=2/1 FH=260 PAGE=2 python3 mock.py   # 둘째 쪽(9편)
```
- 결과: /tmp/mock/cph_<쪽>_<pc|m>_<비율>.png. bright.jpg는 /tmp/mock/에 있어야 한다(밝은 그림 시험용).
- form.html: 글쓰기 칸 글자 수 안내 견본(/tmp/pst의 Pretendard 사용).
- 정한 내용은 프로젝트 문서 「claude/HNF_큐레이션_설계.md」.
