<?php

namespace App\Http\Controllers;

use App\Models\Configuration;
use App\Models\Departement;
use App\Models\Employer;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppController extends Controller
{
    public function index(){
        $totalDepartements = Departement::all()->count();
        $totalEmployers = Employer::all()->count();
        $totalAdmintrateurs = User ::all()->count();

        $defaultPaymentDate = null;
        $paymentNotification = "";
        //$appName = Configuration::where('type', 'app_name')->first();

        $currentDay = Carbon::now()->day;
        


        $defaultPaymentDateQuery = Configuration::where('type', 'PAYMENT_DATE')->first();

        if ($defaultPaymentDateQuery) {
            $defaultPaymentDate = $defaultPaymentDateQuery->value;
            $convertedDate = intval($defaultPaymentDate);
            if ($currentDay < $convertedDate) {
                $paymentNotification = "Le paiement doit avoir lieu le ".$defaultPaymentDate." de ce mois.";
            } else {
                $nextMonth = Carbon::now()->addMonth();
                $nextMonthName = $nextMonth->format('F');
                $paymentNotification = "Le paiement doit avoir lieu le ".$defaultPaymentDate." de ".$nextMonthName.".";
            }
        }

        return view('dashboard',compact('totalDepartements','totalEmployers','totalAdmintrateurs','paymentNotification'));
    }
}
