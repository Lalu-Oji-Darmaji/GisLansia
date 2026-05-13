@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-4">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

        {{-- Header Form --}}
        <div class="p-6 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100">
            <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Edit Role</h2>
        </div>

        {{-- Form Section --}}
        <form action="{{ route('roles.post.edit', $role->id) }}" method="POST" class="p-8 space-y-6">
            @csrf

            {{-- Nama Role --}}
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Nama Role <span class="text-amber-500 normal-case font-normal ml-1">(Pastikan nama tetap deskriptif)</span>
                </label>
                <div class="relative">
                    <input type="text" name="name" id="name" required
                        value="{{ old('name', $role->name) }}"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all outline-none text-sm font-medium text-slate-700"
                        placeholder="Masukkan nama role">
                </div>
            </div>

            {{-- Footer / Buttons --}}
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <a href="{{ route('roles.index') }}"
                    class="px-5 py-2.5 text-sm font-bold text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-all">
                    Batal
                </a>
                <button type="submit"
                    class="px-8 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-amber-100 active:scale-95 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Update Role
                </button>
            </div>
        </form>
    </div>
</div>
@endsection