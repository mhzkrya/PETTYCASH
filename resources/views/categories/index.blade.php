<x-layouts::app :title="'Categories'">

    @if(session('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-6">

        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-bold">
                Categories
            </h1>

            <a href="{{ route('categories.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                Tambah Category
            </a>
        </div>

        <div class="bg-white rounded-xl border overflow-hidden">

            <table class="w-full">

                <thead>
    <tr>
        <th class="p-4 border-b text-left">Company</th>
        <th class="p-4 border-b text-left">Category</th>
        <th class="p-4 border-b text-left">Type</th>
        <th class="p-4 border-b text-left">Action</th>
    </tr>
</thead>
                <tbody>

                    @forelse($categories as $category)

                        <tr>

    <td class="p-4 border-b">
        {{ $category->company->name }}
    </td>

    <td class="p-4 border-b">
        {{ $category->name }}
    </td>

    <td class="p-4 border-b">
        {{ ucfirst($category->type) }}
    </td>

    <td class="p-4 border-b">

        <a href="{{ route('categories.edit', $category->id) }}"
           class="text-blue-600">
            Edit
        </a>

        |

        <form
            action="{{ route('categories.destroy', $category->id) }}"
            method="POST"
            style="display:inline;">

            @csrf
            @method('DELETE')

            <button
                type="submit"
                onclick="return confirm('Yakin hapus category ini?')"
                class="text-red-600">

                Delete

            </button>

        </form>

    </td>

</tr>
                    @empty

                        <tr>
                            <td colspan="4"
                                class="p-6 text-center text-gray-500">

                                Belum ada category

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-layouts::app>