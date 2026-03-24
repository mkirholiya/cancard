<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
  use HasFactory;
  protected $fillable = [
    'orderno',
    'user_id',
    'billing_address_id',
    'payment_id',
    'payment_intent_id',
    'stripe_status',
    'companyname',
    'email',
    'phone',
    'bfirstname',
    'blastname',
    'bstreetaddress1',
    'bstreetaddress2',
    'bcity',
    'bpostcode',
    'bcountry',
    'sfirstname',
    'slastname',
    'sstreetaddress1',
    'sstreetaddress2',
    'scity',
    'spostcode',
    'scountry',
    'ordernotes',
    'purchaseno',
    'purchasedoc',
    'spier_order_number',
    'payment_type',
    'payment_method',
    'transaction_id',
    'currency',
    'subtotal',
    'tax',
    'shipping',
    'totalamount',
    'couponcode',
    'discountamount',
    'order_number',
    'invoice_no',
    'order_date',
    'order_month',
    'order_year',
    'confirmed_date',
    'processing_date',
    'picked_date',
    'shipped_date',
    'delivered_date',
    'cancel_date',
    'return_date',
    'return_reason',
    'trackingno',
    'trackingurl',
    'trackingdetails',
    'ship_via',
    'fob',
    'terms',
    'sls_rep',
    'um',
    'status',
    'is_new',
    'invoice_type',
    'invoice_uploaded_file',
  ];
  protected $table = 'orders';

  public function user(){
    return $this->belongsTo(User::class,'user_id','id');
  }

  public function order_items()
  {
    return $this->hasMany(OrderItem::class, 'order_id');
  }

  public function payment()
  {
    return $this->belongsTo(OrderPayment::class, 'payment_id');
  }

  public function refunds()
  {
    return $this->hasMany(Refund::class);
  }

  public function latestRefund()
  {
    return $this->hasOne(Refund::class)->latestOfMany();
  }

  public function isRefundable(): bool
  {
    return in_array($this->status, ['cancelled', 'refunded', 'returned'])
        && !is_null($this->payment_id);
  }

  /*public function order_items()
  {
    return $this->belongsToMany(
      Product::class,
      OrderItem::class,
      'order_id',
      'id',
    );
  }*/

  public const ORDER_STATUSES = [
    'pending' => 'Pending',
    'processing' => 'Processing',
    'shipped' => 'Shipped',
    'unshipped' => 'Unshipped',
    'delivered' => 'Delivered',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled',
    'returned' => 'Returned',
    'refunded' => 'Refunded',
  ];
}
