<!-- ?php
declare(strict_types=1);
class BankAccount
{
    private float $balance;
    public string $owner;
    public function __construct(string $owner, float $balance = 0)
    {
        $this->owner = $owner;
        $this->balance = $balance;
        echo "បើកគណនីសម្រាប់ {$owner}" . PHP_EOL;
    }
    public function __destruct()
    {
        echo "បិទ Object របស់ {$this->owner}" . PHP_EOL;
    }
}
    $acc = new BankAccount("Mutta", 100);
    unset($acc); // ហៅ __destruct()
?> -->
<?php
declare(strict_types=1);

class BankAccount
{
    private float $balance = 0;
    private array $history = [];
    public function __construct(public readonly string $accountNo) {}
    public function deposit(float $amount): void
​​​    {
        if ($amount <= 0) {
        throw new InvalidArgumentException("ចំនួនប្រាក់ត្រូវតែធំជាង 0");
        }
    $this->balance += $amount;
    $this->log(" ដាក់ប្រាក់", $amount);
    }
    public function withdraw(float $amount): void
    {
    if ($amount > $this->balance) {
    throw new RuntimeException("សមតុល្យ​មិនគ្រប់គ្រាន់");
}
$this->balance -= $amount;
$this->log("ដកប្រាក់", $amount);
}
public function getBalance(): float
{
return $this->balance;
}
private function log(string $type, float $amount): void
{
$this->history[] = date('Y-m-d H:i') . " {$type} \${$amount}";
}
}
$acc = new BankAccount("001-234-567");
$acc->deposit(500);
$acc->withdraw(120);
echo $acc->getBalance();      
// 380
// $acc->balance = 999;      
// Error: Cannot access private property;