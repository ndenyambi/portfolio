<?php

class Data
{
    public static function getPersonalInfo()
    {
        return [
            'name' => 'Nfor Nde Nyambi',
            'title' => 'Senior Software Engineer',
            'birthday' => '30-08-2003',
            'phone' => '+237 675-874-066',
            'email' => 'nfor.nde@ndetek.com',
            'city' => 'Buea, Cameroon',
            'website' => 'https://ndetek.com',
            'degree' => 'Bachelor of Technology',
            'freelance' => 'Available',
            'image' => '/assets/img/nde.jpeg',
            'resume' => '/assets/docs/nfor_nde_resume.pdf'
        ];
    }

    public static function getSocials()
    {
        return [
            // 'twitter-x' => 'https://x.com/ndetek22',
            'facebook' => 'https://www.facebook.com/ndetek237/',
            'whatsapp' => 'https://wa.me/message/LDXTJWXB4NVCP1',
            'linkedin' => 'https://www.linkedin.com/in/ndetek',
            'github' => 'https://github.com/xinodeprinz',
        ];
    }

    public static function getSkills()
    {
        return [
            'HTML 5' => 100,
            'CSS 3 / Bootstrap / Tailwind CSS' => 95,
            'JavaScript / TypeScript' => 95,
            'Python / Machine Learning' => 70,
            'C/C++' => 70,
            'Java' => 65,
            'React.js / Next.js' => 90,
            'Node.js / Express.js / Nest.js' => 90,
            'PHP / Laravel' => 90,
            'MySQL' => 95,
            'MongoDB' => 90,
            'Git / GitHub / GitLab / BitBucket' => 90,
            'WordPress' => 80,
            'Hacking' => 50,
        ];
    }

    public static function getExperience()
    {
        return [
            [
                'position' => 'Frontend Developer',
                'year' => 'Jun 2025 – Present',
                'company' => 'Yaakyi, United Kingdom',
                'description' => "Developing modern interfaces using Next.js, TypeScript, and Tailwind CSS. Collaborating with cross-functional teams via Slack and Jira while integrating Strapi for dynamic content delivery with GitLab version control."
            ],
            [
                'position' => 'Chief Executive Officer',
                'year' => 'Feb 2024 – Present',
                'company' => 'NdeTek, Buea Cameroon',
                'description' => "Managing a team of 7 and leading full-stack technology initiatives to improve digital innovation in Cameroon, especially within education."
            ],
            [
                'position' => 'Frontend Developer',
                'year' => 'Jul 2023 – Present',
                'company' => 'Wandaprep, Buea Cameroon',
                'description' => "Building and improving the front-end for an educational platform using Next.js and Tailwind CSS, with backend contributions using NestJS and PostgreSQL. Provided training for interns in WordPress and fullstack development."
            ],
            [
                'position' => 'Assistant Lecturer',
                'year' => 'Oct 2024 – Feb 2025',
                'company' => 'University of Buea, Cameroon',
                'description' => "Assisted with teaching undergraduate Software Engineering courses including ICT100, COT201, and COT309, in both theoretical and hands-on sessions."
            ],
            [
                'position' => 'Full Stack Engineer',
                'year' => 'Jun – Oct 2024',
                'company' => 'Zinger Systems, Buea Cameroon',
                'description' => "Maintained HubSpot-based web systems and contributed to MERN stack applications for US-based clients. Led a 6-member team building a next-gen school management platform (Academia V2)."
            ],
            [
                'position' => 'Web Developer',
                'year' => 'Jun – Aug 2024',
                'company' => 'AECO, Douala Cameroon',
                'description' => "Rebuilt AECO Education website using Next.js and Tailwind. Delivered company marketing site using WordPress."
            ],
            [
                'position' => 'Assistant Coordinator',
                'year' => 'Apr – Aug 2023',
                'company' => 'Orange Digital Center, Buea Cameroon',
                'description' => "Assisted in coordinating multiple tech programs, including leading a 1-month fullstack bootcamp using HTML5, CSS3, JavaScript, React, Node.js, and TypeScript."
            ],
            [
                'position' => 'React Native Intern',
                'year' => 'Jan – Jul 2023',
                'company' => 'MICKmaq LLC',
                'description' => "Worked with a distributed team across the US, India, and Cameroon to develop an E-commerce mobile application using React Native and TypeScript."
            ],
            [
                'position' => 'Laravel Intern',
                'year' => 'Jul – Oct 2022',
                'company' => 'OPUVIA, Buea Cameroon',
                'description' => "Built REST APIs with Laravel to power a React-based enterprise management system while participating in key business requirement meetings."
            ],
            [
                'position' => 'Web Developer Intern',
                'year' => 'Sep – Oct 2021',
                'company' => "O'Prime, Douala Cameroon",
                'description' => "Gained foundational web development experience and built the first version of the NdeTek platform supporting students with past exam papers."
            ],
        ];
    }

