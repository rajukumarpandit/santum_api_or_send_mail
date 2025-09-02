<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\sendmail;
use Illuminate\Support\Facades\Mail;

class sendmailjob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $data;
    /**
     * Create a new job instance.
     */
    public function __construct($data)
    {
        $this->data=$data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->data->email)->cc('rajukumarpandit82520@gmail.com')->send(new sendmail($this->data));
        Mail::to('rajukumarpandit82520@gmail.com')->send(new sendmail($this->data));
    }
}
