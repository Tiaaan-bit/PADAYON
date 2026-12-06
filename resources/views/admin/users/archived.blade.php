@extends('layouts.admin')

@section('title', 'Archived Customers')

@section('content')

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Archived Customers
                </h1>
            </div>

            <a href="{{ route('admin.users') }}"
                class="px-4 py-2 rounded-lg bg-[#849753] text-white hover:bg-[#6F4E37] transition">
                Back to Customers
            </a>

        </div>


        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-[#F4EDDB] text-gray-700">
                        <tr>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Phone</th>
                            <th class="px-6 py-4">Archived By</th>
                            <th class="px-6 py-4">Archived Date</th>
                            <th class="px-6 py-4 text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($users as $user)
                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    {{ $user->name }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $user->email }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $user->phone ?? '—' }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $user->archivedBy?->name ?? 'Unknown' }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $user->deleted_at?->format('M d, Y h:i A') }}
                                </td>

                                <td class="px-6 py-4 text-center">

                                    <form method="POST" action="{{ route('admin.users.restore', $user->id) }}"
                                        onsubmit="return confirm('Restore this customer account?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-lg bg-[#849753] text-white
                                               hover:bg-[#6F4E37] transition text-xs font-semibold">
                                            Restore
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    No archived customers found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="p-5">
                {{ $users->links() }}
            </div>

        </div>

    </div>

@endsection
