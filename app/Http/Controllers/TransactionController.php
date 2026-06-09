<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Company;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function index(Request $request)
{
    $query = Transaction::with([
        'company',
        'account',
        'category',
        'user',
        'approver'
    ]);

    if ($request->filled('company_id')) {

        $query->where(
            'company_id',
            $request->company_id
        );
    }

    if ($request->filled('start_date')) {

        $query->whereDate(
            'transaction_date',
            '>=',
            $request->start_date
        );
    }

    if ($request->filled('end_date')) {

        $query->whereDate(
            'transaction_date',
            '<=',
            $request->end_date
        );
    }

    $transactions = $query
    ->latest()
    ->paginate(10)
    ->withQueryString();

    $companies = Company::orderBy('name')->get();

    return view('transactions.index', compact(
        'transactions',
        'companies'
    ));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();
        $accounts = Account::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('transactions.create', compact(
            'companies',
            'accounts',
            'categories'
        ));
    }
    public function store(Request $request)
{
    $request->validate([
        'company_id' => 'required',
        'account_id' => 'required',
        'category_id' => 'required',
        'transaction_date' => 'required|date',
        'amount' => 'required|numeric|min:1',
        'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    $lastId = Transaction::max('id') + 1;

    $attachment = null;

    if ($request->hasFile('attachment')) {

    $attachment = $request->file('attachment')
        ->store('transactions', 'public');
    }

    Transaction::create([
        'company_id'      => $request->company_id,
        'account_id'      => $request->account_id,
        'category_id'     => $request->category_id,
        'user_id'         => auth()->id(),
        'transaction_no'  => 'TRX-' . date('Ymd') . '-' . str_pad($lastId, 4, '0', STR_PAD_LEFT),
        'transaction_date'=> $request->transaction_date,
        'type'            => Category::find($request->category_id)->type,
        'amount'          => $request->amount,
        'description'     => $request->description,
        'status'          => 'pending',
        'attachment'      => $attachment,
    ]);

    return redirect()
        ->route('transactions.index')
        ->with('success', 'Transaksi berhasil ditambahkan');
    }
    public function edit(Transaction $transaction)
    {
    $companies = Company::orderBy('name')->get();
    $accounts = Account::orderBy('name')->get();
    $categories = Category::orderBy('name')->get();

    return view('transactions.edit', compact(
        'transaction',
        'companies',
        'accounts',
        'categories'
    ));
    }
public function update(Request $request, Transaction $transaction)
{
    $request->validate([
        'company_id' => 'required',
        'account_id' => 'required',
        'category_id' => 'required',
        'transaction_date' => 'required|date',
        'amount' => 'required|numeric|min:1',
    ]);
    $attachment = $transaction->attachment;

    if ($request->hasFile('attachment')) {

        $attachment = $request->file('attachment')
            ->store('transactions', 'public');
    }

    $transaction->update([
    'company_id'       => $request->company_id,
    'account_id'       => $request->account_id,
    'category_id'      => $request->category_id,
    'transaction_date' => $request->transaction_date,
    'type'             => Category::find($request->category_id)->type,
    'amount'           => $request->amount,
    'description'      => $request->description,
    'attachment'       => $attachment,
    ]);

    return redirect()
        ->route('transactions.index')
        ->with('success', 'Transaksi berhasil diupdate');
    }
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }
    public function exportPdf(Request $request)
    {
    $query = Transaction::with([
        'company',
        'account',
        'category',
        'user'
    ]);

    if ($request->filled('company_id')) {

        $query->where(
            'company_id',
            $request->company_id
        );
    }

    if ($request->filled('start_date')) {

        $query->whereDate(
            'transaction_date',
            '>=',
            $request->start_date
        );
    }

    if ($request->filled('end_date')) {

        $query->whereDate(
            'transaction_date',
            '<=',
            $request->end_date
        );
    }

    $transactions = $query
        ->orderBy('transaction_date')
        ->get();

    $totalIncome = $transactions
        ->where('type', 'income')
        ->sum('amount');

    $totalExpense = $transactions
    ->where('status', 'approved')
    ->where('type', 'expense')
    ->sum('amount');

    $accountsQuery = Account::with('transactions');

    if ($request->filled('company_id')) {

        $accountsQuery->where(
            'company_id',
            $request->company_id
        );
    }

    $accounts = $accountsQuery->get();

    $totalBalance = $accounts->sum(function ($account) {

        return $account->current_balance;

    });

    $company = null;

    if ($request->filled('company_id')) {

        $company = Company::find(
            $request->company_id
        );
    }

    $startDate = $request->start_date;
    $endDate = $request->end_date;

    $pdf = Pdf::loadView(
        'transactions.pdf',
        compact(
            'transactions',
            'accounts',
            'company',
            'startDate',
            'endDate',
            'totalIncome',
            'totalExpense',
            'totalBalance'
        )
    );

    return $pdf->download(
        'laporan-transaksi.pdf'
    );
    }
// awal
    public function approve(Transaction $transaction)
    {
    $transaction->update([
        'status'      => 'approved',
        'approved_by' => auth()->id(),
        'approved_at' => now(),
    ]);

    return back()->with(
        'success',
        'Transaksi berhasil di-approve'
    );
    }

    public function reject(Transaction $transaction)
    {
    $transaction->update([
        'status'      => 'rejected',
        'approved_by' => auth()->id(),
        'approved_at' => now(),
    ]);

    return back()->with(
        'success',
        'Transaksi berhasil di-reject'
    );
    }
// akhir
}