<x-layouts::app :title="'Accounts'">

    @if(session('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-6">

        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-bold">
                Accounts
            </h1>

            <a href="{{ route('accounts.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                Tambah Account
            </a>
        </div>

        <div class="bg-white rounded-xl border overflow-hidden">

            <table class="w-full">

                <thead>
                    <tr>
                        <th class="p-4 border-b text-left">Company</th>
                        <th class="p-4 border-b text-left">Account</th>
                        <th class="p-4 border-b text-left">Opening Balance</th>
                        <th class="p-4 border-b text-left">Current Balance</th>
                        <th class="p-4 border-b text-left">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($accounts as $account)

                        <tr>

                            <td class="p-4 border-b">
                                {{ $account->company->name }}
                            </td>

                            <td class="p-4 border-b">
                                {{ $account->name }}
                            </td>

                            <td class="p-4 border-b">
                                Rp {{ number_format($account->opening_balance, 0, ',', '.') }}
                            </td>
                            <td class="p-4 border-b">
                                Rp {{ number_format($account->current_balance,0,',','.') }}
                            </td>
                            <td class="p-4 border-b">

                                <a href="{{ route('accounts.edit', $account->id) }}"
                                   class="text-blue-600">
                                    Edit
                                </a>

                                |

                                <form
                                    action="{{ route('accounts.destroy', $account->id) }}"
                                    method="POST"
                                    style="display:inline;">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Yakin hapus account ini?')"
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

                                Belum ada account

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-layouts::app>