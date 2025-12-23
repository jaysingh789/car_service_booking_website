<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Mail\InvoiceReminderMail;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class SendInvoiceReminders extends Command
{
    protected $signature = 'invoices:send-reminders';
    protected $description = 'Send first and second invoice reminders to parents automatically';

    public function handle()
    {
        $today = Carbon::today();
        $today1 = Carbon::today() ;


        // First reminder (3 days after due date)
        $firstReminderInvoices = Invoice::where('status', 0)
            ->whereDate('due_date', $today->subDays(3))
            ->get();

        foreach ($firstReminderInvoices as $invoice) {
            Mail::to($invoice->parent->email)->send(new InvoiceReminderMail(
                $invoice->parent->firstName,
                $invoice->id,
                $invoice->amount,
                $invoice->due_date,
                $invoice->link,
                $invoice->status==1?'Paid':'Pending',
                'first',
                $invoice->tutor_request_id
            ));
            $invoice->first_reminder_sent_at = now();
            $invoice->save();
        }

        // Second reminder (6 days after due date)
        $secondReminderInvoices = Invoice::where('status', 0)
            ->whereDate('due_date', $today1->subDays(6))
            ->get();

          
        foreach ($secondReminderInvoices as $invoice) {
            Mail::to($invoice->parent->email)->send(new InvoiceReminderMail(
                $invoice->parent->firstName,
                $invoice->id,
                $invoice->amount,
                $invoice->due_date,
                $invoice->link,
                $invoice->status==1?'Paid':'Pending',
                'second',
                $invoice->tutor_request_id
            ));

            $invoice->second_reminder_sent_at = now();
            $invoice->save();
        }

        $this->info('Invoice reminders sent successfully!');
    }
}
