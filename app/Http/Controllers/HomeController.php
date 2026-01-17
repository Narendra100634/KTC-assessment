<?php

namespace App\Http\Controllers;

use App\Models\UserAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Questionset;
use App\Models\Task;


class HomeController extends Controller
{
    public function index()
    {
        if (! Auth::check()) {
            return redirect('login');
        }

        $role = Auth::user()->getRoleNames()[0] ?? null;

        if ($role === 'Admin') {
            $written = Questionset::count();
            $task = Task::count();
            return view('home', compact('written','task'));
        }

        if ($role === 'Training Coordiantor' || $role === 'Front Desk') {
            // Redirect to the coordinator controller which fetches $lists and $datas
            return redirect()->route('coordinator.index');
        }
        // if ($role === 'Front Desk') {
        //     return redirect()->route('frontdesk.index');
        // }     

        if ($role === 'trainer') {
            $trainerEmail = Auth::user()->email;
            $url = 'https://trms.karamportals.com/vr/kots_lists.php?id=' . urlencode($trainerEmail);

            $response = \Illuminate\Support\Facades\Http::post($url, ['participant_id' => 115823]);
            $datas = $response->json();

            return view('practical.kots_list', compact('datas'));
        }

        // fallback
        return view('home');
    }
}
