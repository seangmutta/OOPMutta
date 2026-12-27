<?php
declare(strict_types=1);

class Employee {
    // កំណត់ salary ជា private ដើម្បីការពារមិនឱ្យកែប្រែដោយផ្ទាល់
    private float $salary;

    public function __construct(float $salary) {
        $this->salary = $salary;
    }

    // Method សម្រាប់ដំឡើងប្រាក់ខែ ដោយមិនអនុញ្ញាតឱ្យលើស ៥០%
    public function raise(float $percent): void {
        if ($percent <= 0) {
            echo "ភាគរយដំឡើងត្រូវតែធំជាង ០%!<br>";
            return;
        }

        if ($percent > 50) {
            echo "មិនអនុញ្ញាតឱ្យដំឡើងប្រាក់ខែលើសពី ៥០% ទេ!<br>";
            return;
        }

        $this->salary += $this->salary * ($percent / 100);
        echo "ដំឡើងប្រាក់ខែ {$percent}% បានជោគជ័យ!<br>";
    }

    // Getter សម្រាប់ទាញយកប្រាក់ខែមកបង្ហាញ
    public function getSalary(): float {
        return $this->salary;
    }
}

// --- ការសាកល្បងប្រើប្រាស់ ---
$emp = new Employee(500);
$emp->raise(60); // នឹងបង្ហាញសារមិនអនុញ្ញាត (លើស ៥០%)
$emp->raise(20); // ដំឡើង ២០% បានជោគជ័យ
echo "ប្រាក់ខែបច្ចុប្បន្ន៖ $" . $emp->getSalary(); // លទ្ធផល៖ $600
?>
