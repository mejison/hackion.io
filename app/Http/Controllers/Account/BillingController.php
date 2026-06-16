<?php

namespace App\Http\Controllers\Account;

use App\Actions\Billing\Stripe\ConfirmPayment;
use App\Http\Controllers\Controller;
use App\Http\Requests\Account\Billing\PaymentConfirmRequest;
use App\Http\Requests\Account\Billing\SetupCreditCardRequest;
use Illuminate\Http\Response;
use Stripe\StripeClient;

class BillingController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('frontend.account.billing', compact('user'));
    }

    public function setupCreditCard(SetupCreditCardRequest $request, StripeClient $stripeClient)
    {
        $setupIntent = $stripeClient->setupIntents->retrieve($request->input('setup_intent'));

        abort_if(!$setupIntent, Response::class);

        if ($setupIntent->status === 'succeeded') {
            return back();
        }

        $stripeClient->setupIntents->confirm($request->input('setup_intent'));

        return back();
    }

    public function paymentConfirm(PaymentConfirmRequest $request, StripeClient $stripeClient)
    {
        $paymentIntent = $stripeClient->paymentIntents->retrieve($request->input('payment_intent'), [
            'expand' => ['invoice.subscription'],
        ]);

        abort_if(!$paymentIntent, Response::class);

        (new ConfirmPayment())(auth()->user(), $paymentIntent);

        return back();
    }
}
