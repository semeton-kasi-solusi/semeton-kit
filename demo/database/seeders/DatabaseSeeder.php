<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $depts = collect(['Engineering', 'Keuangan', 'Pelayanan Pelanggan', 'Pemasaran', 'SDM', 'Teknologi Informasi', 'Produk & Desain'])
            ->map(fn ($n) => Department::create(['name' => $n]));
        $positions = [
            'Engineering' => ['Frontend Engineer', 'Backend Engineer', 'Site Reliability Engineer', 'QA Engineer'],
            'Keuangan' => ['Akuntan', 'Staf Penagihan', 'Analis Keuangan'],
            'Pelayanan Pelanggan' => ['Customer Service', 'Supervisor Layanan', 'Petugas Pengaduan'],
            'Pemasaran' => ['Product Marketing', 'Content Specialist', 'Digital Marketing'],
            'SDM' => ['HR Generalist', 'Talent Acquisition', 'People Operations'],
            'Teknologi Informasi' => ['Security Engineer', 'Network Engineer', 'IT Support'],
            'Produk & Desain' => ['Product Designer', 'UX Researcher', 'Product Manager'],
        ];
        $first = ['Ahmad', 'Baiq', 'Lalu', 'Nadia', 'Putri', 'Rizky', 'Dewi', 'Fajar', 'Sinta', 'Hendra', 'Ayu', 'Bayu', 'Citra', 'Dimas', 'Eka', 'Gita', 'Ilham', 'Joko', 'Kartika', 'Lestari', 'Made', 'Nyoman', 'Wayan', 'Rina', 'Taufik', 'Yuni', 'Zainal', 'Farhan', 'Aisyah', 'Rahmat'];
        $last = ['Hartono', 'Putri', 'Pratama', 'Wijaya', 'Saputra', 'Maulana', 'Rahman', 'Lestari', 'Hidayat', 'Kurniawan', 'Santoso', 'Anindya', 'Utami', 'Setiawan', 'Nugroho', 'Sari', 'Fauzi', 'Ramadhan'];
        $statuses = ['active', 'active', 'active', 'active', 'active', 'probation', 'end_date', 'intern'];
        mt_srand(42);
        for ($i = 1; $i <= 248; $i++) {
            $d = $depts[mt_rand(0, $depts->count() - 1)];
            $name = $first[mt_rand(0, count($first) - 1)].' '.$last[mt_rand(0, count($last) - 1)];
            Employee::create([
                'employee_no' => sprintf('PGW-%04d', $i),
                'name' => $name,
                'position' => $positions[$d->name][mt_rand(0, count($positions[$d->name]) - 1)],
                'department_id' => $d->id,
                'location' => Employee::LOCATIONS[mt_rand(0, 4)],
                'email' => strtolower(str_replace(' ', '.', $name)).$i.'@contoh.test',
                'status' => $statuses[mt_rand(0, count($statuses) - 1)],
                'joined_at' => now()->subDays(mt_rand(30, 3000)),
                'salary' => mt_rand(45, 250) * 100000,
            ]);
        }
    }
}
