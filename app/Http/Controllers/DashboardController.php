<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index(){
        if(auth()->user()->hasRole(User::ROLE_ADMIN)){
            return view('dashboard.index');
        }else{
            $school_id = encrypt(auth()->user()->school_id);
            return redirect()->route('schools.details', ($school_id));
        }
    }

    public function change(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'active_session' => 'required|exists:school_sessions,id',
        ]);

        session(['current_session_id' => $request->active_session]);

        return back()->with('success', 'Session updated');
    }
}
