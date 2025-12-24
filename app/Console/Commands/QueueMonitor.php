<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class QueueMonitor extends Command
{
    protected $signature = 'queue:monitor';
    protected $description = 'Display the current queue statistics';

    public function handle()
    {
        $this->info('Queue Monitor');
        $this->info('====================');

        // Get queue statistics
        $queueStats = $this->getQueueStatistics();

        // Display statistics
        foreach ($queueStats as $queue => $stats) {
            $this->info("Queue: {$queue}");
            $this->info("Pending Jobs: {$stats['pending']}");
            $this->info("Failed Jobs: {$stats['failed']}");
            $this->info("Average Processing Time: {$stats['average_time']} seconds");
            $this->info('--------------------');
        }
    }

    protected function getQueueStatistics()
    {
        // This method should return an array of queue statistics
        // For demonstration purposes, we will return dummy data
        return [
            'default' => [
                'pending' => 10,
                'failed' => 2,
                'average_time' => 5,
            ],
            'emails' => [
                'pending' => 5,
                'failed' => 1,
                'average_time' => 3,
            ],
            'critical' => [
                'pending' => 0,
                'failed' => 0,
                'average_time' => 0,
            ],
        ];
    }
}