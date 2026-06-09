<x-layouts::app :title="'Tambah Company'">

    <div class="max-w-3xl">

        <h1 class="text-3xl font-bold mb-6">
            Tambah Company
        </h1>

        <form action="{{ route('companies.store') }}"
              method="POST"
              class="bg-white rounded-xl border p-6 space-y-4">

            @csrf

            <div>
                <label class="block mb-2">Nama</label>
                <input type="text"
                       name="name"
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2">Email</label>
                <input type="email"
                       name="email"
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2">Phone</label>
                <input type="text"
                       name="phone"
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2">Address</label>
                <textarea name="address"
                          class="w-full border rounded-lg p-3"></textarea>
            </div>

            <div>
                <label class="block mb-2">Status</label>

                <select name="status"
                        class="w-full border rounded-lg p-3">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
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