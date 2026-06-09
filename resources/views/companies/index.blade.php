<x-layouts::app :title="'Companies'">

    <div class="space-y-6">

        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-bold">
                Companies
            </h1>
<a href="{{ route('companies.create') }}"
   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
    Tambah Company
</a>
        </div>

        <div class="bg-white dark:bg-neutral-900 rounded-xl border overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-100 dark:bg-neutral-800">
                    <tr>
                        <th class="text-left p-4 border-b">ID</th>
                        <th class="text-left p-4 border-b">Name</th>
                        <th class="text-left p-4 border-b">Email</th>
                        <th class="text-left p-4 border-b">Phone</th>
                        <th class="text-left p-4 border-b">Status</th>
                        <th class="text-left p-4 border-b">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($companies as $company)
                        <tr class="border-b">

                            <td class="p-4">
                                {{ $company->id }}
                            </td>

                            <td class="p-4">
                                {{ $company->name }}
                            </td>

                            <td class="p-4">
                                {{ $company->email }}
                            </td>

                            <td class="p-4">
                                {{ $company->phone }}
                            </td>

                            <td class="p-4">
                                {{ $company->status }}
                            </td>

                            <td class="p-4">
                                <a href="{{ route('companies.edit', $company->id) }}" class="text-blue-600">
                                Edit
                                </a>

                                |
        <form
        action="{{ route('companies.destroy', $company->id) }}"
        method="POST"
        style="display:inline;">

        @csrf
        @method('DELETE')

            <button
            type="submit"
            onclick="return confirm('Yakin hapus company ini?')"
            class="text-red-600">

            Delete

            </button>

        </form>
                            </td>

                        </tr>
                    @empty

                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">
                                Belum ada data company
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-layouts::app>