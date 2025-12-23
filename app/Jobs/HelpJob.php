<?php

namespace App\Jobs;

use App\Mail\HelpMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class HelpJob implements ShouldQueue
{
    use Queueable;
    public $details;

    /**
     * Create a new job instance.   
     */
    public function __construct($data)
    {
        $this->details = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->details['to_email'])->send(new HelpMail($this->details));
    }
}
