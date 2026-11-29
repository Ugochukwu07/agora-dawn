<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Models\User;
use App\Notifications\AdminNewOrderNotification;
use Illuminate\Support\Facades\Notification;

class NotifyAdminsOfNewOrder
{
    public function handle(OrderPlaced $event): void
    {
        $admins = User::whereHas('roles', fn ($query) => $query->where('name', 'admin'))->get();

        Notification::send($admins, new AdminNewOrderNotification($event->order));
    }
}
