@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-4">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

        {{-- Header Form --}}
        <div class="p-6 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100">
            <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Tambah Role Baru</h2>
        </div>

        {{-- Form Section --}}
        <form action="{{ route('roles.store') }}" method="POST" class="p-8 space-y-6">
            @csrf

            {{-- Nama Role --}}
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Nama Role <span class="text-indigo-500 normal-case font-normal ml-1">(ex: Admin, Editor, Staff)</span>
                </label>
                <div class="relative">
                    <input type="text" name="name" id="name" required
                        class="w-full pl-4 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all outline-none text-sm font-medium text-slate-700"
                        placeholder="Masukkan nama role">
                </div>
                <p class="mt-2 text-[11px] text-slate-400 italic">Pastikan nama role bersifat unik dan mudah dipahami.</p>
            </div>

            {{-- Footer / Buttons --}}
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <a href="{{ route('roles.index') }}"
                    class="px-5 py-2.5 text-sm font-bold text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-all">
                    Batal
                </a>
                <button type="submit"
                    class="px-8 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-slate-200 active:scale-95">
                    Simpan Role
                </button>
            </div>
        </form>
    </div>
</div>
@endsection