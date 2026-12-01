@props([
    'students',
    'name' => 'siswa_id',
    'placeholder' => 'Ketik nama atau NIS siswa...',
])
@php
    $mapped = $students->map(fn ($s) => [
        'id' => $s->id,
        'label' => "{$s->nis} — {$s->nama} (".($s->kelas?->nama_kelas ?? '-').')',
        'search' => mb_strtolower("{$s->nis} {$s->nama} ".($s->kelas?->nama_kelas ?? '')),
    ])->values();
@endphp

<div x-data="{
        open: false,
        query: '',
        selectedId: '',
        selectedLabel: '',
        items: @js($mapped),
        get filtered() {
            const q = this.query.trim().toLowerCase();
            if (!q) return this.items.slice(0, 30);
            return this.items.filter(i => i.search.includes(q)).slice(0, 30);
        },
        choose(item) {
            this.selectedId = item.id;
            this.selectedLabel = item.label;
            this.query = item.label;
            this.open = false;
        }
    }"
     class="relative"
     @click.outside="open = false">
    <input type="hidden" name="{{ $name }}" :value="selectedId" required>

    <div class="relative">
        <input type="text"
               x-model="query"
               @focus="open = true"
               @input="open = true; if (query !== selectedLabel) { selectedId = ''; }"
               placeholder="{{ $placeholder }}"
               autocomplete="off"
               class="w-full h-11 pl-4 pr-9 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm text-[#1A1A1A] outline-none focus:bg-white focus:border-[#26652E]" />
        <button type="button"
                @click="open = !open"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-[#787373]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>
    </div>

    <div x-show="open"
         x-cloak
         class="absolute z-30 mt-1.5 w-full max-h-52 overflow-y-auto rounded-2xl bg-white border border-[#DCE5DD] shadow-lg py-1 text-xs">
        <template x-for="item in filtered" :key="item.id">
            <button type="button"
                    @click="choose(item)"
                    class="w-full text-left px-4 py-2.5 hover:bg-[#E9F0EA] text-[#1A1A1A] transition-colors"
                    :class="selectedId === item.id ? 'bg-[#E9F0EA] font-semibold text-[#26652E]' : ''"
                    x-text="item.label"></button>
        </template>
        <div x-show="filtered.length === 0" class="px-4 py-3 text-[#787373] text-center">
            Siswa tidak ditemukan.
        </div>
    </div>
</div>
