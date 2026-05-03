<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\Exceptions\ErrorUploadLoadFileException;
use App\Models\Transaction;
use App\Services\TransactionService;
use App\View;

class HomeController
{
    public function index(): View
    {
        return View::make('index');
    }

    public function upload()
    {
        $targetFile = STORAGE_PATH . '/' . $_FILES['transactions']['name'] . '-' . time();

        if(move_uploaded_file($_FILES['transactions']['tmp_name'], $targetFile)) {
            $handle = fopen($targetFile, 'r');
            fgetcsv($handle, escape: '');

            while(($line = fgetcsv($handle, escape: '')) !== false) {
                [$date, $checkNumber, $description, $amount] = TransactionService::getTransaction($line);
                $transaction = new Transaction();
                $transaction->create($date, $checkNumber, $description, $amount);
            }

            return View::make('index', ['message' => 'The file has been uploaded.']);
        } else {
            throw new ErrorUploadLoadFileException();
        }
    }
}
