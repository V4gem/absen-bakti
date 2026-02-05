<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PruneFinishedInterns extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'interns:prune';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Prune interns with "selesai" status older than 2 weeks';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting pruning of finished interns...');

        try {
            DB::beginTransaction();

            // Find users who are interns
            // AND have intern data with status 'selesai'
            // AND updated_at is older than 2 weeks (assuming updated_at reflects when it was set to finished)
            $usersToDelete = User::where('role', 'intern')
                ->whereHas('intern', function ($query) {
                    $query->where('status', 'selesai')
                          ->where('updated_at', '<', now()->subWeeks(2));
                })
                ->get();

            $count = $usersToDelete->count();

            if ($count === 0) {
                $this->info('No interns found to prune.');
                return;
            }

            foreach ($usersToDelete as $user) {
                $this->line("Deleting user: {$user->name} ({$user->email})");
                $user->delete(); // This will cascade delete the intern record
            }

            DB::commit();
            $this->info("Successfully deleted {$count} finished intern(s).");

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('An error occurred: ' . $e->getMessage());
        }
    }
}
