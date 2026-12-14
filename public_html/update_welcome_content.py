import re

vcec_logo = "https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827"
path = 'F:/vcee/resources/views/welcome.blade.php'

with open(path, 'r', encoding='utf-8') as f:
    c = f.read()

# Replace Modern Institute fallback
c = c.replace("'Modern Institute'", "'VCEC - Vidhyarthi Career Education Center'")
c = c.replace("'Welcome to our official institute website.'", "'Welcome to VCEC - Vidhyarthi Career Education Center. Comprehensive coaching for academic and career excellence.'")

# Replace hero fallbacks
c = c.replace("'Build Skills That Shape Your Future'", "'Build Your Career & Academic Excellence with VCEC'")
c = c.replace(
    "'Learn with expert mentors, practical classes and career-focused programs designed to help every student grow with confidence.'",
    "'Vidhyarthi Career Education Center (VCEC) empowers students with concept-driven coaching, dedicated mentorship, and rigorous preparation for academic and competitive success.'"
)

# Replace counter fallbacks
c = c.replace("'Learners successfully trained'", "'Students coached for academic & competitive success'")
c = c.replace("'Batches across multiple programs'", "'Specialized batches across foundation & career programs'")
c = c.replace("'Students Placed'", "'Exam Success Rate'")
c = c.replace("'Learners placed in growing companies'", "'Consistent top ranks in board & competitive examinations'")
c = c.replace("'500+'", "'98%'")
c = c.replace("'1000+'", "'1500+'")
c = c.replace("'30+'", "'40+'")
c = c.replace("'4.9/5'", "'4.9/5'")

# Replace mission
c = c.replace(
    "'Our mission is to make premium competitive exam preparation accessible, concept-driven, and highly rewarding.'",
    "'Our mission at VCEC is to deliver high-quality, concept-focused education that inspires students to achieve top academic results and build lifelong career foundations.'"
)

# Replace about fallbacks
c = c.replace(
    "'Education that builds confidence, clarity and top scores'",
    "'Education that Builds Confidence, Conceptual Clarity & Top Scores'"
)
c = c.replace(
    "'We provide focused education, conceptual mentorship, and continuous performance tracking. Our academic roadmap helps students build solid foundations and achieve their targeted entrance ranks.'",
    "'At VCEC (Vidhyarthi Career Education Center), we provide structured learning, individual mentorship, and continuous performance tracking. Our proven academic roadmap helps students build strong fundamentals and achieve outstanding results.'"
)

# Replace point fallbacks
c = c.replace("'Concept-focused regular lectures'", "'Concept-driven interactive classroom sessions'")
c = c.replace("'Dedicated doubt solving & test series'", "'Personalized doubt clearing & weekly test series'")
c = c.replace("'Continuous performance tracking & feedback'", "'Detailed performance analytics & parent-teacher guidance'")

# Replace watch heading
c = c.replace(
    "'Experience classroom learning at our campus'",
    "'Experience Quality Education at VCEC Campus'"
)

with open(path, 'w', encoding='utf-8') as f:
    f.write(c)

print("Updated welcome.blade.php successfully!")

