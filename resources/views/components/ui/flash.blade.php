@if (session('success'))
    <div x-data="{ show: true }"
         x-show="show"
         x-init="setTimeout(() => show = false, 5000)"
         class="mb-5 rounded-2xl bg-[#DCFCE7] border border-[#166534]/20 px-5 py-3.5 flex items-center justify-between gap-4 text-sm font-medium text-[#166534]">
        <span>{{ session('success') }}</span>
        <button @click="show = false" type="button" class="text-[#166534]/70 hover:text-[#166534]">&times;</button>
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }"
         x-show="show"
         class="mb-5 rounded-2xl bg-[#FEE2E2] border border-[#DC2626]/20 px-5 py-3.5 flex items-center justify-between gap-4 text-sm font-medium text-[#DC2626]">
        <span>{{ session('error') }}</span>
        <button @click="show = false" type="button" class="text-[#DC2626]/70 hover:text-[#DC2626]">&times;</button>
    </div>
@endif

@if ($errors->any())
    <div class="mb-5 rounded-2xl bg-[#FEE2E2] border border-[#DC2626]/20 px-5 py-3.5 text-sm text-[#DC2626]">
        <div class="font-semibold mb-1">Periksa kembali isian Anda:</div>
        <ul class="list-disc list-inside text-xs space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
