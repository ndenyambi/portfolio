<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Data.php';

class ResumeController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Resume - Nfor Nde Nyambi',
            'personal' => Data::getPersonalInfo(),
            'socials' => Data::getSocials(),
            'education' => Data::getEducation(),
            'experience' => Data::getExperience(),
            'skills' => Data::getSkills(),
            'currentPage' => 'resume'
        ];

        $this->view('resume', $data);
    }
}
