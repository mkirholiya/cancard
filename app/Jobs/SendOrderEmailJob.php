<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use App\Mail\OrderMail;
use App\Notifications\OrderPlacedNotification;

class SendOrderEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [5, 10, 30]; // Retry after 5, 10, then 30 seconds

    protected $order;
    protected $orderitems;
    protected $orderpaymentdetail;
    protected $sendtocustomer;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($order, $orderitems, $orderpaymentdetail, $sendtocustomer = 0)
    {
        $this->order = $order;
        $this->orderitems = $orderitems;
        $this->orderpaymentdetail = $orderpaymentdetail;
        $this->sendtocustomer = $sendtocustomer;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $details = [
                'order' => $this->order,
                'orderitems' => $this->orderitems,
                'orderpaymentdetail' => $this->orderpaymentdetail,
                'sendtocustomer' => $this->sendtocustomer,
            ];

            if ($this->sendtocustomer) {
                // Send to customer
                Notification::route('mail', $this->order->email)->notify(new OrderPlacedNotification($details));
            } else {
                // Send to admin
                Notification::route('mail', env('ADMIN_EMAIL'))->notify(new OrderPlacedNotification($details));
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send order email: ' . $e->getMessage());
            // Optionally re-throw the job to retry
            throw $e;
        }
    }

    /**
     * Get the tags that should be assigned to the job.
     *
     * @return array
     */
    public function tags()
    {
        return ['order-email', 'order-' . $this->order->id];
    }
}
