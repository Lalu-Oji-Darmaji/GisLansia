@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-4">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
      
        <div class="p-6 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Manajemen Izin</h2>
                <p class="text-sm text-slate-500 mt-1">Kelola hak akses sistem berdasarkan kontroler dan fungsi.</p>
            </div>
            <a href="{{ route('permissions.create') }}" 
               class="flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-all shadow-lg shadow-slate-200 active:scale-95">
                <span class="text-lg">+</span>
                Tambah Permission
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-center border-separate border-spacing-0">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="py-4 px-6 text-[11px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">Nama Izin</th>
                        <th class="py-4 px-6 text-[11px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">Controller</th>
                        <th class="py-4 px-6 text-[11px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">URL</th>
                        <th class="py-4 px-6 text-[11px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100 text-center">Method</th>
                        <th class="py-4 px-6 text-[11px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">Function</th>
                        <th class="py-4 px-6 text-[11px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($permissions as $permission)
                        <tr class="group hover:bg-slate-50/50 transition-all">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 rounded-full bg-indigo-500"></div>
                                    <span class="font-bold text-slate-700 tracking-tight">{{ $permission->name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-xs font-mono text-slate-400 bg-slate-50 px-2 py-1 rounded border border-slate-100">
                                    {{ $permission->controller }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <code class="text-[10px] text-indigo-600 font-bold bg-indigo-50/50 px-3 py-1 rounded-md">
                                    {{ $permission->uri }}
                                </code>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="text-[9px] font-black px-2 py-0.5 rounded bg-white border border-slate-200 text-slate-500 uppercase shadow-sm">
                                    {{ $permission->method }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center text-xs font-semibold text-amber-700">
                                    {{ $permission->action }}<span class="text-amber-400 font-bold">()</span>
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex justify-end items-center gap-2">
                                    <a href="{{ route('permissions.edit', $permission->id) }}"
                                       class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all"
                                       title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </a>
                                    
                                    <form action="{{ route('permissions.destroy', $permission->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all"
                                                onclick="return confirm('Hapus permission ini?')"
                                                title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="bg-slate-50 p-4 rounded-full mb-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <p class="text-slate-400 text-sm font-medium">Data permission masih kosong.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100">
            <p class="text-[10px] text-slate-400 font-medium italic">Total: {{ $permissions->count() }} Permission terdaftar</p>
        </div>
    </div>
</div>
@endsection