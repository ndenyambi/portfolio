<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Data.php';

class AboutController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'About - Nfor Nde Nyambi',
            'personal' => Data::getPersonalInfo(),
            'socials' => Data::getSocials(),
            'skills' => Data::getSkills(),
            'education' => Data::getEducation(),
            'experience' => Data::getExperience(),
            'currentPage' => 'about'
        ];

        $this->view('about', $data);
    }
}
