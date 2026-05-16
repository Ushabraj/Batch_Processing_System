<?php

namespace App\Jobs;

use App\Models\Batch;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessBatchJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $User;

    /**
     * Create a new job instance.
     */
    public function __construct(User $batch)
    {
        $this->User = $batch;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Simulate processing time
        sleep(5);

        // Update status
        $this->User->update([
            'status' => 'Completed'
        ]);
    }
}
