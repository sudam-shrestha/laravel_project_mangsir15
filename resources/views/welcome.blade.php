<x-layout>



    {{-- Hero --}}
    <section class="bg-emerald-900 text-white">
        <div class="mx-auto max-w-6xl px-6 pb-20 pt-10 md:pb-28">
            <h1 class="max-w-2xl text-4xl font-bold leading-tight md:text-5xl">
                A place where every student learns to think, ask and grow.
            </h1>
            <p class="mt-5 max-w-xl text-lg text-emerald-100">
                Small classes, caring teachers and a curriculum that prepares students for college and for life.
            </p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="/admission"
                    class="rounded bg-amber-400 px-6 py-3 font-semibold text-emerald-950 hover:bg-amber-300">Apply for
                    admission</a>
                <a href="/courses"
                    class="rounded border border-emerald-300 px-6 py-3 font-semibold hover:bg-emerald-800">View
                    courses</a>
            </div>
        </div>
    </section>

    {{-- Numbers --}}
    <section class="mx-auto max-w-6xl px-6 py-12">
        <dl class="grid grid-cols-2 gap-6 md:grid-cols-4">
            <div>
                <dt class="text-sm text-slate-500">Founded</dt>
                <dd class="text-2xl font-bold text-emerald-900">1998</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Students</dt>
                <dd class="text-2xl font-bold text-emerald-900">850+</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Teachers</dt>
                <dd class="text-2xl font-bold text-emerald-900">45</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Students per class</dt>
                <dd class="text-2xl font-bold text-emerald-900">25 or fewer</dd>
            </div>
        </dl>
    </section>

    {{-- Courses preview --}}
    <section class="border-y border-stone-200 bg-white">
        <div class="mx-auto max-w-6xl px-6 py-14">
            <div class="flex items-end justify-between">
                <h2 class="text-2xl font-bold text-emerald-900">What we teach</h2>
                <a href="/courses"
                    class="font-semibold text-emerald-800 underline underline-offset-4 hover:text-emerald-600">All
                    courses</a>
            </div>

            <ul class="mt-8 divide-y divide-stone-200">
                <li class="py-4 md:flex md:items-baseline md:gap-8">
                    <h3 class="w-56 shrink-0 font-semibold">Science</h3>
                    <p class="text-slate-600">Physics, chemistry and biology with weekly lab work.</p>
                </li>
                <li class="py-4 md:flex md:items-baseline md:gap-8">
                    <h3 class="w-56 shrink-0 font-semibold">Mathematics</h3>
                    <p class="text-slate-600">From algebra to calculus, taught through problem solving.</p>
                </li>
                <li class="py-4 md:flex md:items-baseline md:gap-8">
                    <h3 class="w-56 shrink-0 font-semibold">Computer Studies</h3>
                    <p class="text-slate-600">Programming basics, digital skills and safe use of the internet.</p>
                </li>
                <li class="py-4 md:flex md:items-baseline md:gap-8">
                    <h3 class="w-56 shrink-0 font-semibold">Languages</h3>
                    <p class="text-slate-600">English and Nepali, with reading, writing and public speaking.</p>
                </li>
            </ul>
        </div>
    </section>

    {{-- Admission call to action --}}
    <section class="mx-auto max-w-6xl px-6 py-14">
        <div class="rounded-lg bg-amber-100 p-8 md:flex md:items-center md:justify-between md:p-10">
            <div>
                <h2 class="text-2xl font-bold text-emerald-950">Admissions are open for the new session</h2>
                <p class="mt-2 text-slate-700">Fill in the form online, then visit the school office with your
                    documents.</p>
            </div>
            <a href="/admission"
                class="mt-6 inline-block rounded bg-emerald-900 px-6 py-3 font-semibold text-white hover:bg-emerald-800 md:mt-0">Start
                application</a>
        </div>
    </section>



</x-layout>
