<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'team_member_id' => 'required|exists:teams,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'special_request' => 'nullable|string',
            'service_ids' => 'required|array',
            'service_ids.*' => 'exists:services,id',
        ]);

        DB::beginTransaction();

        try {
            // Create appointment
            $start_time = Carbon::createFromFormat('h:i A', $request->appointment_time)->format('H:i:s');
            $appointment = Appointment::create([
                'customer_id' => $request->customer_id,
                'team_member_id' => $request->team_member_id,
                'appointment_date' => $request->appointment_date,
                'appointment_time' => $start_time,
                'special_request' => $request->special_request,
                'status' => 'pending', // default status
            ]);

            // Attach services (many-to-many)
            $appointment->services()->attach($request->service_ids);

            DB::commit();

            return response()->json([
                'message' => 'Appointment created successfully',
                'appointment' => $appointment->load('services', 'teamMember', 'customer'),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create appointment',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function index(Request $request)
    {
        $user = auth()->user(); // Get the currently authenticated user

        $query = Appointment::with(['customer', 'teamMember', 'services']);

        // Filter appointments for this customer
        $query->where('customer_id', $user->id); // Only fetch appointments for the logged-in customer

        // Search only by appointment ID
        if ($search = $request->search) {
            $query->where('appointment_id', 'like', "%$search%");
        }

        // Status filter
        if ($status = $request->status) {
            $query->where('status', $status);
        }

        // Date range filter
        if ($range = $request->date_range) {
            $today = Carbon::today();
            switch ($range) {
                case 'today':
                    $query->whereDate('appointment_date', $today);
                    break;
                case 'week':
                    $query->whereBetween('appointment_date', [$today, $today->copy()->addWeek()]);
                    break;
                case 'month':
                    $query->whereBetween('appointment_date', [$today, $today->copy()->addMonth()]);
                    break;
                case 'future':
                    $query->where('appointment_date', '>', $today);
                    break;
            }
        }

        // Paginate results
        $appointments = $query->orderByDesc('appointment_date')
            ->paginate($request->per_page ?? 5);

        return response()->json($appointments);
    }

    public function cancel($appointment_id)
    {
        $appointment = Appointment::where('id', $appointment_id)->firstOrFail();

        if ($appointment->status === 'pending') {
            $appointment->status = 'canceled';
            $appointment->save();

            return response()->json([
                'message' => 'Appointment cancelled successfully.',
                'appointment' => $appointment,
            ]);
        }

        return response()->json(['message' => 'Cannot cancel this appointment.'], 400);
    }

    public function reschedule(Request $request, Appointment $appointment)
    {
        $request->validate([
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|date_format:H:i',
        ]);

        $appointment->update([
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
        ]);

        return response()->json(['message' => 'Appointment rescheduled successfully.']);
    }


}
