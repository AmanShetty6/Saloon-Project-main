<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Invoice::with(['appointment.customer', 'appointment.services','appointment.teamMember']);
        $query->whereHas('appointment', function ($q) use ($user) {
            $q->where('customer_id', $user->id);
        });
    
        // Search by invoice number or appointment number
        if ($search = $request->input('search')) {
            $query->where('invoice_number', 'like', "%{$search}%")
                ->orWhereHas('appointment', function ($q) use ($search) {
                    $q->where('appointment_id', 'like', "%{$search}%");
                });
        }

        // Paginate results
        $invoices = $query->paginate(10);

        if ($invoices->isEmpty()) {
            return response()->json(['message' => 'No invoices found'], 404);
        }

        return response()->json($invoices);
    }
}
