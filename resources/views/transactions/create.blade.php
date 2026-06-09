<x-layouts::app :title="'Tambah Transaksi'">

    <div class="max-w-4xl">

        <h1 class="text-3xl font-bold mb-6">
            Tambah Transaksi
        </h1>

        <form action="{{ route('transactions.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="bg-white rounded-xl border p-6 space-y-4">

            @csrf

            <div>
                <label class="block mb-2">
                    Company
                </label>

                <select name="company_id"
                        class="w-full border rounded-lg p-3">

                    @foreach($companies as $company)

                        <option value="{{ $company->id }}">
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

                        <option value="{{ $account->id }}">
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

                        <option value="{{ $category->id }}">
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
                    value="{{ date('Y-m-d') }}"
                    class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2">
                    Amount
                </label>

                <input
                    type="number"
                    name="amount"
                    class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="4"
                    class="w-full border rounded-lg p-3"></textarea>
            </div>
            <div>
                <label class="block mb-2">
                    Bukti Transaksi
                </label>

                <input
                    type="file"
                    name="attachment"
                    class="w-full border rounded-lg p-3">
            </div>
            <div class="flex gap-3">


            <button
                type="submit"
                class="bg-blue-600 text-white px-5 py-3 rounded-lg">

                Simpan

            </button>

            <a href="{{ url()->previous() }}"
            class="bg-red-500 text-white px-5 py-3 rounded-lg">

                Batal

            </a>
        </form>

    </div>

</x-layouts::app>