<?php

namespace App\Listeners;

use Carbon\Carbon;
use App\Models\Person;
use App\Events\PersonCreated;
use App\Events\PersonUpdated;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class ChildParentListener
{

    /**
     * Handle the event.
     */
    public function handle(PersonCreated|PersonUpdated $event): void
    {
        $person = $event->person;

        if(isset($person->father_first_name) && isset($person->father_last_name)){
            $dt1_f = new Carbon($person->date_of_birth);                
            $dt2_f = new Carbon($person->date_of_birth);
            
            $seventy_f = date($dt1_f->subYears(70));
            $fifteen_f = date($dt2_f->subYears(15));
            
            // add try ... catch
            $fathers = Person::where('first_name', '=', $person->father_first_name)->where('last_name', '=', $person->father_last_name)->whereBetween('date_of_birth',  [$seventy_f, $fifteen_f ])->get();
            
            foreach($fathers as $father){
                // dump($father->id);

                $person->father_id = $father->id;
                $person->save();
                           
            }            
        }
        if(isset($person->mother_first_name) && isset($person->mother_last_name)){
            
            $dt1_m = new Carbon($person->date_of_birth);                
            $dt2_m = new Carbon($person->date_of_birth);
            
            $seventy_m = date($dt1_m->subYears(70));
            $fifteen_m = date($dt2_m->subYears(15));
            
            // add try ... catch
            $mothers = Person::where('first_name', '=', $person->mother_first_name)->where('last_name', '=', $person->mother_last_name)->whereBetween('date_of_birth',  [$seventy_m, $fifteen_m ])->get();
            
            foreach($mothers as $mother){
                // dump($mother->id);
                $person->mother_id = $mother->id;
                    $person->save(); 

            } 
        }
        Log::info('The ChildParent link routine has triggered, on ' . date("Y/m/d") . ' at ' . date("h:i:s a") . ' ' . date("a"));
        // return redirect('/home')->with('success', 'Parent-child relationships updated');        
    }
}