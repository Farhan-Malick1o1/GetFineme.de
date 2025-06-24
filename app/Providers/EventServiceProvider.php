<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Contracts\Events\Dispatcher as DispatcherContract;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\SendVerificationMail;
use App\Listeners\SendVerificationMailListener;
use App\Events\NotificationMailSend;
use App\Listeners\NotificationMailSendListener;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        SendVerificationMail::class => [
            SendVerificationMailListener::class,
        ],
        NotificationMailSend::class => [
            NotificationMailSendListener::class,
        ],
    ];

    

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();
        // Event::listen(
        //     SendVerificationMail::class,
        //     [SendVerificationMailListener::class, 'handle']
        // );
    
        // Event::listen(function (SendMail $event) {
        //     //
        // });
    }
}
