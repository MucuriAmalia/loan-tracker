<?php

namespace App\Imports;

use App\Models\Loan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LoansImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Loan([
            'branch_id' => $row['branch_id'] ?? null,
            'branch_name' => $row['branch_name'] ?? null,
            'village' => $row['village'] ?? null,
            'credit_officer_id' => $row['credit_officer_id'] ?? null,
            'group_id' => $row['group_id'] ?? null,
            'group_name' => $row['group_name'] ?? null,
            'client_id' => $row['client_id'] ?? null,
            'account_id' => $row['account_id'] ?? null,
            'account_name' => $row['account_name'] ?? null,
            'product_id' => $row['product_id'] ?? null,
            'disb_amt' => $row['disb_amt'] ?? null,
            'disbursed_on' => $row['disbursed_on'] ?? null,
            'installment_amt' => $row['installment_amt'] ?? null,
            'actual_balance' => $row['actual_balance'] ?? null,
            'arrears_amount' => $row['arrears_amount'] ?? null,
            'arrears_days' => $row['arrears_days'] ?? null,
            'last_paid_date' => $row['last_paid_date'] ?? null,
            'outstanding_principle' => $row['outstanding_principle'] ?? null,
            'outstanding_interest' => $row['outstanding_interest'] ?? null,
            'arrears_principle' => $row['arrears_principle'] ?? null,
            'arrears_interest' => $row['arrears_interest'] ?? null,
        ]);
    }
}