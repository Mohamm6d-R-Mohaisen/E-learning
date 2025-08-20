<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderInvoiceReport extends Model
{
    use HasFactory, ModelTrait;

    public $table = 'order_invoice_reports';

    protected $fillable = [
        'student_id',
        'order_id',
        'amount_wanted_in_report',
    ];
  
}
