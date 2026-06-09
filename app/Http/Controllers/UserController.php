<?php

namespace App\Http\Controllers;

use App\Models\Pupuk;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Tampilkan dashboard user
     */
    public function dashboard()
    {
        $totalPupuk = Pupuk::where('user_id', auth()->id())->count();

        return view('user.dashboard', compact('totalPupuk'));
    }
}