    public static function getEducation()
    {
        return [
            [
                'certificate' => 'Master of Technology (M.Tech) in Computer Software Engineering',
                'year' => 'Oct 2024 – Dec 2026',
                'grade' => 'CGPA: N/A',
                'institution' => 'University of Buea',
                'description' => "Advanced graduate studies in software engineering with focus on modern software architecture, full-stack systems, and practical teaching responsibilities."
            ],
            [
                'certificate' => 'Bachelor of Technology (B.Tech) in Computer Software Engineering',
                'year' => 'Oct 2020 – Dec 2023',
                'grade' => 'CGPA: 3.24/4',
                'institution' => 'University of Buea',
                'description' => "Hands-on software engineering training including backend and frontend development, working on multiple real-world student projects."
            ],
            [
                'certificate' => 'GCE Advanced Level – Engineering Science',
                'year' => 'Oct 2018 – Aug 2020',
                'grade' => 'Points: 21/25',
                'institution' => 'College Bilingue Intellexi, Dschang',
                'description' => "Engineering and science-focused curriculum including Mathematics, Physics, and ICT."
            ],
            [
                'certificate' => 'GCE Ordinary Level',
                'year' => 'Sep 2013 – Aug 2018',
                'grade' => 'Points: 15/30',
                'institution' => 'Government Bilingual High School, Ndop',
                'description' => "General education with a strong foundation in science subjects."
            ]
        ];
    }



    public static function getServices()
    {
        return [
            [
                'title' => 'Web Application Development',
                'icon' => '🚀',
                'description' => 'End-to-end web application development using modern technologies like React.js, Next.js, Node.js, and Laravel.'
            ],
            [
                'title' => 'Front-end Development',
                'icon' => '🎨',
                'description' => 'Creating responsive and user-friendly interfaces with HTML5, CSS3, JavaScript, and modern frameworks.'
            ],
            [
                'title' => 'Back-end Development',
                'icon' => '⚙️',
                'description' => 'Building robust and scalable server-side solutions using Node.js, Nest.js, and Laravel.'
            ],
            [
                'title' => 'Full-stack Development',
                'icon' => '💻',
                'description' => 'Comprehensive full-stack development services, handling both front-end and back-end development.'
            ],
            [
                'title' => 'E-commerce Development',
                'icon' => '🛒',
                'description' => 'Developing secure e-commerce solutions with payment gateways, inventory management, and order processing.'
            ],
            [
                'title' => 'Database Design',
                'icon' => '🗄️',
                'description' => 'Expertise in database design and optimization using MySQL and MongoDB for high performance.'
            ],
            [
                'title' => 'Version Control',
                'icon' => '🔀',
                'description' => 'Implementing version control systems like Git, GitHub, GitLab to streamline development processes.'
            ],
            [
                'title' => 'Pentesting & Security',
                'icon' => '🔒',
                'description' => 'Penetration testing services to identify and address security vulnerabilities in applications.'
            ],
        ];
    }

    public static function calculateAge($dateOfBirth)
    {
        $dob = DateTime::createFromFormat('d-m-Y', $dateOfBirth);
        if (!$dob) {
            return false;
        }
        $now = new DateTime();
        $age = $now->diff($dob)->y;
        return $age;
    }
}
