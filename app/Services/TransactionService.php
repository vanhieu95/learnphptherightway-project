<?php

declare(strict_types=1);

namespace App\Services;

use DateTime;

class TransactionService
{
  public static function getTransaction(array $transaction): array
  {
    [$date, $checkNumber, $description, $amount] = $transaction;

    $date = DateTime::createFromFormat('m/d/Y', $date)->format('Y-m-d');
    $checkNumber = (int) $checkNumber ?? null;
    $amount = (float) str_replace(['$', ','], '', $amount);

    return [$date, $checkNumber, $description, $amount];
  }

  public static function formatDollarAmount(float $amount): string
  {
    $isNegative = $amount < 0;

    return ($isNegative ? '-' : '') . '$' . number_format(abs($amount), 2);
  }

  public static function formatDate(string $date): string
  {
    return date('M j, Y', strtotime($date));
  }

  public static function calculateTotals(array $transactions): array
  {
    $totals = [
      'netTotal' => 0,
      'totalIncome' => 0,
      'totalExpense' => 0,
    ];

    foreach($transactions as $transaction) {
      $totals['netTotal'] += $transaction['amount'];

      if ($transaction['amount'] >= 0) {
        $totals['totalIncome'] += $transaction['amount'];
      } else {
        $totals['totalExpense'] += $transaction['amount'];
      }
    }

    return $totals;
  }
}