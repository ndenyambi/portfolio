<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Data.php';

class ServicesController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Services - Nfor Nde Nyambi',
            'personal' => Data::getPersonalInfo(),
            'socials' => Data::getSocials(),
            'services' => Data::getServices(),
            'currentPage' => 'services'
        ];

        $this->view('services', $data);
    }
}
