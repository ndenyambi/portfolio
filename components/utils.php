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

$experience = array(
    [
        'position' => 'CEO / Software Engineer',
        'year' => 'Jul 2021 - Present',
        'company' => 'NdeTek',
        'description' => "Leading NdeTek, a startup focused on bringing technology to Africa, starting with Cameroon. Driving strategic planning, business development, and overall operations. Leveraging emerging technologies to develop scalable solutions tailored to local needs. Collaborating with communities, universities, and businesses to foster digital literacy and entrepreneurship. Committed to revolutionizing Africa's tech sector and empowering individuals and businesses. Join us on this exciting journey of transformation.",
    ],

    [
        'position' => 'Coordinator at ODC Buea',
        'year' => 'Apr - Aug, 2023',
        'company' => 'Orange Digital Center (ODC) Buea',
        'description' => "Led 1-month internship program in fullstack web development. Organized activities, guided participants, and ensured program execution. Facilitated hackathons and coding battles, fostering creativity and problem-solving. Completed web development projects, refining technical expertise. Worked with HTML 5, CSS 3, JavaScript, React.js, Node.js, and MongoDB. Contributed to robust and scalable web applications, optimizing performance and user experiences. ODC Buea experience fueled passion for impactful solutions and solidified career path as a fullstack software engineer.",
    ],

    [
        'position' => 'React Native Intern at MickMaq | Building Ecommerce Mobile App',
        'year' => 'Jan - Jul, 2023',
        'company' => 'MICKmaq LLC',
        'description' => "React Native Intern at MickMaq, actively involved in the development of an ecommerce mobile app. Applied skills gained from completing a comprehensive React Native course on Udemy. Collaborated remotely using React Native, Typescript, Git, Bitbucket, and Jira to deliver high-quality code and meet project milestones. Contributed to creating a seamless user experience and driving app functionality. Passionate about leveraging technology to create innovative solutions that enhance the ecommerce industry.",
    ],

    [
        'position' => 'Backend Laravel Developer Intern at Opuvia',
        'year' => 'Jul - Oct, 2022',
        'company' => 'Opuvia, Douala',
        'description' => "Served as a Backend Laravel Developer Intern at Opuvia, actively contributing to the development of backend systems. Leveraged my skills and knowledge gained from hands-on experience and coursework in Laravel development. Collaborated with the team to deliver efficient and scalable solutions. Worked with PHP, Laravel, Git, and Trello to ensure smooth project execution and meet objectives. Committed to driving excellence in backend development and supporting Opuvia's mission to deliver innovative solutions.",
    ],
    [
        'position' => "Web Development Intern at O'prime Inc",
        'year' => 'Sep -  Oct, 2021',
        'company' => "O'Prime, Douala",
        'description' => "Completed a 1-month internship at O'prime Inc, gaining valuable experience in web development. Collaborated with the team to create dynamic and responsive websites. Utilized HTML, CSS, JavaScript and PHP to build a paper web application that contained past exam papers for institutions in Cameroon. Assisted in database management and integration using MySQL. Contributed to testing, debugging, and optimizing website performance. This internship at O'prime Inc enhanced my skills and provided hands-on experience in the field of web development."
    ],
);

$services = array(
    [
        'title' => 'Web Application Development',
        'icon' => 'code-alt',
        'description' => 'Offer end-to-end web application development services using modern technologies and frameworks such as React.js, Next.js, Node.js, and Laravel. Develop custom solutions tailored to clients\' specific needs and requirements.',
    ],
    [
        'title' => 'Front-end Development',
        'icon' => 'desktop',
        'description' => 'Provide front-end development services, creating responsive and user-friendly interfaces. Utilize HTML5, CSS3, JavaScript, and frameworks like React.js to build engaging and interactive web experiences.',
    ],
    [
        'title' => 'Back-end Development',
        'icon' => 'server',
        'description' => 'Offer back-end development services, building robust and scalable server-side solutions using technologies like Node.js, Nest.js, and Laravel. Develop APIs, implement database integrations, and handle server-side logic.',
    ],
    [
        'title' => 'Full-stack Development',
        'icon' => 'code-alt',
        'description' => 'Provide comprehensive full-stack development services, taking care of both front-end and back-end aspects of web application development. Offer a seamless end-to-end development experience for clients.',
    ],
    [
        'title' => 'E-commerce Development',
        'icon' => 'cart',
        'description' => 'Specialize in developing e-commerce solutions, utilizing platforms such as WordPress, Magento, or custom-built solutions. Create secure and feature-rich online stores, integrating payment gateways, inventory management, and order processing systems.',
    ],
    [
        'title' => 'Database Design and Optimization',
        'icon' => 'data',
        'description' => 'Offer expertise in database design and optimization, ensuring efficient and scalable data storage solutions. Utilize technologies like MySQL and MongoDB to design and optimize databases for high performance.',
    ],
    [
        'title' => 'Version Control and Collaboration',
        'icon' => 'git-branch',
        'description' => 'Provide guidance and support in implementing version control systems like Git, GitHub, GitLab, or Bitbucket. Help clients streamline their development processes, improve collaboration, and ensure code quality.',
    ],
    [
        'title' => 'Pentesting & Hacking',
        'icon' => 'shield',
        'description' => 'Offer penetration testing & hacking services to identify and address security vulnerabilities within web applications, networks, or systems. Conduct thorough assessments, vulnerability scanning, and ethical hacking to enhance clients\' security posture and protect against potential threats.',
    ],
    [
        'title' => 'Microsoft Office',
        'icon' => 'file',
        'description' => 'Provide support and expertise in office work using Microsoft Word and Excel. Assist clients with document formatting, template creation, data analysis, and spreadsheet management.',
    ],
);
