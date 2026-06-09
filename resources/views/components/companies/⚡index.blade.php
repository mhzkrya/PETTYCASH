<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div class="p-6">

    <h1 class="text-3xl font-bold mb-6">
        Companies
    </h1>

    <div class="bg-white rounded-lg shadow p-4">

        <button
            class="bg-blue-600 text-white px-4 py-2 rounded mb-4">
            Tambah Company
        </button>

        <table class="w-full border">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 border">ID</th>
                    <th class="p-3 border">Name</th>
                    <th class="p-3 border">Email</th>
                    <th class="p-3 border">Phone</th>
                    <th class="p-3 border">Action</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td class="p-3 border">1</td>
                    <td class="p-3 border">PT Demo</td>
                    <td class="p-3 border">demo@mail.com</td>
                    <td class="p-3 border">08123456789</td>
                    <td class="p-3 border">
                        Edit | Delete
                    </td>
                </tr>
            </tbody>

        </table>

    </div>

</div>