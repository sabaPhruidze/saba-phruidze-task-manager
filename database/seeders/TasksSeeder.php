<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TasksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::query()->firstOrCreate(
            ['email' => 'demo@example.com'],
            ['name' => 'Demo user', 'password' => Hash::make('password')]
        );
        Task::query()->where('user_id', $user->id)->delete();// it will not be increated anymore it will just change 15 user
        $tasks = [
             ['Call Jim', 'დაურეკე ჯიმს', 'Ask about the quote', 'ჰკითხე ფასზე', '2026-06-25'],
             ['Prepare report', 'მოამზადე ანგარიში', 'Write monthly task report', 'დაწერე თვის დავალებების ანგარიში', '2026-06-28'],
             ['Update profile', 'განაახლე პროფილი', 'Change profile information', 'შეცვალე პროფილის ინფორმაცია', '2026-06-30'],
             ['Check invoices', 'შეამოწმე ინვოისები', 'Review overdue invoices', 'გადაამოწმე ვადაგადაცილებული ინვოისები', '2026-06-10'],
             ['Email client', 'მისწერე კლიენტს', 'Send project update email', 'გაუგზავნე პროექტის განახლება', '2026-07-01'],
             ['Fix table design', 'გაასწორე ცხრილის დიზაინი', 'Improve task table spacing', 'გააუმჯობესე ცხრილის დაშორებები', '2026-07-03'],
             ['Review tasks', 'გადაამოწმე დავალებები', 'Check all active tasks', 'შეამოწმე ყველა აქტიური დავალება', '2026-06-18'],
             ['Create layout', 'შექმენი ლეიაუთი', 'Build admin panel layout', 'ააწყე ადმინ პანელის ჩარჩო', '2026-07-05'],
             ['Plan meeting', 'დაგეგმე შეხვედრა', 'Schedule meeting with team', 'დაგეგმე შეხვედრა გუნდთან', '2026-07-07'],
             ['Clean old data', 'წაშალე ძველი მონაცემები', 'Remove outdated records', 'წაშალე მოძველებული ჩანაწერები', '2026-06-15'],
             ['Test login', 'შეამოწმე ავტორიზაცია', 'Verify login flow', 'შეამოწმე login პროცესი', '2026-07-09'],
             ['Write README', 'დაწერე README', 'Add setup instructions', 'დაამატე დაყენების ინსტრუქცია', '2026-07-11'],
             ['Check routes', 'შეამოწმე როუტები', 'Review named routes', 'გადაამოწმე named routes', '2026-07-12'],
             ['Add pagination', 'დაამატე პაგინაცია', 'Create task pagination component', 'შექმენი task pagination კომპონენტი', '2026-07-14'],
             ['Prepare demo', 'მოამზადე დემო', 'Prepare final project demo', 'მოამზადე საბოლოო დემო', '2026-07-16'],
         ];
        // englishs and ka version
        foreach ($tasks as [$nameEng,$nameGeo,$descriptionEng,$descriptionGeo,$dueDate]) {
            Task::query()->create([
            'user_id' => $user->id,
                'name' => [
                    'en' => $nameEng,
                    'ka' => $nameGeo,
                ],
                'description' => [
                    'en' => $descriptionEng,
                    'ka' => $descriptionGeo,
                ],
                'due_date' => $dueDate,
         ]);
        }
    }
}
