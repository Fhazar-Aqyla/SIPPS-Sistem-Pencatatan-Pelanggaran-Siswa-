@props([
    'name',
    'title' => 'Form Data',
    'maxWidth' => 'max-w-lg',
])

<div x-show="{{ $name }}"
     x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-xs"
     @keydown.escape.window="{{ $name }} = false">
    <div @click.outside="{{ $name }} = false"
         class="w-full {{ $maxWidth }} rounded-3xl bg-white p-6 sm:p-8 shadow-2xl border border-[#E5E7EB] max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-4 border-b border-[#E5E7EB]">
            <h3 class="font-serif text-xl font-bold text-[#1A1A1A]">{{ $title }}</h3>
            <button @click="{{ $name }} = false"
                    type="button"
                    class="p-1.5 rounded-lg text-[#787373] hover:bg-[#F5F7F5] cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="mt-5">
            {{ $slot }}
        </div>
    </div>
</div>
