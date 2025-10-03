<div class="bg-white shadow-lg rounded-xl overflow-hidden">
    <!-- Header -->
    <div class="px-6 py-4 border-b bg-gradient-to-r from-indigo-500 to-purple-600">
        <h2 class="text-lg font-bold text-white">User List</h2>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full border-collapse">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Created At</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($users as $user)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-3 text-sm text-gray-700">{{ $user->id }}</td>
                        <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ $user->name }}</td>
                        <td class="px-6 py-3 text-sm text-gray-600">{{ $user->email }}</td>
                        <td class="px-6 py-3">
                            <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded-full">
                                {{ $user->created_at->format('M d, Y') }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>



    </div>
</div>
