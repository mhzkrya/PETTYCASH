<!DOCTYPE html>

<html>
<head>
    <meta charset="utf-8">

```
<style>

    body{
        font-family: sans-serif;
        font-size: 12px;
    }

    h1,h2,h3,h4{
        margin: 5px 0;
    }

    .header{
        text-align:center;
        margin-bottom:20px;
    }

    .info{
        margin-bottom:20px;
    }

    table{
        width:100%;
        border-collapse:collapse;
        margin-bottom:15px;
    }

    th,td{
        border:1px solid #000;
        padding:6px;
    }

    th{
        background:#f2f2f2;
    }

    .text-right{
        text-align:right;
    }

    .summary{
        margin-top:10px;
    }

</style>
```

</head>

<body>

```
<div class="header">

    <h2>LAPORAN PETTY CASH</h2>

    <h4>
        {{ $company?->name ?? 'Semua Company' }}
    </h4>

</div>

<div class="info">

    <strong>Periode :</strong>

    {{ $startDate ?? '-' }}
    s/d
    {{ $endDate ?? '-' }}

    <br><br>

    <strong>Tanggal Cetak :</strong>

    {{ now()->format('d-m-Y H:i') }}

</div>

<h3>Ringkasan Saldo Account</h3>

<table>

    <thead>

        <tr>
            <th>Account</th>
            <th>Saldo Saat Ini</th>
        </tr>

    </thead>

    <tbody>

        @foreach($accounts as $account)

            <tr>

                <td>
                    {{ $account->name }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($account->current_balance,0,',','.') }}
                </td>

            </tr>

        @endforeach

        <tr>

            <th>Total Saldo</th>

            <th class="text-right">
                Rp {{ number_format($totalBalance,0,',','.') }}
            </th>

        </tr>

    </tbody>

</table>

<h3>Ringkasan Transaksi</h3>

<table>

    <tr>
        <th>Total Income</th>
        <td class="text-right">
            Rp {{ number_format($totalIncome,0,',','.') }}
        </td>
    </tr>

    <tr>
        <th>Total Expense</th>
        <td class="text-right">
            Rp {{ number_format($totalExpense,0,',','.') }}
        </td>
    </tr>

    <tr>
        <th>Jumlah Transaksi</th>
        <td class="text-right">
            {{ $transactions->count() }}
        </td>
    </tr>

</table>

<h3>Detail Transaksi</h3>

<table>

    <thead>

        <tr>

            <th>No</th>
            <th>Tanggal</th>
            <th>No Transaksi</th>
            <th>Account</th>
            <th>Category</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Deskripsi</th>
            <th>User</th>

        </tr>

    </thead>

    <tbody>

        @foreach($transactions as $trx)

            <tr>

                <td>
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ \Carbon\Carbon::parse($trx->transaction_date)->format('d-m-Y') }}
                </td>

                <td>
                    {{ $trx->transaction_no }}
                </td>

                <td>
                    {{ $trx->account->name }}
                </td>

                <td>
                    {{ $trx->category->name }}
                </td>

                <td>
                    {{ ucfirst($trx->type) }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($trx->amount,0,',','.') }}
                </td>
                <td>
                    {{ $trx->description }}
                </td>
                <td>
                    {{ $trx->user->name }}
                </td>
            </tr>

        @endforeach

    </tbody>

</table>
```

</body>
</html>
