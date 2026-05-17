<?php

    class User {
        private PDO $db;

        public function __construct()
        {
            $this->db = Database::connect();
        }

        public function findByEmail($email)
        {
            $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);

            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }

?>