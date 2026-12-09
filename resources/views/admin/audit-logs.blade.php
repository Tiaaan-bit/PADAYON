@extends('layouts.admin')

@section('title', 'Audit Logs - Padayon Massage Center')

@section('content')

    <div class="px-4 py-6 sm:px-6 lg:px-8 space-y-6">

        {{-- Page Header --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Authentication Audit Logs
            </h1>
        </div>

        {{-- Statistics --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Activities --}}
            <div class="rounded-2xl border border-[#849753]/10 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total Activities</p>
                        <h2 class="mt-2 text-3xl font-bold text-[#6F4E37]">
                            {{ number_format($totalLogs) }}
                        </h2>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#849753]/10 text-[#849753]">
                        <i class="fa-solid fa-clipboard-list text-xl"></i>
                    </div>
                </div>
            </div>

            {{-- Successful Logins --}}
            <div class="rounded-2xl border border-[#849753]/10 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Successful Logins</p>
                        <h2 class="mt-2 text-3xl font-bold text-green-700">
                            {{ number_format($successfulLogins) }}
                        </h2>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 text-green-700">
                        <i class="fa-solid fa-right-to-bracket text-xl"></i>
                    </div>
                </div>
            </div>

            {{-- Failed Logins --}}
            <div class="rounded-2xl border border-[#849753]/10 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Failed Logins</p>
                        <h2 class="mt-2 text-3xl font-bold text-red-600">
                            {{ number_format($failedLogins) }}
                        </h2>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-100 text-red-600">
                        <i class="fa-solid fa-shield-halved text-xl"></i>
                    </div>
                </div>
            </div>

            {{-- Registrations --}}
            <div class="rounded-2xl border border-[#849753]/10 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Registrations</p>
                        <h2 class="mt-2 text-3xl font-bold text-blue-700">
                            {{ number_format($registrations) }}
                        </h2>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                        <i class="fa-solid fa-user-plus text-xl"></i>
                    </div>
                </div>
            </div>

        </div>

        {{-- Audit Logs Table --}}
        <div class="overflow-hidden rounded-2xl border border-[#849753]/10 bg-white shadow-sm">

            {{-- Table Header --}}
            <div class="border-b border-gray-100 p-5">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                    <div>
                        <h2 class="text-lg font-bold text-[#6F4E37]">
                            Activity History
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Records of authentication activities.
                        </p>
                    </div>

                    {{-- Filters --}}
                    <form method="GET" action="{{ route('admin.audit-logs') }}"
                        class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">

                        {{-- Search --}}
                        <div class="relative">
                            <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>

                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search activity or email..."
                                class="w-full rounded-xl border border-gray-200 py-2.5 pl-9 pr-3 text-sm outline-none transition focus:border-[#849753] focus:ring-2 focus:ring-[#849753]/10">
                        </div>

                        {{-- Activity Filter --}}
                        <select name="action"
                            class="rounded-xl border border-gray-200 px-3 py-2.5 text-sm outline-none transition focus:border-[#849753]">

                            <option value="">All Activities</option>

                            <option value="login" @selected(request('action') === 'login')>
                                Successful Login
                            </option>

                            <option value="logout" @selected(request('action') === 'logout')>
                                Logout
                            </option>

                            <option value="failed_login" @selected(request('action') === 'failed_login')>
                                Failed Login
                            </option>

                            <option value="created" @selected(request('action') === 'created')>
                                Registration
                            </option>

                        </select>

                        {{-- Account Type Filter --}}
                        <select name="user_type"
                            class="rounded-xl border border-gray-200 px-3 py-2.5 text-sm outline-none transition focus:border-[#849753]">

                            <option value="">All Account Types</option>

                            <option value="admin" @selected(request('user_type') === 'admin')>
                                Admin
                            </option>

                            <option value="staff" @selected(request('user_type') === 'staff')>
                                Staff
                            </option>

                            <option value="therapist" @selected(request('user_type') === 'therapist')>
                                Therapist
                            </option>

                            <option value="customer" @selected(request('user_type') === 'customer')>
                                Customer
                            </option>

                        </select>

                        {{-- Filter Buttons --}}
                        <div class="flex gap-2 sm:col-span-2 xl:col-span-3 xl:justify-end">

                            <a href="{{ route('admin.audit-logs') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                                <i class="fa-solid fa-rotate-left mr-2"></i>
                                Reset
                            </a>

                            <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-[#849753] px-5 py-2 text-sm font-semibold text-white transition hover:bg-[#718345]">
                                <i class="fa-solid fa-filter mr-2"></i>
                                Apply Filters
                            </button>

                        </div>

                    </form>

                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">

                <table class="w-full whitespace-nowrap text-left">

                    <thead class="bg-[#F8F6F2] text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Activity</th>
                            <th class="px-6 py-4 font-semibold">Account</th>
                            <th class="px-6 py-4 font-semibold">IP Address</th>
                            <th class="px-6 py-4 font-semibold">Description</th>
                            <th class="px-6 py-4 font-semibold">Date & Time</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($auditLogs as $log)
                            <tr class="transition hover:bg-[#F8F6F2]/70">

                                {{-- Activity --}}
                                <td class="px-6 py-4">

                                    @switch($log->action)
                                        @case('login')
                                            <span
                                                class="inline-flex items-center gap-2 rounded-full bg-green-100 px-3 py-1.5 text-xs font-semibold text-green-700">
                                                <i class="fa-solid fa-right-to-bracket"></i>
                                                Login
                                            </span>
                                        @break

                                        @case('logout')
                                            <span
                                                class="inline-flex items-center gap-2 rounded-full bg-orange-100 px-3 py-1.5 text-xs font-semibold text-orange-700">
                                                <i class="fa-solid fa-right-from-bracket"></i>
                                                Logout
                                            </span>
                                        @break

                                        @case('failed_login')
                                            <span
                                                class="inline-flex items-center gap-2 rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700">
                                                <i class="fa-solid fa-circle-exclamation"></i>
                                                Failed Login
                                            </span>
                                        @break

                                        @case('created')
                                        @case('registered')
                                            <span
                                                class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                                <i class="fa-solid fa-user-plus"></i>
                                                Registration
                                            </span>
                                        @break

                                        @default
                                            <span
                                                class="inline-flex items-center gap-2 rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-600">
                                                <i class="fa-solid fa-circle-info"></i>
                                                {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                            </span>
                                    @endswitch

                                </td>

                                {{-- Account --}}
                                <td class="px-6 py-4">
                                    <div class="flex flex-col items-start gap-1">

                                        <span class="font-semibold text-gray-800">
                                            {{ $log->actor?->name ?? 'Unknown Account' }}
                                        </span>

                                        @if ($log->action === 'failed_login' && !empty($log->new_values['email']))
                                            <span class="text-xs text-gray-500">
                                                Attempted email: {{ $log->new_values['email'] }}
                                            </span>
                                        @endif

                                        <span
                                            class="inline-flex rounded-md bg-[#849753]/10 px-2 py-1 text-xs font-medium capitalize text-[#718345]">
                                            {{ $log->user_type ?? 'Unknown Type' }}
                                        </span>

                                    </div>
                                </td>

                                {{-- IP Address --}}
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $log->ip_address ?? 'N/A' }}
                                </td>

                                {{-- Description --}}
                                <td class="max-w-xs whitespace-normal px-6 py-4 text-sm text-gray-600">
                                    {{ $log->description }}
                                </td>

                                {{-- Date and Time --}}
                                <td class="px-6 py-4">

                                    <div class="text-sm font-medium text-gray-700">
                                        {{ $log->created_at?->format('M d, Y') ?? 'N/A' }}
                                    </div>

                                    <div class="mt-1 text-xs text-gray-400">
                                        {{ $log->created_at?->format('h:i A') ?? '' }}
                                    </div>

                                </td>

                            </tr>

                            @empty

                                {{-- Empty State --}}
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">

                                        <div
                                            class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#849753]/10 text-[#849753]">
                                            <i class="fa-solid fa-clipboard-list text-2xl"></i>
                                        </div>

                                        <h3 class="mt-4 font-semibold text-[#6F4E37]">
                                            No Audit Logs Found
                                        </h3>

                                        <p class="mt-1 text-sm text-gray-500">
                                            No authentication activities match your search.
                                        </p>

                                        @if (request()->hasAny(['search', 'action', 'user_type']))
                                            <a href="{{ route('admin.audit-logs') }}"
                                                class="mt-4 inline-flex items-center text-sm font-semibold text-[#849753] hover:text-[#6F4E37]">
                                                Clear filters
                                                <i class="fa-solid fa-arrow-right ml-2"></i>
                                            </a>
                                        @endif

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                @if ($auditLogs->total() > 0)
                    <div
                        class="flex flex-col gap-3 border-t border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

                        <p class="text-sm text-gray-500">
                            Showing
                            <span class="font-semibold text-gray-700">
                                {{ $auditLogs->firstItem() ?? 0 }}
                            </span>
                            to
                            <span class="font-semibold text-gray-700">
                                {{ $auditLogs->lastItem() ?? 0 }}
                            </span>
                            of
                            <span class="font-semibold text-gray-700">
                                {{ number_format($auditLogs->total()) }}
                            </span>
                            activities
                        </p>

                        <div>
                            {{ $auditLogs->links() }}
                        </div>

                    </div>
                @endif

            </div>

        </div>

    @endsection
