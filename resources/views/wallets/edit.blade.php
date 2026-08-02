@extends('layouts.app')

@section('title', 'Edit Wallet')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <x-navbar
        title="Edit Wallet"
        subtitle="Update your wallet information"
    />

    <div class="bg-white rounded-2xl p-5 md:p-6 shadow">

        <form
            action="{{ route('wallets.update', $wallet) }}"
            method="POST"
            class="space-y-6">

            @csrf
            @method('PUT')

            @include('wallets.partials.form')

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                <a
                    href="{{ route('wallets.index') }}"
                    class="rounded-xl border border-slate-300 px-5 py-3
                           text-center text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="rounded-xl bg-emerald-500 px-5 py-3
                           font-medium text-white hover:bg-emerald-600">
                    Update Wallet
                </button>

            </div>

        </form>

    </div>

</div>
@endsection