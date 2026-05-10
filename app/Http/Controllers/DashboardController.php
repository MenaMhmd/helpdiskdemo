<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Employee;
class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     *
     * @return \Illuminate\View\View
     */
  public function index()
    {
        $tickets        = Ticket::latest('id')->get();
        $totalTickets   = $tickets->count();
        $urgentCount    = $tickets->where('priority', 'urgent')->count();
        $mediumCount    = $tickets->where('priority', 'medium')->count();
        $lowCount    = $tickets->where('priority', 'low')->count();
        $employees    = Employee::where('type', 'employee')->get();

        return view('welcome', compact('tickets','employees', 'totalTickets', 'urgentCount', 'mediumCount','lowCount'));
    }
      public function showdashboard()
    {
        $totalTickets = Ticket::count();
$urgentCount  = Ticket::where('priority', 'urgent')->count();
$mediumCount  = Ticket::where('priority', 'medium')->count();
$lowCount     = Ticket::where('priority', 'low')->count();
        $tickets        = Ticket::latest('id')->get();
      
        
        return view('dashboard', compact('tickets','urgentCount','mediumCount','lowCount', 'totalTickets'));
    }
}
