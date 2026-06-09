<x-layouts::app :title="'Tambah Category'">

    <div class="max-w-3xl">

        <h1 class="text-3xl font-bold mb-6">
            Tambah Category
        </h1>

        <form action="{{ route('categories.store') }}"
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
                    Category Name
                </label>

                <input
                    type="text"
                    name="name"
                    class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2">
                    Type
                </label>

                <select
                    name="type"
                    class="w-full border rounded-lg p-3">

                    <option value="income">
                        Income
                    </option>

                    <option value="expense">
                        Expense
                    </option>

                </select>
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