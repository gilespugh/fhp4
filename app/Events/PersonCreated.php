<?php

namespace App\Events;

use App\Models\Person;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class PersonCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $person;
    /**
     * Create a new event instance.
     */
    public function __construct(Person $person)
    {
        $this->person = $person;
    }

}
