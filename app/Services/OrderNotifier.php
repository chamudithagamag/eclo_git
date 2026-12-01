<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use App\Notifications\OrderStatusNotification;

class OrderNotifier
{
    public function notifyStatusChange(Order $order): void
    {
        User::all()->each(fn (User $user) => $user->notify(new OrderStatusNotification($order)));
    }
}
