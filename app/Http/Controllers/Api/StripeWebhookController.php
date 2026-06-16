<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Stripe\StripeClient;
use Symfony\Component\HttpFoundation\Response;

class StripeWebhookController extends Controller
{
    public function __construct(private readonly StripeClient $stripeClient)
    {
    }

    /**
     * Handle stripe webhooks
     *
     * @return JsonResponse|Response|void
     *
     * @throws Exception
     */
    public function __invoke(Request $request)
    {
        $payload = json_decode($request->getContent(), true);

        if (isset($payload['type'])) {
            return match ($payload['type']) {
                'invoice.paid' => $this->handleInvoicePaid($payload),
                'customer.subscription.deleted' => $this->handleCustomerSubscriptionDeleted($payload),
                default => throw new Exception(sprintf('Stripe event %s is not supported', $payload['type'])),
            };
        }
    }

    /**
     * Handle invoice.paid webhook
     *
     * @return JsonResponse
     */
    public function handleInvoicePaid($payload)
    {
        $subscriptionId = $payload['data']['object']['subscription'];
        $user = User::findBySubscriptionId($subscriptionId);
        if (!$user) {
            return response()->json([]);
        }

        $subscription = $this->stripeClient->subscriptions->retrieve($subscriptionId);

        if ($subscription->id !== $user->subscription_id) {
            $user->update(['subscription_id' => $subscription->id]);
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Handle webhook customer.subscription.deleted
     *
     * @return JsonResponse|Response
     */
    public function handleCustomerSubscriptionDeleted(array $payload)
    {
        $subscriptionId = $payload['data']['object']['subscription'];

        if (!$user = User::findBySubscriptionId($subscriptionId)) {
            return response()->json([]);
        }

        $subscription = $this->stripeClient->subscriptions->retrieve($subscriptionId);

        $user->subscription_id = null;
        $user->save();

        $user->canceledSubscriptions()->create([
            'payment_method' => 'stripe',
            'subscription_id' => $subscription,
        ]);

        return response()->json(['status' => 'success']);
    }
}
