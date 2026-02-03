<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\FinePaymentConfirmation; // Add this line to import the Mail class

class FineController extends Controller
{
    // Show the fine payment form
    public function checkFineForm()
    {
        return view('check');
    }

    // Check if the vehicle exists and show the fine details
    public function checkFine(Request $request)
    {
        $request->validate([
            'vehicle_number' => 'required|string',
        ]);

        // Find the fine details of the vehicle number
        $fine = Fine::where('vehicle_number', $request->vehicle_number)
                    ->where('status', 'pending')  // Ensure the fine is pending
                    ->first();

        if ($fine) {
            // If the fine is found, show the pay page with fine details
            return view('pay', compact('fine'));
        } else {
            // If no fine is found or it is already paid
            return redirect()->route('fine.check')->with('error', 'Vehicle number not found or fine already paid.');
        }
    }

    // Process the fine payment and show the user details form
    public function payFine(Request $request)
    {
        $request->validate([
            'fine_id' => 'required|exists:fines,id',
            'vehicle_number' => 'required|string',
            'name' => 'required|string',
            'email' => 'required|email',
            'payment_method' => 'required|string',
        ]);

        // Find the fine using the fine_id
        $fine = Fine::findOrFail($request->fine_id);

        // Check if the fine is already paid
        if ($fine->status == 'paid') {
            return redirect()->route('fine.check')->with('error', 'Fine already paid.');
        }

        // Now, process the payment (Here you would integrate the payment gateway)
        // Simulate payment success and mark the fine as paid
        $fine->status = 'paid';
        $fine->save();

        // Send confirmation email to the user
        // Use the Mail facade to send the payment confirmation email
        Mail::to($request->email)->send(new FinePaymentConfirmation($fine));

        // Redirect with success message
        return redirect()->route('fine.check')->with('success', 'Fine paid successfully. A confirmation email has been sent.');
    }
}

