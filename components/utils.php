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

$socials = [
    'twitter-x' =>  "https://x.com/ndetek22",
    'facebook' =>  "https://www.facebook.com/ndetek237/",
    'whatsapp' =>  "https://wa.me/message/LDXTJWXB4NVCP1",
    'linkedin' => "https://www.linkedin.com/in/ndetek",
    'github' =>  "https://github.com/xinodeprinz",
];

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
