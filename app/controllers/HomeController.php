<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Data.php';

class HomeController extends BaseController
{
    public function index()
    {
        $data = [
            'personal' => Data::getPersonalInfo(),
            'socials' => Data::getSocials(),
            'skills' => Data::getSkills(),
            'services' => Data::getServices(),
            'experience' => Data::getExperience(),
            'currentPage' => 'home'
        ];

        $this->view('home', $data);
    }
}
