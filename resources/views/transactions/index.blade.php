<x-layouts::app :title="'Transactions'">

@if(session('success')) <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-800">
{{ session('success') }} </div>
@endif

<div class="space-y-6">

<div class="flex justify-between items-center">

    <h1 class="text-3xl font-bold">
        Transactions
    </h1>

    <div class="flex gap-2">

        <a href="{{ route('transactions.export.pdf', request()->query()) }}"
           class="bg-red-600 text-white px-4 py-2 rounded-lg">

            Export PDF

        </a>

        <a href="{{ route('transactions.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg">

            Tambah Transaksi

        </a>

    </div>

</div>

<div class="bg-white rounded-xl border overflow-x-auto">

    <div class="bg-white rounded-xl border p-4">

        <form method="GET"
              action="{{ route('transactions.index') }}"
              class="flex gap-3 items-end">

            <div>
                <label class="block mb-1">
                    Dari
                </label>

                <input
                    type="date"
                    name="start_date"
                    value="{{ request('start_date') }}"
                    class="border rounded-lg p-2">
            </div>

            <div>
                <label class="block mb-1">
                    Sampai
                </label>

                <input
                    type="date"
                    name="end_date"
                    value="{{ request('end_date') }}"
                    class="border rounded-lg p-2">
            </div>

            <div>
                <label class="block mb-1">
                    Company
                </label>

                <select name="company_id"
                        class="border rounded-lg p-2">

                    <option value="">
                        Semua Company
                    </option>

                    @foreach($companies as $company)

                        <option value="{{ $company->id }}"
                            {{ request('company_id') == $company->id ? 'selected' : '' }}>

                            {{ $company->name }}

                        </option>

                    @endforeach

                </select>
            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg">

                Filter

            </button>

            <a href="{{ route('transactions.index') }}"
               class="bg-gray-500 text-white px-4 py-2 rounded-lg">

                Reset

            </a>

        </form>

    </div>

    <table class="min-w-max w-full">

        <thead>

            <tr>
                <th class="p-4 border-b">No</th>
                <th class="p-4 border-b">Tanggal</th>
                <th class="p-4 border-b">Company</th>
                <th class="p-4 border-b">Account</th>
                <th class="p-4 border-b">Category</th>
                <th class="p-4 border-b">Amount</th>
                <th class="p-4 border-b">Bukti</th>
                <th class="p-4 border-b">Status</th>
                <th class="p-4 border-b">Approved By</th>
                <th class="p-4 border-b">Approved At</th>
                <th class="p-4 border-b">Approval</th>
                <th class="p-4 border-b">Action</th>
            </tr>
        </thead>

        <tbody>

            <tbody>

@forelse($transactions as $trx)

    <tr>

        <td class="p-4 border-b">
            {{ $trx->transaction_no }}
        </td>

        <td class="p-4 border-b">
            {{ $trx->transaction_date }}
        </td>

        <td class="p-4 border-b">
            {{ $trx->company->name }}
        </td>

        <td class="p-4 border-b">
            {{ $trx->account->name }}
        </td>

        <td class="p-4 border-b">
            {{ $trx->category->name }}
        </td>

        <td class="p-4 border-b">
            Rp {{ number_format($trx->amount, 0, ',', '.') }}
        </td>

        <td class="p-4 border-b">

            @if($trx->attachment)

                <a
                    href="{{ asset('storage/'.$trx->attachment) }}"
                    target="_blank"
                    class="text-blue-600">

                    Lihat

                </a>

            @else

                -

            @endif

        </td>

        <td class="p-4 border-b">

            @if($trx->status == 'approved')

                <span class="px-2 py-1 bg-green-100 text-green-700 rounded">
                    Approved
                </span>

            @elseif($trx->status == 'pending')

                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded">
                    Pending
                </span>

            @elseif($trx->status == 'rejected')

                <span class="px-2 py-1 bg-red-100 text-red-700 rounded">
                    Rejected
                </span>

            @endif

        </td>

        <td class="p-4 border-b">
            {{ $trx->approver?->name ?? '-' }}
        </td>

        <td class="p-4 border-b">

            @if($trx->approved_at)

                {{ $trx->approved_at->format('d-m-Y H:i') }}

            @else

                -

            @endif

        </td>

        <td class="p-4 border-b">

            @if($trx->status == 'pending')

                <form
                    action="{{ route('transactions.approve', $trx) }}"
                    method="POST"
                    class="inline">

                    @csrf

                    <button
                        type="submit"
                        class="bg-green-600 text-white px-2 py-1 rounded">

                        Approve

                    </button>

                </form>

                <form
                    action="{{ route('transactions.reject', $trx) }}"
                    method="POST"
                    class="inline">

                    @csrf

                    <button
                        type="submit"
                        class="bg-red-600 text-white px-2 py-1 rounded">

                        Reject

                    </button>

                </form>

            @else

                <span class="text-gray-500">
        Selesai
    </span>

            @endif

        </td>

        <td class="p-4 border-b">

            @if($trx->status == 'pending')

                <a
                    href="{{ route('transactions.edit', $trx) }}"
                    class="text-blue-600 mr-3">

                    Edit

                </a>

                <form
                    action="{{ route('transactions.destroy', $trx) }}"
                    method="POST"
                    class="inline">

                    @csrf
                    @method('DELETE')

                    <button
                        onclick="return confirm('Hapus transaksi ini?')"
                        class="text-red-600">

                        Delete

                    </button>

                </form>

            @else

                -

            @endif

        </td>

    </tr>

@empty

    <tr>

        <td colspan="12"
            class="p-6 text-center text-gray-500">

            Belum ada transaksi

        </td>

    </tr>

@endforelse
</tbody>

        </tbody>

    </table>
<div class="p-4">
    {{ $transactions->links() }}
</div>
</div>

</div>

</x-layouts::app>
