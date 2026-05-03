<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\Models\Transaction;
use App\Services\TransactionService;
use App\View;

class TransactionController
{
  public function index(): View
    {
      $transaction = new Transaction();
      $transactions = $transaction->findAll();

      $totals = TransactionService::calculateTotals($transactions);

      return View::make('transactions', [
        'transactions' => $transactions,
        'totals' => $totals,
      ]);
    }
}