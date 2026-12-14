<?php
require_once __DIR__ . '/Database.php';

class Auth
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function findUserByEmail($email)
    {
        return $this->db->findUserByEmail($email);
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        return $this->db->registerUser($nama, $email, $passwordHash);
    }
}