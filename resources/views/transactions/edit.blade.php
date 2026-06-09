<x-layouts::app :title="'Edit Transaksi'">

    <div class="max-w-4xl">

        <h1 class="text-3xl font-bold mb-6">
            Edit Transaksi
        </h1>

        <form action="{{ route('transactions.update', $transaction) }}"
              method="POST"
              enctype="multipart/form-data"
              class="bg-white rounded-xl border p-6 space-y-4">

            @csrf
            @method('PUT')

            <div>
                <label class="block mb-2">
                    Company
                </label>

                <select name="company_id"
                        class="w-full border rounded-lg p-3">

            @foreach($companies as $company)

                <option value="{{ $company->id }}"
                    {{ $transaction->company_id == $company->id ? 'selected' : '' }}>

                    {{ $company->name }}

                </option>

            @endforeach

                </select>
            </div>

            <div>
                <label class="block mb-2">
                    Account
                </label>

                <select name="account_id"
                        class="w-full border rounded-lg p-3">

                    @foreach($accounts as $account)

    <option value="{{ $account->id }}"
        {{ $transaction->account_id == $account->id ? 'selected' : '' }}>

        {{ $account->name }}

    </option>

@endforeach

                </select>
            </div>

            <div>
                <label class="block mb-2">
                    Category
                </label>

                <select name="category_id"
                        class="w-full border rounded-lg p-3">

                    @foreach($categories as $category)

    <option value="{{ $category->id }}"
        {{ $transaction->category_id == $category->id ? 'selected' : '' }}>

        {{ $category->name }}
        ({{ ucfirst($category->type) }})

    </option>

@endforeach

                </select>
            </div>

            <div>
                <label class="block mb-2">
                    Transaction Date
                </label>

                <input
                    type="date"
                    name="transaction_date"
                    value="{{ $transaction->transaction_date }}"
                    class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2">
                    Amount
                </label>

                <input
    type="number"
    name="amount"
    value="{{ $transaction->amount }}"
    class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2">
                    Description
                </label>

                <textarea
    name="description"
    rows="4"
    class="w-full border rounded-lg p-3">{{ $transaction->description }}</textarea>
            </div>
            <div>
                <label class="block mb-2">
                    Bukti Transaksi
                </label>
        @if($transaction->attachment)

    <div>
        <label class="block mb-2">
            Bukti Saat Ini
        </label>

        <a href="{{ asset('storage/'.$transaction->attachment) }}"
           target="_blank"
           class="text-blue-600">

            Lihat Bukti

        </a>
    </div>

@endif
                <input
                    type="file"
                    name="attachment"
                    class="w-full border rounded-lg p-3">
            </div>
            <button type="submit" class="bg-blue-600 text-white px-5 py-3 rounded-lg"> 
                Update 
            </button> 
            <a href="{{ url()->previous() }}" class="bg-gray-500 text-white px-5 py-3 rounded-lg"> 
                Kembali 
            </a>

        </form>

    </div>

</x-layouts::app>