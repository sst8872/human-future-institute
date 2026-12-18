"""HNF 인사이트 3호 영문판 (2026-12-18). 실행하면 insight03_en.json → insight03_en.php가 글 498 영문 칸에 넣음."""
import json

D = dict(
title_en="Thinking for Ourselves and Learning Slowly in the Age of AI",
author_en="Dami Bang (Head, Research & Development Division, Institute for Humanity & Future; Professor, Catholic College, The Catholic University of Korea)",
summary_en="Students’ reports today read smoothly, but it is hard to find the student’s own thinking in them. Even on assignments with no right answer, students check with AI first. It is time to slow down a little and let students think for themselves.",
quote_en="Writing like that takes time. And I believe that time is where the learning happens.",
tags_en="#SlowLearning #FoundationalLearning #UniversityEducation #AIEthics #ThinkingForOneself",
body_en="""## Reports That Do Not Show the Student’s Thinking

> The reports my students hand in today are quite different from those of a few years ago. The older reports were rough. The sentences were clumsy and terms were often used wrongly, but I could see where each student had got stuck and what they had been thinking about. Today’s reports are smoothly written and neatly organized. Yet as I read them, they all start to sound alike, and I rarely find an idea that belongs to that student alone.

There is something I always tell my students in class: even if your sentences or your use of terms are a bit awkward, write a report that contains your own thinking. Lately, though, that request does not seem to mean much. When I ask students to explain the report they wrote, many seem to struggle. Quite a few even come with a script prepared in advance and read from it. Even on reports with no right answer, where all I ask is that they write down what they think, they seem to check with AI first to see whether their thinking is correct. I find that sad. Of course, I share some of the responsibility, having graded only on how polished the final product was.

## What It Means to Learn Slowly

According to the OECD Digital Education Outlook 2026, published this January, when tasks are handed over to AI without pedagogical guidance, students may perform better, but there are no real learning gains. The report also warns that offloading cognitive tasks to chatbots creates a risk of metacognitive laziness.

Studying has always taken time. You get stuck while reading, rewrite the same sentence several times, and sometimes realize that your first idea was wrong. I believe it is during this time that our thinking takes shape. By slow learning, I mean not skipping this process. Use AI if you like, but read and write on your own first.

Students who have sorted out their own ideas first compare AI’s answer with what they think and weigh the two. Without that step, it is easy to take AI’s answer as one’s own conclusion. Perhaps this is why students keep seeking AI’s confirmation.

## Reading the Ministry of Education’s Draft

On December 16, the Ministry of Education released a draft revision of its ethical principles for AI in education. The draft says that teachers should ensure opportunities for foundational learning without AI and for human interaction. It also calls for guarding against excessive reliance on AI and respecting learners’ opportunities to think and inquire for themselves. The guidelines on the ethical use of AI in universities, prepared by the Ministry of Education and the Korean Council for University Education, likewise name academic integrity first among their five core principles, and encourage students to use AI as a collaborator that broadens their own thinking and learning.

Even after reading the draft, however, I am not sure what this “foundational learning without AI” is supposed to cover. In the end, teachers will have to decide in the classroom, and even within the same subject, its scope will inevitably differ by student and by stage of learning. I hope the final version will address this more concretely, in a way that respects teachers’ judgment.

## What We Can Do in Class

I intend to keep asking students to explain the reports they wrote. Even if they find it hard at first, explaining in their own words reveals what they understand and what they do not. That is something I cannot learn just by reading the report. Asking for a first draft along with the revised version could also help, since it shows how a student’s thinking has changed.

Above all, I think we need to tell students first that it is all right to be wrong. Only by voicing their own ideas, getting things wrong, and revising them will they be able to say what they think without checking with AI. I will keep asking my students to write reports that show their own thinking, even if the writing is a little rough. Writing like that takes time. And I believe that time is where the learning happens.""",
refs_en="""Kim, J.M., & Yoo, G.S. (2026). University AI use ethics guidelines [in Korean]. Korean Council for University Education. https://www.moe.go.kr/boardCnts/viewRenew.do?boardID=333&boardSeq=107002&lev=0&m=0303
Ministry of Education. (2026, December 16). Release of the draft revision of the Ethical Principles for Artificial Intelligence in Education [in Korean]. https://www.moe.go.kr/boardCnts/viewRenew.do?boardID=294&boardSeq=108103&lev=0&m=020402
OECD. (2026). OECD digital education outlook 2026: Exploring effective uses of generative AI in education. OECD Publishing. https://doi.org/10.1787/062a7394-en""",
)
json.dump(D, open('insight03_en.json', 'w', encoding='utf-8'), ensure_ascii=False)
print(len(D['body_en']))
