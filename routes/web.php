<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\TransactionController;
use App\Models\Transaction;
use App\Models\Account;
use App\Models\Category;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
$income = \App\Models\Transaction::where(
    'status',
    'approved'
)
->where(
    'type',
    'income'
)
->whereMonth(
    'transaction_date',
    now()->month
)
->sum('amount');

$expense = \App\Models\Transaction::where(
    'status',
    'approved'
)
->where(
    'type',
    'expense'
)
->whereMonth(
    'transaction_date',
    now()->month
)
->sum('amount');

$openingBalance = \App\Models\Account::sum('opening_balance');

$totalIncome = Transaction::where(
    'status',
    'approved'
)
->where('type', 'income')
->sum('amount');

$totalExpense = Transaction::where(
    'status',
    'approved'
)
->where('type', 'expense')
->sum('amount');

$totalSaldo =
    $openingBalance
    + $totalIncome
    - $totalExpense;

    $totalTransactions = \App\Models\Transaction::count();

    $accounts = \App\Models\Account::with('transactions')
    ->orderBy('name')
    ->get();

    $topExpenses = \App\Models\Category::where('type', 'expense')
    ->withSum(
        ['transactions as total_expense' => function ($q) {
            $q->where('type', 'expense')
              ->where('status', 'approved');
        }],
        'amount'
    )
    ->orderByDesc('total_expense')
    ->take(5)
    ->get();
$recentTransactions = \App\Models\Transaction::with([
    'account',
    'category'
])
->where('status', 'approved')
->orderByDesc('transaction_date')
->take(5)
->get();

    $chartLabels = [];
    $chartIncome = [];
    $chartExpense = [];

for ($i = 11; $i >= 0; $i--) {

    $date = now()->subMonths($i);

    $chartLabels[] = $date->format('M Y');

    $chartIncome[] = \App\Models\Transaction::where('type', 'income')
        ->whereYear('transaction_date', $date->year)
        ->whereMonth('transaction_date', $date->month)
        ->sum('amount');

    $chartExpense[] = \App\Models\Transaction::where('type', 'expense')
        ->whereYear('transaction_date', $date->year)
        ->whereMonth('transaction_date', $date->month)
        ->sum('amount');
}


    return view('dashboard', compact(
    'income',
    'expense',
    'totalSaldo',
    'totalTransactions',
    'openingBalance',
    'accounts',
    'topExpenses',
    'recentTransactions',
    'chartLabels',
    'chartIncome',
    'chartExpense'
    ));

    })->name('dashboard');

    Route::resource('companies', CompanyController::class);

    Route::resource('categories', CategoryController::class);

    Route::resource('accounts', AccountController::class);

    Route::resource('transactions', TransactionController::class);
    Route::get(
    'transactions/export/pdf',
    [TransactionController::class, 'exportPdf']
    )->name('transactions.export.pdf');

    Route::post(
    'transactions/{transaction}/approve',
    [TransactionController::class, 'approve']
    )->name('transactions.approve');

    Route::post(
        'transactions/{transaction}/reject',
        [TransactionController::class, 'reject']
    )->name('transactions.reject');
    });

require __DIR__.'/settings.php';