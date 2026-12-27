<?php
//CLASS
    declare(strict_types=1);
    class Customer
    {
    public int $id;
    public string $name;
    public ?string $phone = null;   //  អាចជា string ឬ null
    public array $orders = [];
    }
    
?>