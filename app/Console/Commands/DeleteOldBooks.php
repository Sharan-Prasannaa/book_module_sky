<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Book;
use Carbon\Carbon;

class DeleteOldBooks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'books:delete-old';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete Books older than 1 week';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $date = Carbon::now()->subWeek();

        $deleted = Book::where('publish_date', '<', $date)->delete();

        $this->info("Deleted {$deleted} old books.");

        return Command::SUCCESS;
    }
}
