<x-layouts::app :title="'Edit Company'">

    <div class="max-w-3xl">

        <h1 class="text-3xl font-bold mb-6">
            Edit Company
        </h1>

        <form action="{{ route('companies.update', $company->id) }}"
              method="POST"
              class="bg-white rounded-xl border p-6 space-y-4">

            @csrf
            @method('PUT')

            <div>
                <label class="block mb-2">Nama</label>

                <input
                    type="text"
                    name="name"
                    value="{{ $company->name }}"
                    class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2">Email</label>

                <input
                    type="email"
                    name="email"
                    value="{{ $company->email }}"
                    class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2">Phone</label>

                <input
                    type="text"
                    name="phone"
                    value="{{ $company->phone }}"
                    class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2">Address</label>

                <textarea
                    name="address"
                    class="w-full border rounded-lg p-3">{{ $company->address }}</textarea>
            </div>

            <div>
                <label class="block mb-2">Status</label>

                <select
                    name="status"
                    class="w-full border rounded-lg p-3">

                    <option value="active"
                        {{ $company->status == 'active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="inactive"
                        {{ $company->status == 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>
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