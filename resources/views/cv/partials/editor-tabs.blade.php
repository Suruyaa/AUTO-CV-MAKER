@php
    $tabs = [
        ['id' => 'personal', 'label' => 'Profil'],
        ['id' => 'experience', 'label' => 'Pengalaman'],
        ['id' => 'education', 'label' => 'Pendidikan'],
        ['id' => 'skills', 'label' => 'Keahlian'],
        ['id' => 'extras', 'label' => 'Tambahan'],
        ['id' => 'design', 'label' => 'Desain'],
    ];
@endphp

<nav class="shrink-0 border-b border-slate-200 bg-white px-3 pt-2.5" aria-label="Bagian CV">
    <div class="cv-scroll flex gap-1 overflow-x-auto pb-2.5">
        @foreach ($tabs as $tab)
            <button
                type="button"
                @click="activeTab = '{{ $tab['id'] }}'"
                :class="activeTab === '{{ $tab['id'] }}'
                    ? 'bg-slate-900 text-white shadow-xs'
                    : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'"
                class="shrink-0 rounded-lg px-3 py-1.5 text-xs font-semibold transition"
            >
                {{ $tab['label'] }}
            </button>
        @endforeach
    </div>
</nav>
