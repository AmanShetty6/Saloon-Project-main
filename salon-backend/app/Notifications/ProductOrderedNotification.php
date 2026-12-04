<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Filament\Notifications\Notification as FilamentNotification;

class ProductOrderedNotification extends Notification
{
    use Queueable;

    protected $productName;
    protected $quantity;

    public function __construct($productName, $quantity)
    {
        $this->productName = $productName;
        $this->quantity = $quantity;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'product_name' => $this->productName,
            'quantity' => $this->quantity,
            'message' => "Product '{$this->productName}' has been ordered. Quantity: {$this->quantity}"
        ];
    }

    public function toFilamentNotification($notifiable)
    {
        return FilamentNotification::make()
            ->title('New Order Received')
            ->body("{$this->quantity}x {$this->productName} ordered.")
            ->success()
            ->sendToDatabase($notifiable);
    }
}

