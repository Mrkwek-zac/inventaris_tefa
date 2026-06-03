@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
    <!-- Alerts -->
    @if($barangMenipis > 0)
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg flex items-start">
            <svg class="w-5 h-5 text-red-600 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
            </svg>
            <div>
                <p class="font-semibold text-red-800">⚠️ Stok Barang Menipis</p>
                <p class="text-sm text-red-700">Ada {{ $barangMenipis }} barang dengan stok kurang dari atau sama dengan 5 unit. <a href="{{ route('notifikasi.stok') }}" class="font-bold underline">Lihat detail</a></p>
            </div>
        </div>
    @endif

    @if($peminjamanMenunggu > 0)
        <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg flex items-start">
            <svg class="w-5 h-5 text-yellow-600 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
            </svg>
            <div>
                <p class="font-semibold text-yellow-800">📋 Peminjaman Menunggu Persetujuan</p>
                <p class="text-sm text-yellow-700">Ada {{ $peminjamanMenunggu }} permintaan peminjaman yang menunggu persetujuan admin. <a href="{{ route('peminjaman.index') }}" class="font-bold underline">Lihat detail</a></p>
            </div>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Total Barang -->
        <div class="bg-white rounded-lg shadow p-6 border-t-4 border-blue-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Barang</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalBarang }}</p>
                </div>
                <div class="bg-blue-100 p-4 rounded-lg">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m0 0l8 4m-8-4v10l8 4m0-10l8 4m-8-4v10M8 7l4-2m0 0l4 2"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Peminjam -->
        <div class="bg-white rounded-lg shadow p-6 border-t-4 border-green-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Peminjam</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalPeminjam }}</p>
                </div>
                <div class="bg-green-100 p-4 rounded-lg">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2zm0 0h6v-2a6 6 0 00-9-5.197M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Peminjaman Aktif -->
        <div class="bg-white rounded-lg shadow p-6 border-t-4 border-indigo-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Peminjaman Aktif</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $peminjamanAktif }}</p>
                </div>
                <div class="bg-indigo-100 p-4 rounded-lg">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Menunggu Persetujuan -->
        <div class="bg-white rounded-lg shadow p-6 border-t-4 border-yellow-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Menunggu Persetujuan</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $peminjamanMenunggu }}</p>
                </div>
                <div class="bg-yellow-100 p-4 rounded-lg">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Peminjaman Terlambat -->
        <div class="bg-white rounded-lg shadow p-6 border-t-4 border-red-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Peminjaman Terlambat</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $peminjamanTerlambat }}</p>
                </div>
                <div class="bg-red-100 p-4 rounded-lg">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 0v2m0-6v-2m0 0V7a2 2 0 012-2h2a2 2 0 012 2v3m2 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Stok Menipis -->
        <div class="bg-white rounded-lg shadow p-6 border-t-4 border-orange-600">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Stok Menipis (≤5)</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $barangMenipis }}</p>
                </div>
                <div class="bg-orange-100 p-4 rounded-lg">
                    <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Loans -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-900">5 Peminjaman Terbaru</h2>
            <a href="{{ route('peminjaman.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Lihat Semua →</a>
        </div>

        @if($peminjamanTerbaru->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Peminjam</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Barang</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Jumlah</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Tanggal Pinjam</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($peminjamanTerbaru as $peminjaman)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $peminjaman->peminjam->nama_peminjam ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $peminjaman->barang->nama_barang ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $peminjaman->jumlah_pinjam }} unit</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @php
                                        $statusColor = [
                                            'Menunggu' => 'bg-yellow-100 text-yellow-800',
                                            'Dipinjam' => 'bg-blue-100 text-blue-800',
                                            'Dikembalikan' => 'bg-green-100 text-green-800',
                                            'Terlambat' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColor[$peminjaman->status_peminjaman] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $peminjaman->status_peminjaman }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <a href="{{ route('peminjaman.show', $peminjaman) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-gray-600">Belum ada peminjaman.</p>
            </div>
        @endif
    </div>
@endsection
