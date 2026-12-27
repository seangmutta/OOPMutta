<?php
declare(strict_types=1);
class Counter
{
public private(set) int $count = 0;
public function increment(): void
{
$this->count++;
}
}
$c = new Counter();
$c->increment();
echo $c->count;    
// 1  ( ន ន)
// $c->count = 10; // Error (កែមិនបាន)
//• private៖ អាចចូលប្រើប្រាស់បាន តែនៅក្នុង Class តែមួយប៉ុណ្ណោះ។ សូម្បីតែ Class កូន (Child Class) ដែលស្នងមរតក (extends) ពីវា ក៏មិនអាចហៅប្រើ ឬកែប្រែបានដែរ។
//• protected៖ អាចចូលប្រើប្រាស់បាននៅក្នុង Class តែមួយ និង Class កូន (Child Class) ដែលស្នងមរតក (extends) ពីវា ប៉ុន្តែនៅតែការពារមិនឱ្យអ្នកខាងក្រៅ Class ចូលប្រើដោយផ្ទាល់បានដដែល។
