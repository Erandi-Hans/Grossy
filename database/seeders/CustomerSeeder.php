<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $adminId = User::query()->where('role', 'admin')->value('id');
        $staffId = User::query()->where('role', 'staff')->value('id') ?? $adminId;

        $customers = [
            [
                'name'           => 'Nimal Perera',
                'phone'          => '0770000101',
                'email'          => 'nimal.perera@example.com',
                'address'        => '42 Galle Road, Colombo 03',
                'loyalty_points' => 1350,
                'is_active'      => true,
                'created_by'     => $adminId,
            ],
            [
                'name'           => 'Kamani Jayawardena',
                'phone'          => '0770000102',
                'email'          => 'kamani.j@example.com',
                'address'        => '18 Kandy Road, Kadawatha',
                'loyalty_points' => 720,
                'is_active'      => true,
                'created_by'     => $staffId,
            ],
            [
                'name'           => 'Kasun Silva',
                'phone'          => '0770000103',
                'email'          => 'kasun.silva@example.com',
                'address'        => '115 High Level Road, Nugegoda',
                'loyalty_points' => 450,
                'is_active'      => true,
                'created_by'     => $staffId,
            ],
            [
                'name'           => 'Dilini Fernando',
                'phone'          => '0770000104',
                'email'          => null, // Nullable email test
                'address'        => '76 Negombo Road, Wattala',
                'loyalty_points' => 120,
                'is_active'      => true,
                'created_by'     => $staffId,
            ],
            [
                'name'           => 'Ruwan Bandara',
                'phone'          => '0770000105',
                'email'          => 'ruwan.bandara@example.com',
                'address'        => '9 Lake Drive, Rajagiriya',
                'loyalty_points' => 2100,
                'is_active'      => true,
                'created_by'     => $adminId,
            ],
            [
                'name'           => 'Sanduni Wijesinghe',
                'phone'          => '0770000106',
                'email'          => 'sanduni.w@example.com',
                'address'        => '23 Temple Road, Maharagama',
                'loyalty_points' => 280,
                'is_active'      => true,
                'created_by'     => $staffId,
            ],
            [
                'name'           => 'Tharindu Gunasekara',
                'phone'          => '0770000107',
                'email'          => null,
                'address'        => null, // Nullable email & address test
                'loyalty_points' => 0,
                'is_active'      => true,
                'created_by'     => $staffId,
            ],
            [
                'name'           => 'Malsha Ratnayake',
                'phone'          => '0770000108',
                'email'          => 'malsha.r@example.com',
                'address'        => '64 Main Street, Gampaha',
                'loyalty_points' => 980,
                'is_active'      => true,
                'created_by'     => $adminId,
            ],
            [
                'name'           => 'Chamara Dissanayake',
                'phone'          => '0770000109',
                'email'          => 'chamara.d@example.com',
                'address'        => '5 Station Road, Dehiwala',
                'loyalty_points' => 45,
                'is_active'      => false, // Inactive customer test
                'created_by'     => $adminId,
            ],
            [
                'name'           => 'Ishara Kumari',
                'phone'          => '0770000110',
                'email'          => 'ishara.k@example.com',
                'address'        => '88 Moratuwa Road, Piliyandala',
                'loyalty_points' => 15,
                'is_active'      => false, // Inactive customer test
                'created_by'     => $staffId,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['phone' => $customer['phone']],
                $customer
            );
        }
    }
}