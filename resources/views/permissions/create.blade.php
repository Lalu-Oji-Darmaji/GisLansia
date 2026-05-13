@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-4">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        
        {{-- Header Form --}}
        <div class="p-6 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100">
            <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Tambah Permission Baru</h2>
            <p class="text-sm text-slate-500 mt-1">Definisikan hak akses baru untuk kontroler dan route sistem.</p>
        </div>

        {{-- Form Section --}}
        <form action="{{ route('permissions.store') }}" method="POST" class="p-8 space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Nama Permission --}}
                <div class="md:col-span-2">
                    <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Nama Permission <span class="text-indigo-500 normal-case font-normal ml-1">(ex: view-users)</span>
                    </label>
                    <input type="text" name="name" id="name" required
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all outline-none text-sm"
                        placeholder="masukkan nama permission">
                </div>

                {{-- Nama Controller --}}
                <div>
                    <label for="controller" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Nama Controller <span class="text-indigo-500 normal-case font-normal ml-1">(ex: UserController)</span>
                    </label>
                    <input type="text" name="controller" id="controller"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all outline-none text-sm"
                        placeholder="masukkan nama controller">
                </div>

                {{-- Method --}}
                <div>
                    <label for="method" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        HTTP Method
                    </label>
                    <select name="method" id="method" required
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all outline-none text-sm appearance-none cursor-pointer">
                        <option value="">Pilih Method</option>
                        <option value="get">GET</option>
                        <option value="post">POST</option>
                        <option value="put">PUT</option>
                        <option value="patch">PATCH</option>
                        <option value="delete">DELETE</option>
                    </select>
                </div>

                {{-- URL --}}
                <div>
                    <label for="uri" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        URL <span class="text-indigo-500 normal-case font-normal ml-1">(ex: /users)</span>
                    </label>
                    <input type="text" name="uri" id="uri"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all outline-none text-sm"
                        placeholder="masukkan link">
                </div>

                {{-- Nama Fungsi --}}
                <div>
                    <label for="action" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Nama Fungsi <span class="text-indigo-500 normal-case font-normal ml-1">(ex: index, store)</span>
                    </label>
                    <input type="text" name="action" id="action"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all outline-none text-sm"
                        placeholder="masukkan nama function">
                </div>
            </div>

            {{-- Footer / Buttons --}}
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100 mt-4">
                <a href="{{ route('permissions.index') }}"
                    class="px-5 py-2.5 text-sm font-bold text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-all">
                    Batal
                </a>
                <button type="submit" 
                    class="px-8 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-slate-200 active:scale-95">
                    Simpan Permission
                </button>
            </div>
        </form>
    </div>
</div>
@endsection