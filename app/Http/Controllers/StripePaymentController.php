<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Session;
use Stripe;
class StripePaymentController extends Controller
{
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function stripe()
    {
        return view('stripe');
    }
    
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
   /**
 * success response method.
 *
 * @return \Illuminate\Http\Response
 */
public function stripePost(Request $request)
{
    // Set your Stripe secret key
    Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

    // Define the exchange rate (you can make this dynamic by fetching from an API)
    $usdToPkrRate = 280; // Example: 1 USD = 280 PKR

    // Amount in USD
    $amountInUsd = 100;

    // Convert to PKR
    $amountInPkr = $amountInUsd * $usdToPkrRate;

    // Stripe expects the amount in the smallest currency unit
    $amountInPkrSmallestUnit = $amountInPkr * 100;

    // Create the charge
    Stripe\Charge::create([
        "amount" => $amountInPkrSmallestUnit,
        "currency" => "pkr", // Ensure PKR is supported in your Stripe account
        "source" => $request->stripeToken,
        "description" => "Test payment from itsolutionstuff.com in PKR."
    ]);

    Session::flash('success', 'Payment successful in PKR!');
              
    return back();
}

}

