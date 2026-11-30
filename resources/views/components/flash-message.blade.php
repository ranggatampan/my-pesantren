@if (session('success'))
    <div class="mt-6 flex items-start gap-3 rounded-2xl border border-pine-200 bg-pine-50 px-5 py-4 text-sm text-pine-800" role="status">
        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-pine-100 text-pine-700">
            <x-icon name="check" class="h-4 w-4" />
        </span>
        <p class="pt-1">{{ session('success') }}</p>
    </div>
@elseif (session('error'))
    <div class="mt-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800" role="alert">
        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-red-100 text-red-700">
            <x-icon name="alert-circle" class="h-4 w-4" />
        </span>
        <p class="pt-1">{{ session('error') }}</p>
    </div>
@elseif (session('info'))
    <div class="mt-6 flex items-start gap-3 rounded-2xl border border-pine-200 bg-pine-50 px-5 py-4 text-sm text-pine-800" role="status">
        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-pine-100 text-pine-700">
            <x-icon name="alert-circle" class="h-4 w-4" />
        </span>
        <p class="pt-1">{{ session('info') }}</p>
    </div>
@elseif ($errors->any())
    <div class="mt-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800" role="alert">
        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-red-100 text-red-700">
            <x-icon name="alert-circle" class="h-4 w-4" />
        </span>
        <div class="pt-1">
            <p class="font-semibold">Periksa kembali data yang Anda isi.</p>
            <ul class="mt-1 list-disc space-y-0.5 pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
