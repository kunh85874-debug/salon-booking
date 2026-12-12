<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::with(['client', 'service'])
            ->when($request->q, fn ($query, $q) => $query->whereHas(
                'client', fn ($c) => $c->where('name', 'like', "%{$q}%")
            ))
            ->when($request->status, fn ($query, $s) => $query->where('status', $s))
            ->when($request->date, fn ($query, $d) => $query->whereDate('appointment_date', $d))
            ->orderByDesc('appointment_date')
            ->orderBy('appointment_time')
            ->paginate(10)
            ->withQueryString();

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        return view('appointments.create', [
            'clients'  => Client::orderBy('name')->get(),
            'services' => Service::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(isNew: true));
        $this->ensureSlotIsFree($data);

        Appointment::create($data);

        return redirect()->route('appointments.index')->with('success', 'Appointment booked.');
    }

    public function edit(Appointment $appointment)
    {
        return view('appointments.edit', [
            'appointment' => $appointment,
            'clients'     => Client::orderBy('name')->get(),
            'services'    => Service::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validate($this->rules(isNew: false));
        $this->ensureSlotIsFree($data, $appointment->id);

        $appointment->update($data);

        return redirect()->route('appointments.index')->with('success', 'Appointment updated.');
    }

    /** Quick status change from the list: pending / done / cancelled */
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate(['status' => ['required', Rule::in(Appointment::STATUSES)]]);

        $appointment->update(['status' => $request->status]);

        return back()->with('success', 'Status updated.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', 'Appointment deleted.');
    }

    private function rules(bool $isNew): array
    {
        return [
            'client_id'        => ['required', 'exists:clients,id'],
            'service_id'       => ['required', 'exists:services,id'],
            'appointment_date' => array_filter(['required', 'date', $isNew ? 'after_or_equal:today' : null]),
            'appointment_time' => ['required', 'date_format:H:i'],
            'status'           => ['required', Rule::in(Appointment::STATUSES)],
            'notes'            => ['nullable', 'string', 'max:1000'],
        ];
    }

    /** Stops two active appointments at the same date and time. */
    private function ensureSlotIsFree(array $data, ?int $ignoreId = null): void
    {
        if ($data['status'] === 'cancelled') {
            return;
        }

        $taken = Appointment::query()
            ->whereDate('appointment_date', $data['appointment_date'])
            ->where('appointment_time', 'like', $data['appointment_time'] . '%')
            ->where('status', '!=', 'cancelled')
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if ($taken) {
            throw ValidationException::withMessages([
                'appointment_time' => 'That date and time is already booked. Please pick another slot.',
            ]);
        }
    }
}
