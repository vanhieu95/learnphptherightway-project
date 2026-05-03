<?php

declare(strict_types=1);

namespace App\Models;

use App\Model;

class Transaction extends Model
{
  public function create(
    string $date,
    ?int $checkNumber,
    string $description,
    float $amount,
  ): int
  {
    $stmt = $this->db->prepare(
      'INSERT INTO transactions (date, check_number, description, amount, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())'
    );

    $stmt->execute([$date, $checkNumber, $description, $amount]);

    return (int) $this->db->lastInsertId();
  }

  public function findAll(): array
  {
    $stmt = $this->db->query('SELECT date, check_number, description, amount FROM transactions');
    return $stmt->fetchAll();
  }
}