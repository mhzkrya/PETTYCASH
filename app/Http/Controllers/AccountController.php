<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Company;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = Account::with('company')
            ->latest()
            ->get();

        return view('accounts.index', compact('accounts'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();

        return view('accounts.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'required',
            'name' => 'required',
            'opening_balance' => 'required|numeric',
        ]);

        Account::create($request->all());

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Account berhasil ditambahkan');
    }

    public function edit(Account $account)
    {
        $companies = Company::orderBy('name')->get();

        return view('accounts.edit', compact(
            'account',
            'companies'
        ));
    }

    public function update(Request $request, Account $account)
    {
        $request->validate([
            'company_id' => 'required',
            'name' => 'required',
            'opening_balance' => 'required|numeric',
        ]);

        $account->update($request->all());

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Account berhasil diupdate');
    }

    public function destroy(Account $account)
    {
        $account->delete();

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Account berhasil dihapus');
    }
}