<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses Login dan Redirect berdasarkan Role.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Validasi kredensial
        $request->authenticate();

        // 2. Regenerasi session
        $request->session()->regenerate();

        // 3. Ambil user
        $user = Auth::user();

        if ($user->role === 'admin') {
    return redirect()->route('admin.dashboard');
}

if ($user->role === 'member') {
    return redirect()->route('member.home');
}
        return redirect()->route('landing');
    } // ⬅️ INI YANG TADI KURANG

    /**
     * Proses Logout.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}