<?php
declare(strict_types=1);
class Course
{
public function __construct(
public string $title,
public int $hours = 30,
public float $fee = 0.0,
public bool $online = false,
) {}
}
$php = new Course(
title: "Advance PHP 8 OOP",
fee: 120,
online: true,     
// រំលង $hours ដោយប្រើតម្លៃលំនាំដើម
);
echo "{$php->title} - {$php->hours}h - \${$php->fee}";