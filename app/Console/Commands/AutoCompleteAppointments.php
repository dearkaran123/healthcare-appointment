<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Appointments;
use Carbon\Carbon;

class AutoCompleteAppointments extends Command
{
    protected $signature = 'appointments:auto-complete';
    protected $description = 'Auto-complete confirmed appointments after scheduled time';

    public function handle()
    {
        $count = Appointments::where('status', Appointments::STATUS_CONFIRMED)
            ->where('appointment_date', '<', Carbon::now())
            ->update([
                'status' => Appointments::STATUS_COMPLETED
            ]);

        $this->info("{$count} appointments auto-completed.");
    }
}
