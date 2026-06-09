<x-layouts::app :title="__('Petty Cash Dashboard')">

    <div class="space-y-6">

        <h1 class="text-3xl font-bold">
            Petty Cash Dashboard
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">

        <div class="bg-white dark:bg-neutral-900 p-6 rounded-xl border">
                <p class="text-sm text-gray-500">Opening Balance</p>
                <h2 class="text-2xl font-bold">
                    Rp {{ number_format($openingBalance, 0, ',', '.') }}
                </h2>
            </div>
    
        <div class="bg-white dark:bg-neutral-900 p-6 rounded-xl border">
                <p class="text-sm text-gray-500">Total Saldo</p>
                <h2 class="text-2xl font-bold">
                    Rp {{ number_format($totalSaldo, 0, ',', '.') }}
                </h2>
            </div>

            <div class="bg-white dark:bg-neutral-900 p-6 rounded-xl border">
                <p class="text-sm text-gray-500">Pemasukan Bulan Ini</p>
                <h2 class="text-2xl font-bold text-green-600">
                    Rp {{ number_format($income, 0, ',', '.') }}
                </h2>
            </div>

            <div class="bg-white dark:bg-neutral-900 p-6 rounded-xl border">
                <p class="text-sm text-gray-500">Pengeluaran Bulan Ini</p>
                <h2 class="text-2xl font-bold text-red-600">
                    Rp {{ number_format($expense, 0, ',', '.') }}
                </h2>
            </div>

            <div class="bg-white dark:bg-neutral-900 p-6 rounded-xl border">
                <p class="text-sm text-gray-500">Jumlah Transaksi</p>
                <h2 class="text-2xl font-bold">
                    {{ $totalTransactions }}
                </h2>
            </div>

        </div>

<h2 class="text-lg font-semibold mb-4"> Saldo Per Account </h2> 
    <div class="overflow-x-auto"> 
    <table class="w-full"> 
    <thead> 
    <tr> 
        <th class="text-left border-b p-3"> 
            Account    
        </th> 
       <th class="text-right border-b p-3">
             Saldo Saat Ini 
        </th> 
    </tr> 
    </thead> 
        <tbody> 
        @foreach($accounts as $account) 
        <tr> 
        <td class="border-b p-3"> 
            {{ $account->name }} 
        </td> 
        <td class="border-b p-3 text-right">
             @if($account->current_balance < 0) 

             <span class="text-red-600 font-semibold">
                 Rp {{ number_format($account->current_balance,0,',','.') }} 
            </span> 
                  @else 
            <span class="text-green-600 font-semibold"> 
                Rp {{ number_format($account->current_balance,0,',','.') }} 
            </span> 
                @endif 
            </td> 
            </tr> 
                @endforeach 
            </tbody> 
            </table> 
        </div>
        <div class="bg-white dark:bg-neutral-900 p-6 rounded-xl border">
<h2 class="text-lg font-semibold mb-4">
    Income vs Expense (12 Bulan)
</h2>

<div id="cashflow-chart"></div>
</div>
<div class="bg-white dark:bg-neutral-900 p-6 rounded-xl border">

<h2 class="text-lg font-semibold mb-4">
    Top Expense Category
</h2>

<table class="w-full">

    <thead>

        <tr>
            <th class="text-left border-b p-3">
                Category
            </th>

            <th class="text-right border-b p-3">
                Total Expense
            </th>
        </tr>

    </thead>

    <tbody>

        @forelse($topExpenses as $category)

            <tr>

                <td class="border-b p-3">
                    {{ $category->name }}
                </td>

                <td class="border-b p-3 text-right text-red-600 font-semibold">

                    Rp {{ number_format($category->total_expense ?? 0,0,',','.') }}

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="2" class="text-center p-4 text-gray-500">
                    Belum ada data
                </td>

            </tr>

        @endforelse

    </tbody>

</table>
</div>
        <!-- dari sini -->
         <div class="bg-white dark:bg-neutral-900 p-6 rounded-xl border">
<div class="flex justify-between items-center mb-4">

    <h2 class="text-lg font-semibold">
        Transaksi Terakhir
    </h2>

    <a href="{{ route('transactions.index') }}"
       class="text-blue-600 text-sm">

        Lihat Semua

    </a>

</div>

<div class="space-y-3">

    @forelse($recentTransactions as $trx)

        <div class="border rounded-lg p-4">

            <div class="flex justify-between">

                <div>

                    <p class="font-semibold">
                        {{ $trx->transaction_no }}
                    </p>

                    <p class="text-sm text-gray-500">
                        {{ $trx->category->name }}
                    </p>

                    <p class="text-sm text-gray-500">
                        {{ $trx->account->name }}
                    </p>

                </div>

                <div class="text-right">

                    @if($trx->type == 'income')

                        <p class="font-bold text-green-600">
                            + Rp {{ number_format($trx->amount,0,',','.') }}
                        </p>

                    @else

                        <p class="font-bold text-red-600">
                            - Rp {{ number_format($trx->amount,0,',','.') }}
                        </p>

                    @endif

                    <p class="text-xs text-gray-500">
                        {{ $trx->transaction_date }}
                    </p>

                </div>

            </div>

        </div>

    @empty

        <p class="text-gray-500">
            Belum ada transaksi.
        </p>

    @endforelse

</div>
</div>
        <!-- end disini -->
    </div>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>

var options = {

    series: [
        {
            name: 'Income',
            data: @json($chartIncome)
        },
        {
            name: 'Expense',
            data: @json($chartExpense)
        }
    ],

    colors: [
        '#16a34a', // hijau
        '#dc2626'  // merah
    ],

    chart: {
        type: 'bar',
        height: 350
    },

    xaxis: {
        categories: @json($chartLabels)
    },

    yaxis: {
        labels: {
            formatter: function(value) {
                return 'Rp ' + value.toLocaleString();
            }
        }
    }
};

var chart = new ApexCharts(
    document.querySelector("#cashflow-chart"),
    options
);

chart.render();

</script>
</x-layouts::app>