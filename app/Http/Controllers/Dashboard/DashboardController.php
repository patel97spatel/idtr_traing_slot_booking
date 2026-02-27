<?php
namespace App\Http\Controllers\Dashboard;
use App\Http\Controllers\Controller;
use App\Models\OrderPlaceFinal;
use App\Models\OrderItemsFinal;
use App\Models\OrderPlaceAdvance;
use App\Models\OrderItems;
use App\Models\ProductionRequestConfirmation;
//use App\Models\Attendance;
use App\Models\User;
use App\Models\Retailer;
use App\Models\FinalisedOrder;
use App\Models\FinalisedOrderItems;
use App\Models\Product;
use App\Models\Meeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use DB;


class DashboardController extends Controller
{

    public function dashboard(Request $request)
    { 
      $monthlyMeetings = Meeting::select(
            DB::raw("MONTH(meeting_date) as month"),
            DB::raw("COUNT(*) as total")
        )
        ->whereYear('created_at', date('Y'))
        ->groupBy(DB::raw("MONTH(meeting_date)"))
        ->orderBy(DB::raw("MONTH(meeting_date)"))
        ->pluck('total', 'month')
        ->toArray();

    // Prepare 12 months array (Jan–Dec)
    $months = [];
    $totals = [];

    for ($i = 1; $i <= 12; $i++) {
        $months[] = Carbon::create()->month($i)->format('M');
        $totals[] = $monthlyMeetings[$i] ?? 0;
    }
       return view('dashboard.index',compact('months', 'totals'));
     }

      public function welcome(Request $request)
    { 
       return view('welcome');
     }   
}

