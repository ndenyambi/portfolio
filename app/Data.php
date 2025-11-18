<?php

class Data
{
    public static function getPersonalInfo()
    {
        return [
            'name' => 'Nfor Nde Nyambi',
            'title' => 'Fullstack Software Engineer',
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

    public static function getEducation()
    {
        return [
            [
                'certificate' => 'M.Tech in Software Engineering',
                'year' => '2024 - 2026',
                'grade' => 'CGPA: N/A',
                'institution' => 'College of Technology, University of Buea',
                'description' => "During my time at the University of Buea, I served as a Coordinator at the Orange Digital Center (ODC) Buea, leading a 1-month internship program in fullstack web development. I organized activities, guided participants, and ensured smooth execution. I actively engaged in hackathons and coding battles, enhancing my creativity, teamwork, and problem-solving skills."
            ],
            [
                'certificate' => 'B.Tech in Software Engineering',
                'year' => '2020 - 2023',
                'grade' => 'CGPA: 3.24/4',
                'institution' => 'College of Technology, University of Buea',
                'description' => "During my time at the University of Buea, I served as a Coordinator at the Orange Digital Center (ODC) Buea, leading a 1-month internship program in fullstack web development. I organized activities, guided participants, and ensured smooth execution. I actively engaged in hackathons and coding battles, enhancing my creativity, teamwork, and problem-solving skills."
            ],
            [
                'certificate' => 'GCE Advanced Level',
                'year' => '2018 - 2020',
                'grade' => 'Points: 21/25',
                'institution' => 'College Bilingue Intellexi, Dschang',
                'description' => "During high school, I excelled in science subjects (Mathematics, Physics, Chemistry, Biology, and ICT). Achieved outstanding results in GCE Advanced level exams with 21/25 points."
            ],
            [
                'certificate' => 'GCE Ordinary Level',
                'year' => '2013 - 2018',
                'grade' => 'Points: 15/30',
                'institution' => 'Government Bilingual High School, Ndop',
                'description' => "During my secondary education, I completed a 5-year program focused on general education with an emphasis on science subjects."
            ]
        ];
    }

    public static function getExperience()
    {
        return [
            [
                'position' => 'CEO / Software Engineer',
                'year' => 'Jul 2021 - Present',
                'company' => 'NdeTek',
                'description' => "Leading NdeTek, a startup focused on bringing technology to Africa, starting with Cameroon. Driving strategic planning, business development, and overall operations."
            ],
            [
                'position' => 'Coordinator at ODC Buea',
                'year' => 'Apr - Aug, 2023',
                'company' => 'Orange Digital Center (ODC) Buea',
                'description' => "Led 1-month internship program in fullstack web development. Organized activities, guided participants, and ensured program execution."
            ],
            [
                'position' => 'React Native Intern at MickMaq',
                'year' => 'Jan - Jul, 2023',
                'company' => 'MICKmaq LLC',
                'description' => "React Native Intern at MickMaq, actively involved in the development of an ecommerce mobile app using React Native and TypeScript."
            ],
            [
                'position' => 'Backend Laravel Developer Intern',
                'year' => 'Jul - Oct, 2022',
                'company' => 'Opuvia, Douala',
                'description' => "Served as a Backend Laravel Developer Intern at Opuvia, actively contributing to the development of backend systems."
            ],
            [
                'position' => 'Web Development Intern',
                'year' => 'Sep - Oct, 2021',
                'company' => "O'Prime, Douala",
                'description' => "Completed a 1-month internship at O'prime Inc, gaining valuable experience in web development."
            ],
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
