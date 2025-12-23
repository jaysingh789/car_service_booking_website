<?php

namespace App\Jobs;

use App\Mail\AdvertiseMail;
use App\Models\UserEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;


use App\Models\User;
use Mail;

class AdvertiseJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $data;

    /**
     * Create a new job instance.
     */
    public function __construct($emailData)
    {
        $this->data = $emailData;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
      
       
        
        if($this->data['email']){

            $user = null;
            Mail::to($this->data['email'])->send(new AdvertiseMail($this->data['subject'],$this->data['message'],$user));
            return ;
        }
       elseif($this->data['allUser']??null) {
          $users = User::where('status',1)->get();
        } else {
          $users = User::where('status',1)->whereIn('id',$this->data['users'])->get();
        }

        foreach($users as $user ){
            Mail::to($user->email)->send(new AdvertiseMail($this->data['subject'],$this->data['message'],$user));
         
            $email = UserEmail::find($this->data['id']);
            $email->status = 1;
            $email->save();
        }

    }
}
