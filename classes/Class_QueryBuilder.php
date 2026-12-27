<?php
declare(strict_types=1);

class QueryBuilder
{
    private array $parts = [];
    
    public function select(string ...$cols): static
    {
        $this->parts[] = "SELECT " . implode(", ", $cols);
        return $this;
    }
    
    public function from(string $table): static
    {
        $this->parts[] = "FROM {$table}";
        return $this;
    }
    public function where(string $condition): static
    {
        $this->parts[] = "WHERE {$condition}";
        return $this;
    }
    public function toSql():string
    {
        return implode(" ",$this->parts);
    }
}
echo (new QueryBuilder())
    ->select("id","name")
    ->from("students")
    ->where("gender ='F' ")
    ->toSql();//for print
//SELECT id. name FROM students WHERE gender = 'F'