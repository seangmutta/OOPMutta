<?php
declare(strict_types=1);

class User
{
    private string $email;

    public function __construct(
        public string $firstName,
        public string $lastName,
        string $email,
    ) {
        $this->setEmail($email);
    }

    public function setEmail(string $value): void {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Email មិនត្រឹមត្រូវ");
        }
        $this->email = strtolower($value);
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getFullName(): string {
        return "{$this->firstName} {$this->lastName}";
    }
}

$u = new User("Sok", "Dara", "DARA@Example.com");
echo $u->getEmail() . "<br>"; // dara@example.com
echo $u->getFullName();        // Sok Dara
