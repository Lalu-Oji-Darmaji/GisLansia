@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-4">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        
        {{-- Header Section --}}
        <div class="p-6 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100 flex justify-between items-center">
            <div>
                <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Atur Permission Role</h2>
                <p class="text-sm text-slate-500 mt-1">Role: <span class="font-bold text-indigo-600">{{ $role->name }}</span></p>
            </div>
            <div class="hidden sm:block">
                <span class="text-[10px] bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full font-bold uppercase">Konfigurasi Akses</span>
            </div>
        </div>

        {{-- Form Section --}}
        <form method="POST" action="{{ route('roles.permissions.update', $role->id) }}" class="p-8">
            @csrf
            
            <div class="mb-6">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Daftar Izin Tersedia</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach ($permissions as $perm)
                        <label class="group relative flex items-center p-4 rounded-xl border border-slate-100 bg-slate-50/30 hover:bg-white hover:border-indigo-200 hover:shadow-md hover:shadow-indigo-50 transition-all cursor-pointer">
                            <div class="flex items-center h-5">
                                <input type="checkbox" name="permissions[]" value="{{ $perm->name }}"
                                    {{ $role->hasPermissionTo($perm->name) ? 'checked' : '' }} 
                                    class="w-4 h-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500 transition-all">
                            </div>
                            <div class="ml-3">
                                <span class="text-sm font-semibold text-slate-700 group-hover:text-indigo-600 transition-colors">
                                    {{ $perm->name }}
                                </span>
                            </div>
                            
                            {{-- Indikator Aktif (Optional) --}}
                            @if($role->hasPermissionTo($perm->name))
                                <div class="absolute top-2 right-2">
                                    <span class="flex h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                                </div>
                            @endif
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Footer / Buttons --}}
            <div class="flex items-center justify-between pt-6 border-t border-slate-100">
                <a href="{{ route('roles.index') }}"
                    class="px-5 py-2.5 text-sm font-bold text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-all flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
                <button type="submit" 
                    class="px-8 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-slate-200 active:scale-95 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Hak Akses
                </button>
            </div>
        </form>
    </div>
</div>
@endsection