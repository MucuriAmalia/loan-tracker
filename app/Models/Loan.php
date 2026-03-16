<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id', 'branch_name', 'village', 'credit_officer_id',
        'group_id', 'group_name', 'client_id', 'account_id', 'account_name',
        'product_id', 'disb_amt', 'disbursed_on', 'installment_amt',
        'actual_balance', 'arrears_amount', 'arrears_days', 'last_paid_date',
        'outstanding_principle', 'outstanding_interest', 'arrears_principle', 'arrears_interest'
    ];
}