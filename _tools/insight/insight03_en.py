"""HNF 인사이트 3호 영문판 (2026-12-18). 실행하면 insight03_en.json → insight03_en.php가 글 498 영문 칸에 넣음."""
import json

D = dict(
title_en="Thinking for Ourselves and Learning Slowly in the Age of AI",
author_en="Dami Bang (Head, Research & Development Division, Institute for Humanity & Future; Professor, Catholic College, The Catholic University of Korea)",
summary_en="Reports from students today are smoothly written, but it is hard to find each student’s own thinking in them. Even in assignments with no right answer, students seek AI’s confirmation. It is time for learning that is a little slower, in which students think for themselves.",
quote_en="Writing like that takes time. And I believe that time is exactly the time in which we learn.",
tags_en="#SlowLearning #FoundationalLearning #UniversityEducation #AIEthicsPrinciples #ThinkingForOneself",
body_en="""## Reports That Do Not Show the Student’s Thinking

> The reports my students hand in today are quite different from those of a few years ago. The older reports were rough. The sentences were clumsy and terms were often used wrongly, but I could see where each student had got stuck and what they had wrestled with. Today’s reports are smoothly written and neatly organized. Yet as I read them, they all start to sound alike, and I rarely find an idea that belongs to that student alone.

There is something I always tell my students in class: even if your sentences or your use of terms are a bit awkward, write a report that contains your own thinking. Lately, though, that request does not seem to mean much. When I ask students to explain the report they wrote, many seem to struggle. Quite a few even come with a script prepared in advance and read from it. In reports that are meant to have no right answer, where students are simply asked to write down their own thoughts, they still seem to check with AI whether their thinking is correct, and that saddens me. Of course, I share some of the responsibility, having graded only on how polished the final product was.

## What It Means to Learn Slowly

According to the OECD Digital Education Outlook 2026, published this January, when tasks are handed over to AI without pedagogical guidance, students may perform better, but there are no real learning gains. The report also warns that offloading cognitive tasks to chatbots creates a risk of metacognitive laziness.

Studying has always taken time. You get stuck while reading, rewrite the same sentence several times, and sometimes realize that your first idea was wrong. I believe it is during this time that our thinking takes shape. What I mean by slow learning is not skipping this process. Even if you use AI, read and write on your own first, and then use it.

Students who have sorted out their own ideas first compare AI’s answer with what they think and weigh the two. Without that step, it is easy to take AI’s answer as one’s own conclusion. Perhaps this is why students keep seeking AI’s confirmation.

## Reading the Ministry of Education’s Draft

On December 16, the Ministry of Education released a draft of its Ethical Principles for Artificial Intelligence in Education (2026). The draft states that educators should guarantee opportunities for foundational learning to be done without AI and for human interaction. It also calls for guarding against excessive reliance on AI and respecting learners’ opportunities to think and inquire for themselves. The University AI Use Ethics Guidelines, prepared by the Ministry of Education and the Korean Council for University Education, likewise name academic integrity first among their five core principles, and encourage students to use AI as a collaborator that broadens their own thinking and learning.

Even after reading the draft, however, I am still not sure what this foundational learning without AI actually is. In the end, teachers will have to decide in the classroom, and even within the same subject, its scope will inevitably differ by student and by stage of learning. I hope the final version will address this more concretely, in a way that respects teachers’ judgment.

## What We Can Do in Class

I intend to keep asking students to explain the reports they wrote. Even if they find it hard at first, explaining in their own words reveals what they understand and what they do not. That is something I cannot learn just by reading the report. Asking for a first draft along with the revised version could also help, since it shows how a student’s thinking has changed.

Above all, I think we need to tell students first that it is all right to be wrong. Only by voicing their own ideas, getting things wrong, and revising them will they be able to say what they think without checking with AI. I will keep asking my students to write reports that contain their own thinking, even if a little awkwardly. Writing like that takes time. And I believe that time is exactly the time in which we learn.""",
refs_en="""Kim, J.M., & Yoo, G.S. (2026). University AI use ethics guidelines [in Korean]. Korean Council for University Education. https://www.moe.go.kr/boardCnts/viewRenew.do?boardID=333&boardSeq=107002&lev=0&m=0303
Ministry of Education. (2026, December 16). Release of the draft revision of the Ethical Principles for Artificial Intelligence in Education [in Korean]. https://www.moe.go.kr/boardCnts/viewRenew.do?boardID=294&boardSeq=108103&lev=0&m=020402
OECD. (2026). OECD digital education outlook 2026: Exploring effective uses of generative AI in education. OECD Publishing. https://doi.org/10.1787/062a7394-en""",
)
json.dump(D, open('insight03_en.json', 'w', encoding='utf-8'), ensure_ascii=False)
print(len(D['body_en']))
