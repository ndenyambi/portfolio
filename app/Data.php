<?php

class Data
{
    public static function getPersonalInfo()
    {
        return [
            'name' => 'Nfor Nde Nyambi',
            'title' => 'Senior Software Engineer',
            'birthday' => '30-08-2003',
            'phone' => '+237 675 874 066',
            'email' => 'nfornde8@gmail.com',
            'city' => 'Buea, Southwest, Cameroon',
            'website' => 'https://nde.ndetek.com',
            'degree' => 'Master of Technology (MTech)',
            'freelance' => 'Available',
            'image' => '/assets/img/nde.png',
            'resume' => '/assets/docs/nfor_nde_resume.pdf'
        ];
    }

    public static function getSocials()
    {
        return [
            'linkedin' => 'https://linkedin.com/in/nfor-nde/',
            'github' => 'https://github.com/nfor-nde',
            'whatsapp' => 'https://wa.me/237675874066',
        ];
    }

    public static function getSkills()
    {
        return [
            'Next.js' => 95,
            'NestJS' => 90,
            'Laravel' => 92,
            'React Native' => 88,
            'MySQL' => 90,
            'TypeScript' => 92,
            'JavaScript' => 95,
            'PHP' => 94,
            'PostgreSQL' => 85,
            'Tailwind CSS' => 95,
            'Strapi' => 88,
            'MERN Stack' => 90,
            'Git / GitLab / GitHub' => 92,
            'WordPress' => 80
        ];
    }

    public static function getExperience()
    {
        return [
            [
                'position' => 'Lead Full Stack Engineer',
                'year' => 'Feb 2024 – Present',
                'company' => 'NdeTek, Buea, Cameroon',
                'description' => "Lead a 10-person team building NdeTek Papers, a platform now serving 2,500+ university students across 4 universities in Cameroon. Grew the platform's content library to 3,000+ past university CA and exam papers, each paired with proposed solutions. Integrated an AI model to auto-generate paper solutions, cutting content-production turnaround and increasing team efficiency by 30%. Own the full product lifecycle — architecture, frontend, backend, deployment, and team leadership across all active NdeTek projects. Recruit, train, and mentor interns into productive engineering contributors."
            ],
            [
                'position' => 'Full Stack Engineer',
                'year' => 'Jun 2023 – May 2025',
                'company' => 'Yaakyi, United Kingdom (Remote)',
                'description' => "Delivered the Kelanie Designs V2 \"Coming Soon\" page and e-commerce platform, achieving a 60% improvement in site performance and efficiency. Built production frontend features in Next.js, TypeScript, and Tailwind CSS in an Agile workflow with PM, design, and backend teams (Slack, Jira). Integrated Strapi as a headless CMS, giving non-technical stakeholders self-serve control over content — removing engineering as a bottleneck for updates. Standardized the team's version-control workflow on GitLab, improving release consistency."
            ],
            [
                'position' => 'Full Stack Engineer',
                'year' => 'Mar 2022 – Apr 2024',
                'company' => 'Zinger Systems, Buea, Cameroon',
                'description' => "Maintained River Pools' (USA) production website and Lead Rotator app on the MERN stack, supporting a network of 17 franchise locations serving 5,000+ clients. Led a 6-person team, including interns, to build Academia V2, a school management SaaS now adopted by 20+ secondary schools in Cameroon, serving 10,000+ students in total by replacing manual processes for marks, attendance, fees, and results. Mentored interns on the team, building their full stack capabilities while shipping real client products."
            ],
            [
                'position' => 'Full Stack Engineer',
                'year' => 'Oct 2020 – Dec 2022',
                'company' => 'Wandaprep, Buea, Cameroon',
                'description' => "Built and scaled a platform preparing DevOps and Cloud Experts for technical interviews, now used by 1,000+ users across 20 countries. Improved platform performance and load time by 25% through targeted frontend and backend optimizations. Shipped end-to-end features across the stack — Next.js/TypeScript/Tailwind frontend, NestJS/PostgreSQL backend, as part of a cross-functional team with PM and DevOps. Trained and mentored interns in WordPress and full stack web development, expanding the team's delivery capacity."
            ]
        ];
    }

    public static function getEducation()
    {
        return [
            [
                'certificate' => 'Master of Technology (MTech), Computer Software Engineering',
                'year' => '10/2024 – 06/2026',
                'grade' => 'University of Buea',
                'institution' => 'Buea, Cameroon',
                'description' => "Advanced research and practical study in software engineering paradigms, distributed architectures, and machine learning solutions."
            ],
            [
                'certificate' => 'Bachelor of Technology (BTech), Computer Software Engineering',
                'year' => '10/2020 – 06/2023',
                'grade' => 'University of Buea',
                'institution' => 'Buea, Cameroon',
                'description' => "Solid foundation in computer science principles, database systems, software design patterns, and programming methodology."
            ]
        ];
    }

    public static function getServices()
    {
        return [
            [
                'title' => 'Web Application Development',
                'icon' => '🚀',
                'description' => 'End-to-end web application development using modern technologies like Next.js, React, NestJS, and Laravel.'
            ],
            [
                'title' => 'Mobile App Development',
                'icon' => '📱',
                'description' => 'Cross-platform mobile applications using React Native for smooth and highly-performant user experiences.'
            ],
            [
                'title' => 'Backend & API Engineering',
                'icon' => '⚙️',
                'description' => 'Designing and scaling robust server-side infrastructures using NestJS, Laravel, PostgreSQL, and MySQL.'
            ],
            [
                'title' => 'Team Leadership & Mentoring',
                'icon' => '👥',
                'description' => 'Leading engineering teams, establishing best-practice development workflows, and mentoring junior engineers.'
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
