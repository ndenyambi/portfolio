<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Data.php';

class ContactController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Contact - Nfor Nde Nyambi',
            'personal' => Data::getPersonalInfo(),
            'socials' => Data::getSocials(),
            'currentPage' => 'contact'
        ];

        $this->view('contact', $data);
    }

    public function submit()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request method'], 405);
        }

        // Get POST data
        $input = json_decode(file_get_contents('php://input'), true);

        $name = htmlspecialchars(trim($input['name'] ?? ''));
        $email = htmlspecialchars(trim($input['email'] ?? ''));
        $subject = htmlspecialchars(trim($input['subject'] ?? ''));
        $message = htmlspecialchars(trim($input['message'] ?? ''));

        // Validation
        if (empty($name) || empty($email) || empty($subject) || empty($message)) {
            $this->json(['success' => false, 'message' => 'All fields are required'], 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->json(['success' => false, 'message' => 'Invalid email address'], 400);
        }

        // Send email
        $to = 'nfor.nde@ndetek.com';
        $emailSubject = "Portfolio Contact: {$subject}";
        $emailBody = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}";
        $headers = "From: {$email}\r\nReply-To: {$email}";

        if (mail($to, $emailSubject, $emailBody, $headers)) {
            $this->json(['success' => true, 'message' => 'Message sent successfully!']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to send message. Please try again.'], 500);
        }
    }
}
