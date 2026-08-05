<div
    id="confirmationModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center px-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="confirmationTitle">

    <div
        id="confirmationOverlay"
        class="absolute inset-0 bg-slate-950/60">
    </div>

    <div
        class="relative z-10 w-full max-w-md
               rounded-2xl bg-white p-6 shadow-2xl">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h3
                    id="confirmationTitle"
                    class="text-xl font-bold text-slate-800">
                    Confirmation
                </h3>

                <p
                    id="confirmationMessage"
                    class="mt-2 text-sm leading-6 text-slate-500">
                    Are you sure?
                </p>
            </div>

            <button
                type="button"
                id="confirmationClose"
                class="rounded-lg p-2 text-slate-400
                       hover:bg-slate-100
                       hover:text-slate-700">
                ✕
            </button>
        </div>

        <div
            class="mt-6 flex flex-col-reverse gap-3
                   sm:flex-row sm:justify-end">
            <button
                id="confirmationCancel"
                type="button"
                class="rounded-xl border
                       border-slate-300
                       px-5 py-3">
                Cancel
            </button>

            <button
                id="confirmationConfirm"
                type="button"
                class="rounded-xl
                       bg-emerald-500
                       px-5 py-3
                       text-white">
                Save
            </button>
        </div>
    </div>
</div>