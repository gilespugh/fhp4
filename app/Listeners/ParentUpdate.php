<?php

namespace App\Listeners;


use Illuminate\Auth\Events\Login;

class ParentUpdate
{
    /**
     * Handle the event.
     */
    public function handle(Login $event)
    {
        if($event->user){
             
        }

                   
    }
}
