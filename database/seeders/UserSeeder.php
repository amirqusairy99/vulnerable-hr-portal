<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    private const PASSWORD = 'Spring2024!';

    private array $people = [
        ['Olivia Chen', 'admin', 'Corporate Services', 'System Administrator'],
        ['Siti Rahman', 'hr', 'Human Resources', 'HR Manager'],
        ['Daniel Wong', 'hr', 'Human Resources', 'HR Executive'],
        ['Mark Tan', 'manager', 'Operations', 'Operations Manager'],
        ['Priya Nair', 'manager', 'Finance', 'Finance Manager'],
        ['John Lee', 'manager', 'IT', 'IT Manager'],
        ['Ameer Hussain', 'manager', 'Sales', 'Sales Manager'],
        ['Wei Ling Koh', 'employee', 'Finance', 'Accounts Executive'],
        ['Nur Aisyah Binti Kamal', 'employee', 'Finance', 'Finance Executive'],
        ['Ravi Subramaniam', 'employee', 'Finance', 'Accounts Assistant'],
        ['Chong Jia Hui', 'employee', 'Finance', 'Finance Analyst'],
        ['Ahmad Firdaus Bin Ismail', 'employee', 'Operations', 'Operations Executive'],
        ['Lim Pei Shan', 'employee', 'Operations', 'Operations Coordinator'],
        ['Muhammad Irfan Bin Yusof', 'employee', 'Operations', 'Logistics Executive'],
        ['Tan Wei Jie', 'employee', 'Operations', 'Operations Assistant'],
        ['Nurul Huda Binti Abdul Latif', 'employee', 'Operations', 'Admin Executive'],
        ['Alexandra Soo', 'employee', 'IT', 'Software Engineer'],
        ['Muhammad Arif Bin Nordin', 'employee', 'IT', 'Systems Engineer'],
        ['Gan Yi Ting', 'employee', 'IT', 'QA Engineer'],
        ['Suzanne Lim', 'employee', 'IT', 'Support Specialist'],
        ['Dinesh Kumar', 'employee', 'IT', 'Developer'],
        ['Nur Farah Binti Hashim', 'employee', 'Sales', 'Sales Executive'],
        ['Lee Kar Wei', 'employee', 'Sales', 'Account Executive'],
        ['Muhammad Hafiz Bin Samad', 'employee', 'Sales', 'Sales Executive'],
        ['Tan Sook Mei', 'employee', 'Sales', 'Sales Coordinator'],
        ['Sharmila Devi', 'employee', 'Sales', 'Business Development Executive'],
        ['Chan Mei Ling', 'employee', 'Human Resources', 'HR Assistant'],
        ['Mohammad Faiz Bin Rahim', 'employee', 'Human Resources', 'Recruiter'],
        ['Kelly Ng', 'employee', 'Corporate Services', 'Executive Assistant'],
        ['Hendra Setiawan', 'employee', 'Corporate Services', 'Facilities Executive'],
        ['Norhaslina Binti Mohamad', 'employee', 'Corporate Services', 'Receptionist'],
        ['Vincent Tan', 'employee', 'Operations', 'Procurement Executive'],
        ['Amira Binti Osman', 'employee', 'Finance', 'Payroll Executive'],
        ['Soo Kian Ming', 'employee', 'IT', 'Network Engineer'],
        ['Juliana Xavier', 'employee', 'Sales', 'Sales Executive'],
        ['Muhammad Zaki Bin Hassan', 'employee', 'Operations', 'Warehouse Executive'],
        ['Puteri Najwa Binti Azman', 'employee', 'Human Resources', 'HR Executive'],
    ];

    public function run(): void
    {
        $managerByDepartment = [
            'Finance' => 'priya.nair@northwind.test',
            'Operations' => 'mark.tan@northwind.test',
            'IT' => 'john.lee@northwind.test',
            'Sales' => 'ameer.hussain@northwind.test',
            'Human Resources' => 'siti.rahman@northwind.test',
            'Corporate Services' => 'olivia.chen@northwind.test',
        ];

        foreach ($this->people as $index => $person) {
            [$name, $role, $department, $position] = $person;
            $email = $this->emailFor($name);
            $manager = $role === 'employee' ? User::where('email', $managerByDepartment[$department])->first() : null;

            User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make(self::PASSWORD),
                'role' => $role,
                'manager_id' => $manager?->id,
                'department' => $department,
                'position' => $position,
                'phone' => '01'.random_int(20000000, 99999999),
                'hire_date' => now()->subYears(random_int(1, 12))->subDays(random_int(0, 364))->toDateString(),
                'email_verified_at' => now(),
            ]);
        }
    }

    private function emailFor(string $name): string
    {
        $map = [
            'Olivia Chen' => 'olivia.chen',
            'Siti Rahman' => 'siti.rahman',
            'Daniel Wong' => 'daniel.wong',
            'Mark Tan' => 'mark.tan',
            'Priya Nair' => 'priya.nair',
            'John Lee' => 'john.lee',
            'Ameer Hussain' => 'ameer.hussain',
            'Nur Aisyah Binti Kamal' => 'aisyah.kamal',
            'Ahmad Firdaus Bin Ismail' => 'firdaus.ismail',
            'Muhammad Irfan Bin Yusof' => 'irfan.yusof',
            'Nurul Huda Binti Abdul Latif' => 'nurul.huda',
            'Muhammad Arif Bin Nordin' => 'arif.nordin',
            'Nur Farah Binti Hashim' => 'farah.hashim',
            'Muhammad Hafiz Bin Samad' => 'hafiz.samad',
            'Norhaslina Binti Mohamad' => 'norhaslina.mohamad',
            'Amira Binti Osman' => 'amira.osman',
            'Muhammad Zaki Bin Hassan' => 'zaki.hassan',
            'Puteri Najwa Binti Azman' => 'najwa.azman',
            'Mohammad Faiz Bin Rahim' => 'faiz.rahim',
        ];

        if (isset($map[$name])) {
            return $map[$name].'@northwind.test';
        }

        $slug = strtolower(preg_replace('/[^a-zA-Z]+/', '.', trim($name)));

        return $slug.'@northwind.test';
    }
}
