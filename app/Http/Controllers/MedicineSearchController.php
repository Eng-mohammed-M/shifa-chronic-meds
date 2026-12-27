<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\PharmacyInventory;
use Illuminate\Http\Request;

class MedicineSearchController extends Controller
{
    public function index(Request $request)
    {
        $query  = $request->string('q')->trim()->toString();
        $area   = $request->string('area')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $areas = Pharmacy::verified()
            ->whereNotNull('area')
            ->distinct()
            ->orderBy('area')
            ->pluck('area');

        $inventories = PharmacyInventory::query()
            ->with(['medicine', 'pharmacy'])
            ->whereHas('pharmacy', function ($q) use ($area) {
                $q->verified()->inArea($area ?: null);
            })
            ->whereHas('medicine', function ($q) use ($query) {
                $q->chronic()->search($query ?: null);
            })
            ->when(in_array($status, ['available', 'limited', 'out_of_stock'], true), function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->orderByDesc('last_updated_at')
            ->paginate(12)
            ->withQueryString();

        $alternatives = collect();
        if ($query !== '') {
            $matched = Medicine::chronic()->search($query)->first();
            if ($matched && $matched->alternative_group_id) {
                $alternatives = Medicine::where('alternative_group_id', $matched->alternative_group_id)
                    ->where('id', '!=', $matched->id)
                    ->get();
            }
        }

        return view('medicines.search', compact(
            'inventories',
            'alternatives',
            'areas',
            'query',
            'area',
            'status'
        ));
    }

    public function show(Medicine $medicine)
    {
        $inventories = PharmacyInventory::query()
            ->with('pharmacy')
            ->where('medicine_id', $medicine->id)
            ->whereHas('pharmacy', fn ($q) => $q->verified())
            ->orderByDesc('quantity')
            ->get();

        $alternatives = $medicine->alternative_group_id
            ? Medicine::where('alternative_group_id', $medicine->alternative_group_id)
                ->where('id', '!=', $medicine->id)
                ->get()
            : collect();

        return view('medicines.show', compact('medicine', 'inventories', 'alternatives'));
    }
}