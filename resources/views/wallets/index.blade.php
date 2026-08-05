@extends('layouts.app')

@section('title', 'Wallets')

@section('content')

<div class="space-y-6">
    <x-navbar
        title="Wallets"
        subtitle="Manage your personal sources of funds">

        <a
            href="{{ route('wallets.create') }}"
            class="inline-flex w-full items-center justify-center
                   rounded-xl bg-emerald-500 px-5 py-3
                   font-medium text-white transition
                   hover:bg-emerald-600 sm:w-auto">
            Add Wallet
        </a>
    </x-navbar>

    @if(session('success'))
        <div
            class="rounded-xl border border-emerald-200
                   bg-emerald-50 px-4 py-3 text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Total Balance --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm md:p-6">

        <p class="text-sm text-slate-500">
            Total Balance
        </p>

        <h2
            class="mt-2 break-words text-3xl font-bold
                   text-slate-800 md:text-4xl">
            Rp {{ number_format($totalBalance, 0, ',', '.') }}
        </h2>
    </div>

    {{-- Wallet Cards --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">

        @forelse($wallets as $wallet)
            <article
                class="overflow-hidden rounded-2xl
                       bg-white shadow-sm
                       transition hover:-translate-y-1
                       hover:shadow-lg">

                {{-- Accent Header --}}
                <div class="h-2 {{ $wallet->accent_color }}"></div>

                {{-- Card Content --}}
                <div class="flex min-h-72 flex-col p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-sm text-slate-500">
                                {{ $wallet->category->name }}
                            </p>

                            <h3
                                class="mt-1 break-words
                                       text-xl font-bold
                                       text-slate-800">
                                {{ $wallet->name }}
                            </h3>
                        </div>

                        <span
                            class="mt-1 h-4 w-4 shrink-0 rounded-full
                                   {{ $wallet->accent_color }}">
                        </span>
                    </div>

                    <p
                        class="mt-6 break-words
                               text-2xl font-bold
                               text-slate-800">
                        Rp {{ number_format($wallet->balance, 0, ',', '.') }}
                    </p>

                    @if($wallet->description)
                        <p
                            class="mt-3 break-words
                                   text-sm text-slate-500">
                            {{ $wallet->description }}
                        </p>
                    @endif

                    <div
                        class="mt-auto flex flex-wrap
                               justify-end gap-3 pt-6">
                        <a
                            href="{{ route('wallets.edit', $wallet) }}"
                            class="rounded-lg border border-slate-300
                                   px-4 py-2 text-sm text-slate-700
                                   transition hover:bg-slate-50">
                            Edit
                        </a>

                        <form
                            action="{{ route('wallets.destroy', $wallet) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                type="button"
                                data-confirm
                                data-confirm-title="Delete Wallet"
                                data-confirm-message="Are you sure you want to delete '{{ $wallet->name }}'? This action cannot be undone."
                                data-confirm-button="Delete"
                                data-confirm-type="danger"
                                class="rounded-lg bg-red-50 px-4 py-2
                                       text-sm text-red-600 transition
                                       hover:bg-red-100">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </article>

        @empty
            <div
                class="rounded-2xl bg-white p-10
                       text-center shadow-sm
                       md:col-span-2 xl:col-span-3">
                <h3 class="text-lg font-semibold text-slate-700">
                    No wallets found
                </h3>

                <p class="mt-2 text-slate-500">
                    Add your first bank account,
                    e-wallet, or other wallet.
                </p>

                <a
                    href="{{ route('wallets.create') }}"
                    class="mt-5 inline-flex rounded-xl
                           bg-emerald-500 px-5 py-3
                           font-medium text-white transition
                           hover:bg-emerald-600">
                    Add Wallet
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection