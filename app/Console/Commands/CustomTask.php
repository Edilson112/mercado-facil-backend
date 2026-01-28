<?php

namespace App\Console\Commands;

use App\Models\Log;
use App\Models\MessageSent;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\Testimonial;
use App\Models\Borrower;
use App\Models\Loan;
use App\Models\Plan;
use App\Models\Message;
use function Livewire\of;

class CustomTask extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:custom-task';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tenants = Tenant::get();

        foreach ($tenants as $tenant) {
            $borrowers = Borrower::where('tenant_id', $tenant->id)->get();
//            $borrowers = Borrower::where('tenant_id', 1)->get();

            foreach ($borrowers as $borrower) {
                $loans = Loan::where('borrower_id', $borrower->id)
                    ->where('status', 1)->get();

                foreach ($loans as $loan) {

                    $plans = Plan::where('loan_id', $loan->id)->get();
                    foreach ($plans as $plan) {
                        if ($plan->status === 0 || $plan->status === 2) {
                            $dataAtual = Carbon::now()->startOfDay();
                            $planDate = Carbon::parse($plan->date);

                            if (date('Y-m-d') <= $plan->date) {
                                if ($loan->send_sms === 1) {
                                    $differenceInDays = $dataAtual->diffInDays($planDate);
                                    if ($differenceInDays === 5) {
                                        $message_send = Message::where('days_before', 5)
                                            ->where('tenant_id', $tenant->id)->first();

                                        if ($message_send) {
                                            $message = $message_send->message;
                                            $message = str_replace("nomedocliente", first_name($borrower->name), $message);
                                            $message = str_replace("valordaprestacao", number_format($plan->installment, 2), $message);
                                            $message = str_replace("diadepagamento", date('d/m/y', strtotime($plan->date)), $message);
                                            $this->sendSMS($borrower->name, $borrower->contact, $message, $plan->installment, $plan->date, $tenant->id, 1);
                                        }
                                    }
                                    if ($differenceInDays === 0) {
                                        $message_send = Message::where('days_before', 0)
                                            ->where('tenant_id', $tenant->id)->first();

                                        if ($message_send) {
                                            $message = $message_send->message;
                                            $message = str_replace("nomedocliente", first_name($borrower->name), $message);
                                            $message = str_replace("valordaprestacao", number_format($plan->installment, 2), $message);
                                            $message = str_replace("diadepagamento", date('d/m/y', strtotime($plan->date)), $message);
                                            $this->sendSMS($borrower->name, $borrower->contact, $message, $plan->installment, $plan->date, $tenant->id, 1);
                                        }
                                    }
                                }
                            } else {
                                //calculo de juros de mora
                                if ($loan->calculate_penalty === 1) {
                                    $plan = Plan::find($plan->id);

                                    $debt = ($plan->installment + $plan->penalty) - $plan->amount_paid;
                                    $pecent = $tenant->penalty / 100;

                                    $plan->penalty += $debt * $pecent;
                                    $plan->days_delay += 1;
                                    $plan->save();
                                }
                                // enviar mensagem de persistencia
                                if ($loan->send_sms === 1) {
                                    $differenceInDays = $dataAtual->diffInDays($planDate);
                                    if ($differenceInDays === 5) {

                                        $message_send = Message::where('days_before', 6)
                                            ->where('tenant_id', $tenant->id)->first();

                                        if ($message_send) {

                                            $message = $message_send->message;
                                            $message = str_replace("nomedocliente", first_name($borrower->name), $message);
                                            $message = str_replace("valordaprestacao", number_format($plan->installment, 2), $message);
                                            $message = str_replace("diadepagamento", date('d/m/y', strtotime($plan->date)), $message);
                                            $this->sendSMS($borrower->name, $borrower->contact, $message, $plan->installment, $plan->date, $tenant->id, 1);
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                //enviar mensagem de anivesário
                if ($borrower->birthday_sms === 1) {
                    if (date('d/m/Y') === $borrower->birth_date) {

                        $message_send = Message::where('days_before', 7)
                            ->where('tenant_id', $tenant->id)->first();

                        if ($message_send) {
                            $message = $message_send->message;
                            $message = str_replace("nomedocliente", first_name($borrower->name), $message);
                            $message = str_replace("dataaniversario", date('d/m/y', strtotime($plan->date)), $message);
                            $this->sendSMS($borrower->name, $borrower->contact, $message, $plan->installment, $plan->date, $tenant->id, 1);
                        }
                    }
                }
            }
        }
        $log = new Log();
        $log->operation = "CroanJob";
        $log->description = "Coreu um croan job no dia e hora: " . date('Y-m-d H:i:s');
        $log->module = "CroanJob";
        $log->save();
    }

    public function sendSMS($name, $contact, $message, $installment_value, $loan_date, $tenant_id, $status)
    {
        $tenant = Tenant::find($tenant_id);
        $nr_sms_message = ceil(mb_strlen($message, 'UTF-8') / 70);

        if ($tenant->nr_sms >= $nr_sms_message) {
            $curl = curl_init();

            $param = array(
                'from' => $tenant->sender_name,
                'username' => "lofne.hello@gmail.com",
                'to' => "+258" . $contact,
                'message' => $message,
                'messageid' => 100023,
                'password' => "6f3f2864a7e50b2cac247c339b8eec9bc83b9ceb"
            );

            curl_setopt_array($curl, array(
                CURLOPT_URL => "https://app.yezosms.com/api",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => $param,

            ));

            $response = curl_exec($curl);
            $array = json_decode($response, true);
            if ($array['status'] === 1) {
                $smsSave = new MessageSent();
                $smsSave->name = $name;
                $smsSave->contact = $contact;
                $smsSave->message = $message;
                $smsSave->data1 = $installment_value;
                $smsSave->data2 = $loan_date;
                $smsSave->status = $status;
                $smsSave->tenant_id = $tenant_id;
                $smsSave->qty = $nr_sms_message;

                $smsSave->save();

                //reduzer sms no tenant
                $tenant->nr_sms = $tenant->nr_sms - $nr_sms_message;
                $tenant->save();
            }
            curl_close($curl);
        }
    }
}
