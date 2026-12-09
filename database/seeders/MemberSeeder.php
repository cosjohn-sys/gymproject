<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            [
                'member_code' => 'MEM-0001',
                'first_name' => 'Juan',
                'last_name' => 'Dela Cruz',
                'phone' => '09171234567',
                'email' => 'juan.delacruz@email.com',
                'birth_date' => '1998-01-15',
                'gender' => 'Male',
                'address' => '123 Fitness St., Tagum City',
                'status' => 'active',
                'membership_status' => 'active',
            ],
            [
                'member_code' => 'MEM-0002',
                'first_name' => 'Maria',
                'last_name' => 'Santos',
                'phone' => '09189876543',
                'email' => 'maria.santos@email.com',
                'birth_date' => '1995-06-22',
                'gender' => 'Female',
                'address' => '45 Mabini St., Davao City',
                'status' => 'active',
                'membership_status' => 'active',
            ],
            [
                'member_code' => 'MEM-0003',
                'first_name' => 'Pedro',
                'last_name' => 'Reyes',
                'phone' => '09201112222',
                'email' => 'pedro.reyes@email.com',
                'birth_date' => '1992-03-10',
                'gender' => 'Male',
                'address' => '78 Rizal Ave., Tagum City',
                'status' => 'active',
                'membership_status' => 'inactive',
            ],
            [
                'member_code' => 'MEM-0004',
                'first_name' => 'Ana',
                'last_name' => 'Garcia',
                'phone' => '09083334444',
                'email' => 'ana.garcia@email.com',
                'birth_date' => '2000-11-05',
                'gender' => 'Female',
                'address' => '12 Bonifacio St., Davao City',
                'status' => 'active',
                'membership_status' => 'active',
            ],
            [
                'member_code' => 'MEM-0005',
                'first_name' => 'Ramon',
                'last_name' => 'Lopez',
                'phone' => '09175556666',
                'email' => 'ramon.lopez@email.com',
                'birth_date' => '1988-09-30',
                'gender' => 'Male',
                'address' => '90 Quezon Blvd., Tagum City',
                'status' => 'active',
                'membership_status' => 'active',
            ],
            [
                'member_code' => 'MEM-0006',
                'first_name' => 'Liza',
                'last_name' => 'Cruz',
                'phone' => '09067778888',
                'email' => 'liza.cruz@email.com',
                'birth_date' => '1997-02-17',
                'gender' => 'Female',
                'address' => '33 Luna St., Davao City',
                'status' => 'active',
                'membership_status' => 'active',
            ],
        ];

        foreach ($members as $member) {
            Member::updateOrCreate(
                ['member_code' => $member['member_code']],
                $member
            );
        }
    }
}
