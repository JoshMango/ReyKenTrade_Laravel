<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $data = $request->validate([
            'fullname' => 'required|string|max:150',
            'mobile' => ['nullable', 'string', 'regex:/^(09|\+639)\d{9}$/'],
            'delivery_address' => 'nullable|string|min:10|max:500',
        ], ['mobile.regex' => 'Enter a Philippine mobile number starting with 09 or +639.']);
        $request->user()->update($data);

        return back()->with('success', 'Account details saved.');
    }

    public function password(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string|current_password',
            'password' => 'required|string|min:8|max:72|confirmed|different:current_password',
        ]);
        $request->user()->update(['password' => $request->password]);
        if (config('session.driver') === 'database') {
            DB::table('sessions')->where('user_id', $request->user()->getKey())
                ->where('id', '!=', $request->session()->getId())->delete();
        }
        $request->session()->regenerate(true);

        return back()->with('success', 'Password updated.');
    }
}
