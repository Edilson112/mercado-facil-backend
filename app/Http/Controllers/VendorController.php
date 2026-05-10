<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'    => 'required|string|max:255',
            'nui'          => 'required|string|unique:vendors,nui',
            'tax_id'       => 'required|string|unique:vendors,tax_id',
            'phone_number' => 'required|string',
            'tenant_id'    => 'required|exists:tenants,id'
        ]);

        return DB::transaction(function () use ($validated) {
            // Criar o Vendedor (RN01 e RN03)
            $vendor = Vendor::create($validated);

            // Criar a Conta automaticamente para gestão de saldo
            Account::create([
                'vendor_id' => $vendor->id,
                'tenant_id' => $vendor->tenant_id,
                'balance'   => 0.00
            ]);

            return response()->json(['message' => 'Vendedor e Conta criados com sucesso!', 'data' => $vendor], 201);
        });
    }

    public function search(Request $request)
{
    $vendor = Vendor::where('nui', $request->nui)
        ->orWhere('phone_number', $request->telefone)
        ->orWhere('full_name', 'like', "%{$request->nome}%")
        ->with('account')
        ->first();

    if (!$vendor) {
        return response()->json(['message' => 'Vendedor não encontrado'], 404);
    }

    return response()->json($vendor);
}
}