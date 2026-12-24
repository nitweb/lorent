<?php

namespace App\Services;

use App\Mail\ContactMessageMail;
use App\Mail\NewOrderMail;
use App\Mail\OrderConfirmationMail;
use App\Models\ContactMessage;
use App\Mail\ReturnRequestMail;
use App\Mail\WelcomeMail;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Store emails. A mail problem must never break checkout or the contact form, so errors are only reported.
 */
class StoreMailer
{
    public static function orderPlaced(Order $order): void
    {
        $order->loadMissing('items');

        self::attempt(fn () => Mail::to(self::alertRecipients())->send(new NewOrderMail($order)));

        if (filled($order->email)) {
            self::attempt(fn () => Mail::to($order->email, $order->name)->send(new OrderConfirmationMail($order)));
        }
    }

    public static function contactMessage(ContactMessage $message): void
    {
        self::attempt(fn () => Mail::to(self::alertRecipients())->send(new ContactMessageMail($message)));
    }

    public static function welcome(User $user): void
    {
        if (filled($user->email)) {
            self::attempt(fn () => Mail::to($user->email, $user->name)->send(new WelcomeMail($user)));
        }
    }

    /** Tells the customer a return/cancellation request was received, approved or rejected. */
    public static function returnUpdate(OrderReturn $return): void
    {
        $return->loadMissing(['order', 'items.orderItem']);
        $email = $return->order->email ?: $return->user?->email;

        if (filled($email)) {
            self::attempt(fn () => Mail::to($email, $return->order->name)->send(new ReturnRequestMail($return)));
        }
    }

    /**
     * The server inbox plus the owner's admin inbox, without duplicates.
     *
     * @return list<string>
     */
    private static function alertRecipients(): array
    {
        return array_values(array_unique(array_filter([
            config('mail.store_address'),
            config('mail.admin_address'),
        ])));
    }

    /** Sends after the HTTP response, so customers never wait for SMTP. */
    private static function attempt(callable $send): void
    {
        defer(function () use ($send): void {
            try {
                $send();
            } catch (Throwable $e) {
                report($e);
            }
        });
    }
}
