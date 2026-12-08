@extends('layouts.app')

@section('title', 'CVForge — Pembuat CV Otomatis')

@section('content')
<div
    x-data="cvBuilder({
        meta: @js($meta),
        sampleData: @js($sampleData),
        exportUrl: @js(route('cv.export-pdf', [], false)),
        csrfToken: @js(csrf_token()),
    })"
    class="flex h-screen flex-col overflow-hidden"
>
    @include('cv.partials.navbar')

    {{-- Mobile Pane Switcher --}}
    <div class="flex border-b border-slate-200 bg-white px-3 py-2 lg:hidden">
        <div class="grid w-full grid-cols-2 rounded-lg bg-slate-100 p-1 text-xs font-semibold">
            <button
                type="button"
                @click="mobilePane = 'editor'"
                :class="mobilePane === 'editor' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600'"
                class="rounded-md py-1.5 transition"
            >
                Editor Form
            </button>
            <button
                type="button"
                @click="mobilePane = 'preview'; $nextTick(() => updatePreviewScale())"
                :class="mobilePane === 'preview' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600'"
                class="rounded-md py-1.5 transition"
            >
                Live Preview A4
            </button>
        </div>
    </div>

    {{-- Main Split Workspace --}}
    <main class="grid min-h-0 flex-1 grid-cols-1 lg:grid-cols-12">
        {{-- Left Editor Panel --}}
        <section
            :class="mobilePane === 'editor' ? 'flex' : 'hidden lg:flex'"
            class="min-h-0 flex-col border-r border-slate-200/90 bg-slate-50 lg:col-span-5 xl:col-span-5"
        >
            @include('cv.partials.editor-tabs')

            <div class="cv-scroll min-h-0 flex-1 overflow-y-auto p-4 sm:p-5">
                <div x-show="activeTab === 'personal'" x-cloak>
                    @include('cv.partials.tabs.personal')
                </div>
                <div x-show="activeTab === 'experience'" x-cloak>
                    @include('cv.partials.tabs.experience')
                </div>
                <div x-show="activeTab === 'education'" x-cloak>
                    @include('cv.partials.tabs.education')
                </div>
                <div x-show="activeTab === 'skills'" x-cloak>
                    @include('cv.partials.tabs.skills')
                </div>
                <div x-show="activeTab === 'extras'" x-cloak>
                    @include('cv.partials.tabs.extras')
                </div>
                <div x-show="activeTab === 'design'" x-cloak>
                    @include('cv.partials.tabs.design')
                </div>
            </div>
        </section>

        {{-- Right Live Preview Panel --}}
        <section
            :class="mobilePane === 'preview' ? 'flex' : 'hidden lg:flex'"
            class="min-h-0 flex-col bg-slate-200/75 lg:col-span-7 xl:col-span-7"
        >
            @include('cv.partials.preview-pane')
        </section>
    </main>

    {{-- Toast Notification --}}
    <div
        x-show="toast.show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        x-cloak
        class="fixed right-4 bottom-4 z-50 max-w-sm rounded-xl px-4 py-3 text-sm font-medium text-white shadow-lg"
        :class="toast.type === 'error' ? 'bg-rose-600' : 'bg-slate-900'"
        role="status"
        aria-live="polite"
    >
        <span x-text="toast.message"></span>
    </div>
</div>
@endsection
