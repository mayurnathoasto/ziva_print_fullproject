<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VendorMachine;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VendorMachineController extends Controller
{
    public function index(Request $request)
    {
        $vendor = $request->user();

        $machines = VendorMachine::query()
            ->where('vendor_id', $vendor->id)
            ->latest()
            ->get()
            ->map(fn (VendorMachine $machine) => $this->machinePayload($machine))
            ->values();

        return response()->json([
            'machines' => $machines,
            'summary' => [
                'total' => $machines->count(),
                'active' => $machines->where('status', 'active')->count(),
                'inactive' => $machines->where('status', 'inactive')->count(),
                'capacity_per_day' => $machines->sum('capacity_per_day'),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $vendor = $request->user();
        $validated = $this->validatedMachine($request);

        $machine = VendorMachine::create([
            ...$validated,
            'vendor_id' => $vendor->id,
        ]);

        return response()->json([
            'message' => 'Machine added successfully.',
            'machine' => $this->machinePayload($machine),
        ], 201);
    }

    public function update(Request $request, VendorMachine $machine)
    {
        $this->authorizeVendorMachine($request, $machine);

        $machine->update($this->validatedMachine($request));

        return response()->json([
            'message' => 'Machine updated successfully.',
            'machine' => $this->machinePayload($machine->fresh()),
        ]);
    }

    public function destroy(Request $request, VendorMachine $machine)
    {
        $this->authorizeVendorMachine($request, $machine);

        $machine->delete();

        return response()->json([
            'message' => 'Machine deleted successfully.',
        ]);
    }

    public function toggleStatus(Request $request, VendorMachine $machine)
    {
        $this->authorizeVendorMachine($request, $machine);

        $machine->update([
            'status' => $machine->status === 'active' ? 'inactive' : 'active',
        ]);

        return response()->json([
            'message' => 'Machine status updated successfully.',
            'machine' => $this->machinePayload($machine->fresh()),
        ]);
    }

    private function validatedMachine(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:100'],
            'capacity_per_day' => ['required', 'integer', 'min:0', 'max:100000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    private function authorizeVendorMachine(Request $request, VendorMachine $machine): void
    {
        if ((int) $machine->vendor_id !== (int) $request->user()->id) {
            abort(403, 'This machine does not belong to your vendor account.');
        }
    }

    private function machinePayload(VendorMachine $machine): array
    {
        return [
            'id' => $machine->id,
            'name' => $machine->name,
            'type' => $machine->type,
            'capacity_per_day' => $machine->capacity_per_day,
            'status' => $machine->status,
            'notes' => $machine->notes,
            'created_at' => optional($machine->created_at)?->toDateTimeString(),
            'updated_at' => optional($machine->updated_at)?->toDateTimeString(),
        ];
    }
}
