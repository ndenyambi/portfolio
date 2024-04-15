<?php

function calculateAge(string $dateOfBirth)
{
    $dob = DateTime::createFromFormat('d-m-Y', $dateOfBirth);
    if (!$dob) {
        return false;
    }
    $now = new DateTime();
    $age = $now->diff($dob)->y;
    return $age;
}

$socials = array(
    'twitter-x' =>  "https://x.com/ndetek22",
    'facebook' =>  "https://www.facebook.com/ndetek237/",
    'whatsapp' =>  "https://wa.me/message/LDXTJWXB4NVCP1",
    'linkedin' => "https://www.linkedin.com/in/ndetek",
    'github' =>  "https://github.com/xinodeprinz",
);

$skills = array(
    "HTML 5" => 100,
    "CSS 3 / Bootstrap / Tailwind CSS" => 95,
    "JavaScript / TypeScript" => 95,
    "Python / Machine Learning" => 70,
    "C/C++" => 70,
    "Java" => 65,
    "React.js / Next.js" => 90,
    "Node.js / Express.js / Nest.js" => 90,
    "PHP / Laravel" => 90,
    "MySQL" => 95,
    "MongoDB" => 90,
    "Git / GitHub / GitLab / BitBucket" => 90,
    "WordPress" => 80,
    "Hacking" => 50,
);

$hobbies = array(
    [
        'name' => 'Eating',
        'icon' => 'restaurant-fill',
        'color' => '#FF6347'
    ],
    [
        'name' => 'Watching Movies',
        'icon' => 'movie-2-fill',
        'color' => '#FFD700'
    ],
    [
        'name' => 'Video Games',
        'icon' => 'gamepad-fill',
        'color' => '#32CD32'
    ],
    [
        'name' => 'Athletics',
        'icon' => 'run-fill',
        'color' => '#1E90FF'
    ]
);

$education = array(
    [
        'certificate' => 'Bachelor of Technology, Software Engineering',
        'year' => '2020 - 2023',
        'grade' => 'CGPA: 3.24/4',
        'institution' => 'College of Technology, University of Buea',
        'description' => "During my time at the University of Buea, I served as a Coordinator at the Orange Digital Center (ODC) Buea, leading a 1-month internship program in fullstack web development. I organized activities, guided participants, and ensured smooth execution. I actively engaged in hackathons and coding battles, enhancing my creativity, teamwork, and problem-solving skills. I completed various web development projects individually and collaboratively, refining my technical expertise and understanding of software development principles. I also pursued internships at O'prime Inc (1 month) and Opuvia (2 months), gaining valuable experience in web development and contributing to the creation of robust and scalable web applications. These experiences have shaped my career as a fullstack software engineer, fueling my passion for impactful solutions.During my time at the University of Buea, I served as a Coordinator at the Orange Digital Center (ODC) Buea, leading a 1-month internship program in fullstack web development. I organized activities, guided participants, and ensured smooth execution. I actively engaged in hackathons and coding battles, enhancing my creativity, teamwork, and problem-solving skills. I completed various web development projects individually and collaboratively, refining my technical expertise and understanding of software development principles. I also pursued internships at O'prime Inc (1 month) and Opuvia (2 months), gaining valuable experience in web development and contributing to the creation of robust and scalable web applications. These experiences have shaped my career as a fullstack software engineer, fueling my passion for impactful solutions.",
    ],
    [
        'certificate' => 'GCE Advanced Level',
        'year' => '2018 - 2020',
        'grade' => 'Points: 21/25',
        'institution' => 'College Bilingue Intellexi, Dschang',
        'description' => "During high school, I excelled in science subjects (Mathematics, Physics, Chemistry, Biology, and ICT). Achieved outstanding results in GCE Advanced level exams with 21/25 points.
                        Engaged in STEM Club, conducting experiments and fostering innovation. Represented school in Science Olympiad, showcasing knowledge in math and sciences.
                        Participated in ICT Society, gaining skills in programming, databases, and hardware. Explored technology through workshops and seminars.
                        High school experience cultivated curiosity, critical thinking, and problem-solving skills. Solid scientific foundation and tech exposure shaped my path as a software engineer.",
    ],

    [
        'certificate' => 'GCE Ordinary Level',
        'year' => '2013 - 2018',
        'grade' => 'Points: 15/30',
        'institution' => 'Government Bilingual High School, Ndop',
        'description' => "During my secondary education, I completed a 5-year program focused on general education with an emphasis on science subjects. 
                        Engaged in Science Club, conducting hands-on experiments and scientific projects. Deepened understanding of scientific concepts and developed critical thinking skills.
                        Member of Mathematics Society, exploring mathematical concepts beyond the standard curriculum. Honed analytical skills and logical reasoning through problem-solving activities and competitions.
                        Served in Student Council, representing the student body and contributing to the school community. Developed leadership, teamwork, and communication skills.
                        Secondary education provided a strong foundation across disciplines, nurturing curiosity and passion for learning. Activities and societies enriched educational experience, fostering personal growth for future academic and professional endeavors.",
    ]
);
