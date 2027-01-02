<?php

namespace Database\Seeders;

use App\Models\AcademicCalendarSetting;
use App\Models\AcademicEvent;
use Illuminate\Database\Seeder;

class AcademicCalendar2027Seeder extends Seeder
{
    public function run(): void
    {
        AcademicCalendarSetting::query()->updateOrCreate(
            ['id' => 1],
            ['label_periode' => 'Tahun Kalender 2027 (1448–1449 H)']
        );

        $events = [
            // === LIBUR NASIONAL 2027 (SKB 3 MENTERI) ===
            ['Tahun Baru 2027 Masehi', 'Hari libur nasional tahun baru Masehi.', 'Asrama & Libur', '2026/2027', 'Genap', '2027-01-01', '2027-01-01'],
            ['Isra Mikraj Nabi Muhammad SAW (1448 H)', 'Libur nasional peringatan 27 Rajab 1448 H.', 'Diniyah & Tahfidz', '2026/2027', 'Genap', '2027-01-05', '2027-01-05'],
            ['Tahun Baru Imlek 2578 Kongzili', 'Hari libur nasional Tahun Baru Imlek.', 'Asrama & Libur', '2026/2027', 'Genap', '2027-02-06', '2027-02-06'],
            ['Hari Suci Nyepi (Tahun Baru Saka 1949)', 'Hari libur nasional Hari Suci Nyepi.', 'Asrama & Libur', '2026/2027', 'Genap', '2027-03-08', '2027-03-08'],
            ['Hari Raya Idul Fitri 1448 H', 'Libur nasional 1–2 Syawal 1448 H (penetapan resmi mengikuti Sidang Isbat Kemenag).', 'Diniyah & Tahfidz', '2026/2027', 'Genap', '2027-03-10', '2027-03-11'],
            ['Wafat Yesus Kristus', 'Hari libur nasional.', 'Asrama & Libur', '2026/2027', 'Genap', '2027-03-26', '2027-03-26'],
            ['Hari Kebangkitan Yesus Kristus (Paskah)', 'Hari libur nasional.', 'Asrama & Libur', '2026/2027', 'Genap', '2027-03-28', '2027-03-28'],
            ['Hari Buruh Internasional', 'Hari libur nasional.', 'Asrama & Libur', '2026/2027', 'Genap', '2027-05-01', '2027-05-01'],
            ['Kenaikan Yesus Kristus', 'Hari libur nasional.', 'Asrama & Libur', '2026/2027', 'Genap', '2027-05-06', '2027-05-06'],
            ['Hari Raya Idul Adha 1448 H', 'Libur nasional 10 Zulhijah 1448 H (penetapan resmi mengikuti Sidang Isbat Kemenag).', 'Diniyah & Tahfidz', '2026/2027', 'Genap', '2027-05-17', '2027-05-17'],
            ['Hari Raya Waisak 2571 BE', 'Hari libur nasional.', 'Asrama & Libur', '2026/2027', 'Genap', '2027-05-20', '2027-05-20'],
            ['Hari Lahir Pancasila', 'Hari libur nasional.', 'Asrama & Libur', '2026/2027', 'Genap', '2027-06-01', '2027-06-01'],
            ['Tahun Baru Islam 1 Muharram 1449 H', 'Libur nasional peringatan 1 Muharram 1449 H.', 'Diniyah & Tahfidz', '2026/2027', 'Genap', '2027-06-06', '2027-06-06'],
            ['Maulid Nabi Muhammad SAW (1449 H)', 'Libur nasional peringatan 12 Rabiul Awal 1449 H.', 'Diniyah & Tahfidz', '2027/2028', 'Ganjil', '2027-08-15', '2027-08-15'],
            ['HUT Proklamasi Kemerdekaan RI', 'Hari libur nasional peringatan Kemerdekaan Indonesia.', 'Asrama & Libur', '2027/2028', 'Ganjil', '2027-08-17', '2027-08-17'],
            ['Hari Raya Natal', 'Hari libur nasional Kelahiran Yesus Kristus.', 'Asrama & Libur', '2027/2028', 'Ganjil', '2027-12-25', '2027-12-25'],
            ['Isra Mikraj Nabi Muhammad SAW (1449 H)', 'Libur nasional peringatan 27 Rajab 1449 H.', 'Diniyah & Tahfidz', '2027/2028', 'Ganjil', '2027-12-26', '2027-12-26'],

            // === RAMADHAN & HARI BESAR ISLAM TAMBAHAN (1448–1449 H) ===
            ['Nisfu Sya\'ban 1448 H', 'Peringatan malam pertengahan bulan Sya\'ban (15 Sya\'ban 1448 H).', 'Diniyah & Tahfidz', '2026/2027', 'Genap', '2027-01-23', '2027-01-23'],
            ['Bulan Suci Ramadhan 1448 H', 'Perkiraan ibadah puasa wajib Ramadhan 1448 H (penetapan resmi mengikuti Sidang Isbat Kemenag).', 'Diniyah & Tahfidz', '2026/2027', 'Genap', '2027-02-08', '2027-03-09'],
            ['Nuzulul Qur\'an 1448 H', 'Peringatan turunnya Al-Qur\'an (17 Ramadhan 1448 H).', 'Diniyah & Tahfidz', '2026/2027', 'Genap', '2027-02-24', '2027-02-24'],
            ['Puasa Sunnah Arafah (9 Zulhijah 1448 H)', 'Puasa sunnah bagi yang tidak sedang melaksanakan ibadah haji.', 'Diniyah & Tahfidz', '2026/2027', 'Genap', '2027-05-16', '2027-05-16'],
            ['Hari Tasyrik 1448 H', '11–13 Zulhijah 1448 H (diharamkan berpuasa).', 'Diniyah & Tahfidz', '2026/2027', 'Genap', '2027-05-18', '2027-05-20'],
            ['Puasa Sunnah Asyura (10 Muharram 1449 H)', 'Puasa sunnah Hari Asyura.', 'Diniyah & Tahfidz', '2026/2027', 'Genap', '2027-06-15', '2027-06-15'],

            // === PUASA SUNNAH AYYAMUL BIDH 2027 ===
            ['Puasa Sunnah Ayyamul Bidh (Sya\'ban 1448 H)', 'Perkiraan puasa pertengahan bulan Hijriah.', 'Diniyah & Tahfidz', '2026/2027', 'Genap', '2027-01-21', '2027-01-23'],
            ['Puasa Sunnah Ayyamul Bidh (Syawal 1448 H)', 'Perkiraan puasa pertengahan bulan Hijriah.', 'Diniyah & Tahfidz', '2026/2027', 'Genap', '2027-03-22', '2027-03-24'],
            ['Puasa Sunnah Ayyamul Bidh (Dzulqa\'dah 1448 H)', 'Perkiraan puasa pertengahan bulan Hijriah.', 'Diniyah & Tahfidz', '2026/2027', 'Genap', '2027-04-20', '2027-04-22'],
            ['Puasa Sunnah Ayyamul Bidh (Dzulhijjah 1448 H)', 'Dimulai 14–15 Dzulhijjah karena 13 Dzulhijjah termasuk Hari Tasyrik.', 'Diniyah & Tahfidz', '2026/2027', 'Genap', '2027-05-21', '2027-05-22'],
            ['Puasa Sunnah Ayyamul Bidh (Muharram 1449 H)', 'Perkiraan puasa pertengahan bulan Hijriah.', 'Diniyah & Tahfidz', '2026/2027', 'Genap', '2027-06-18', '2027-06-20'],
            ['Puasa Sunnah Ayyamul Bidh (Safar 1449 H)', 'Perkiraan puasa pertengahan bulan Hijriah.', 'Diniyah & Tahfidz', '2027/2028', 'Ganjil', '2027-07-18', '2027-07-20'],
            ['Puasa Sunnah Ayyamul Bidh (Rabiul Awal 1449 H)', 'Perkiraan puasa pertengahan bulan Hijriah.', 'Diniyah & Tahfidz', '2027/2028', 'Ganjil', '2027-08-16', '2027-08-18'],
            ['Puasa Sunnah Ayyamul Bidh (Rabiul Akhir 1449 H)', 'Perkiraan puasa pertengahan bulan Hijriah.', 'Diniyah & Tahfidz', '2027/2028', 'Ganjil', '2027-09-14', '2027-09-16'],
            ['Puasa Sunnah Ayyamul Bidh (Jumadil Awal 1449 H)', 'Perkiraan puasa pertengahan bulan Hijriah.', 'Diniyah & Tahfidz', '2027/2028', 'Ganjil', '2027-10-14', '2027-10-16'],
            ['Puasa Sunnah Ayyamul Bidh (Jumadil Akhir 1449 H)', 'Perkiraan puasa pertengahan bulan Hijriah.', 'Diniyah & Tahfidz', '2027/2028', 'Ganjil', '2027-11-12', '2027-11-14'],
            ['Puasa Sunnah Ayyamul Bidh (Rajab 1449 H)', 'Perkiraan puasa pertengahan bulan Hijriah.', 'Diniyah & Tahfidz', '2027/2028', 'Ganjil', '2027-12-12', '2027-12-14'],
        ];

        foreach ($events as [$judul, $deskripsi, $kategori, $tahunAjaran, $semester, $mulai, $selesai]) {
            AcademicEvent::query()->updateOrCreate(
                [
                    'judul' => $judul,
                    'tanggal_mulai' => $mulai,
                ],
                [
                    'deskripsi' => $deskripsi,
                    'kategori' => $kategori,
                    'tahun_ajaran' => $tahunAjaran,
                    'semester' => $semester,
                    'tanggal_selesai' => $selesai,
                    'is_public' => true,
                ]
            );
        }
    }
}
