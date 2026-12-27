<?php

namespace App\Http\Controllers\Pharmacist;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\PharmacyInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $pharmacy = $user->pharmacy;

        if (! $pharmacy) {
            return redirect()->route('search.index')
                ->withErrors(['pharmacy' => 'لا توجد صيدلية مرتبطة بحسابك بعد.']);
        }

        $inventories = PharmacyInventory::query()
            ->with('medicine')
            ->where('pharmacy_id', $pharmacy->id)
            ->orderByDesc('last_updated_at')
            ->paginate(15);

        $medicines = Medicine::chronic()
            ->orderBy('brand_name')
            ->get();

        return view('pharmacist.inventory', compact('pharmacy', 'inventories', 'medicines'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $pharmacy = $user->pharmacy;

        if (! $pharmacy) {
            abort(403, 'لا توجد صيدلية مرتبطة بحسابك.');
        }

        $data = $request->validate([
            'medicine_id'         => ['required', 'integer', 'exists:medicines,id'],
            'quantity'            => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($pharmacy, $data) {
            $inventory = PharmacyInventory::query()
                ->where('pharmacy_id', $pharmacy->id)
                ->where('medicine_id', $data['medicine_id'])
                ->lockForUpdate()
                ->first();

            if (! $inventory) {
                $inventory = new PharmacyInventory([
                    'pharmacy_id' => $pharmacy->id,
                    'medicine_id' => $data['medicine_id'],
                ]);
            }

            $inventory->quantity = $data['quantity'];
            $inventory->low_stock_threshold = $data['low_stock_threshold'];
            $inventory->syncStatusFromQuantity();
            $inventory->save();
        });

        return back()->with('status', 'تمت إضافة أو تحديث سجل المخزون بنجاح.');
    }

    public function update(Request $request, PharmacyInventory $inventory)
    {
        $user = $request->user();
        $pharmacy = $user->pharmacy;

        if (! $pharmacy || $inventory->pharmacy_id !== $pharmacy->id) {
            abort(403, 'غير مصرح لك بتعديل مخزون صيدلية أخرى.');
        }

        $data = $request->validate([
            'quantity'            => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($inventory, $data) {
            $locked = PharmacyInventory::query()
                ->whereKey($inventory->id)
                ->lockForUpdate()
                ->firstOrFail();

            $locked->quantity = $data['quantity'];
            $locked->low_stock_threshold = $data['low_stock_threshold'];
            $locked->syncStatusFromQuantity();
            $locked->save();
        });

        return back()->with('status', 'تم تحديث الكمية وحالة التوفر بنجاح.');
    }
}
