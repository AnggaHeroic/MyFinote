<div
    class="bg-gradient-to-r
           from-emerald-500
           to-emerald-600
           rounded-3xl
           p-8
           text-white
           shadow-lg">

    <p class="text-emerald-100">
        Current Balance
    </p>

    <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-2 break-words">
        Rp {{ number_format($balance,0,',','.') }}
    </h1>
</div>