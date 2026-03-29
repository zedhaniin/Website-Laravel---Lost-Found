<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate existing rooms if any
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        \App\Models\Room::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $rooms = [
            'BFS - Bank Fallah Syariah',
            'AT - Laboratorium Administrasi Transaksi',
            'DSP - Laboratorium Display',
            'IPA - Laboratorium IPA',
            'AK1 - Laboratorium Komputer AKL 1',
            'AK2 - Laboratorium Komputer AKL 2',
            'BHS - Laboratorium Komputer Bahasa',
            'MM1 - Laboratorium Komputer DKV 1',
            'MM2 - Laboratorium Komputer DKV 2',
            'MM3 - Laboratorium Komputer DKV 3',
            'INF - Laboratorium Komputer Informatika',
            'AP1 - Laboratorium Komputer MPLB 1',
            'AP2 - Laboratorium Komputer MPLB 2',
            'AP3 - Laboratorium Komputer MPLB 3',
            'PBS1 - Laboratorium Komputer PBS 1',
            'BO - Laboratorium Bisnis Online Pemasaran',
            'RPL1 - Laboratorium Komputer PPLG 1',
            'RPL2 - Laboratorium Komputer PPLG 2',
            'RPL3 - Laboratorium Komputer PPLG 3',
            'FM1 - Laboratorium Komputer TF 1',
            'FM2 - Laboratorium Komputer TF 2',
            'TJ1 - Laboratorium Komputer TJKT 1',
            'TJ2 - Laboratorium Komputer TJKT 2',
            'TJ3 - Laboratorium Komputer TJKT 3',
            'PBS2 - Laboratorium Simulasi Perbankan',
            'LAP1 - Lapangan 1',
            'LAP2 - Lapangan 2',
            'LAP3 - Lapangan 3',
            'LAP4 - Lapangan 4',
            'MASA - Masjid Atas (Lantai 2)',
            'MASB - Masjid Bawah (Lantai 1)',
            'PERP - Perpustakaan',
            'MSK - Ruang Musik',
            'RPSDKV - Ruang Praktik Siswa DKV',
            'AII08 - Ruang Produksi TJKT',
            'AII01 - Ruang Teori 1',
            'BII07 - Ruang Teori 10',
            'BII09 - Ruang Teori 11',
            'CI04 - Ruang Teori 12',
            'CI07 - Ruang Teori 13',
            'CI08 - Ruang Teori 14',
            'CII02 - Ruang Teori 15',
            'CII03 - Ruang Teori 16',
            'CII05 - Ruang Teori 17',
            'CII06 - Ruang Teori 18',
            'CII07 - Ruang Teori 19',
            'AII02 - Ruang Teori 2',
            'CII08 - Ruang Teori 20',
            'CII12 - Ruang Teori 21',
            'CII13 - Ruang Teori 22',
            'DI01 - Ruang Teori 23',
            'DI02 - Ruang Teori 24',
            'DI03 - Ruang Teori 25',
            'DI04 - Ruang Teori 26',
            'DII01 - Ruang Teori 27',
            'DII02 - Ruang Teori 28',
            'DII03 - Ruang Teori 29',
            'DII04 - Ruang Teori 30',
            'DII05 - Ruang Teori 31',
            'DII06 - Ruang Teori 32',
            'DII07 - Ruang Teori 33',
            'EI03 - Ruang Teori 34',
            'EI04 - Ruang Teori 35',
            'EI05 - Ruang Teori 36',
            'EI06 - Ruang Teori 37',
            'EII04 - Ruang Teori 38',
            'EII05 - Ruang Teori 39',
            'AII10 - Ruang Teori 4',
            'EII06 - Ruang Teori 40',
            'BI01 - Ruang Teori 5',
            'BI02 - Ruang Teori 6',
            'BI03 - Ruang Teori 7',
            'BI04 - Ruang Teori 8',
            'BI08 - Ruang Teori 9',
        ];

        foreach ($rooms as $room) {
            \App\Models\Room::create(['name' => $room]);
        }
    }
}
