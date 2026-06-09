<x-layouts::app :title="'Tambah Account'">

    <div class="max-w-3xl">

        <h1 class="text-3xl font-bold mb-6">
            Tambah Account
        </h1>

        <form action="{{ route('accounts.store') }}"
              method="POST"
              class="bg-white rounded-xl border p-6 space-y-4">

            @csrf

            <div>
                <label class="block mb-2">
                    Company
                </label>

                <select
                    name="company_id"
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
                    Account Name
                </label>

                <input
                    type="text"
                    name="name"
                    class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2">
                    Opening Balance
                </label>

                <input
                    type="number"
                    name="opening_balance"
                    value="0"
                    class="w-full border rounded-lg p-3">
            </div>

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