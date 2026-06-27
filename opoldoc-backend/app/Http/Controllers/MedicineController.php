<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'search' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'order' => ['nullable', 'in:latest,oldest'],
        ]);

        $perPage = (int) $request->query('per_page', 15);
        if ($perPage < 1) {
            $perPage = 15;
        }
        if ($perPage > 100) {
            $perPage = 100;
        }

        $query = Medicine::query();

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $contains = '%'.$search.'%';
            $query->where(function ($q) use ($contains) {
                $q->where('generic_name', 'like', $contains)
                    ->orWhere('brand_name', 'like', $contains);
            });
        }

        $order = strtolower((string) $request->query('order', 'latest'));
        if ($order === 'oldest') {
            $query->orderBy('medicine_id');
        } else {
            $query->orderByDesc('medicine_id');
        }

        return $query->paginate($perPage);
    }

    public function show(Medicine $medicine)
    {
        return $medicine;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'generic_name' => ['required', 'string'],
            'brand_name' => ['nullable', 'string'],
            'indications' => ['nullable', 'string'],
            'contraindications' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $medicine = Medicine::create($data);

        return response()->json($medicine, 201);
    }

    public function update(Request $request, Medicine $medicine)
    {
        $data = $request->validate([
            'generic_name' => ['sometimes', 'string'],
            'brand_name' => ['sometimes', 'nullable', 'string'],
            'indications' => ['sometimes', 'nullable', 'string'],
            'contraindications' => ['sometimes', 'nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $medicine->update($data);

        return $medicine->refresh();
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();

        return response()->json([
            'message' => 'Medicine deleted',
        ]);
    }
}
