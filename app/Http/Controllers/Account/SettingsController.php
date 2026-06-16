<?php

namespace App\Http\Controllers\Account;

use App\Actions\User\DeleteAccount;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function __invoke()
    {
        return view('frontend.account.settings');
    }

    public function passwordConfirm(Request $request)
    {
        $user = auth()->user();
        if (!Hash::check($request->input('password'), $user->password)) {
            return response()->json([
                'errors' => [
                    'password' => __('messages.password_is_no_valid'),
                ],
            ], 400);
        }

        (new DeleteAccount())->handle($user);

        return response()->json(['status' => 'error', 'message' => __('messages.deleted')]);
    }
}
