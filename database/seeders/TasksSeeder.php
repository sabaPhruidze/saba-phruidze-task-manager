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
             [
                 'Plan a weekend hiking trip with friends',
                 'დაგეგმე შაბათ-კვირის ლაშქრობა მეგობრებთან ერთად',
                 'Create a simple plan for a weekend hiking trip. Choose the location, check the weather, prepare the list of necessary items, and confirm who will join. Make sure the plan is realistic, safe, and easy for everyone to follow.',
                 'შექმენი მარტივი გეგმა შაბათ-კვირის ლაშქრობისთვის. აირჩიე ადგილი, გადაამოწმე ამინდი, მოამზადე საჭირო ნივთების სია და დაადასტურე ვინ წამოვა. დარწმუნდი, რომ გეგმა რეალისტური, უსაფრთხო და ყველასთვის მარტივი შესასრულებელია.',
                 '2026-06-10',
             ],
             [
                 'Organize personal book reading schedule',
                 'დაალაგე პირადი წიგნების კითხვის გეგმა',
                 'Prepare a reading schedule for the next few weeks. Select the books you want to read, divide them into small daily reading goals, and write down short notes after each reading session. The goal is to build a calm and consistent reading habit.',
                 'მოამზადე კითხვის გეგმა მომდევნო რამდენიმე კვირისთვის. აირჩიე წიგნები, დაყავი ისინი პატარა ყოველდღიურ მიზნებად და ყოველი კითხვის შემდეგ დაწერე მოკლე ჩანაწერები. მიზანია მშვიდი და თანმიმდევრული კითხვის ჩვევის ჩამოყალიბება.',
                 '2026-06-14',
             ],
             [
                 'Create a weekly home workout routine',
                 'შექმენი კვირის სახლის ვარჯიშის გეგმა',
                 'Build a simple home workout routine that can be completed without gym equipment. Include warm-up, strength exercises, stretching, and rest days. Keep the plan short enough to stay consistent but effective enough to improve energy and discipline.',
                 'ააწყე მარტივი სახლის ვარჯიშის გეგმა, რომელიც სპორტდარბაზის მოწყობილობების გარეშე შესრულდება. ჩასვი გახურება, ძალისმიერი ვარჯიშები, გაწელვა და დასვენების დღეები. გეგმა უნდა იყოს საკმარისად მოკლე თანმიმდევრულობისთვის და ეფექტური ენერგიისა და დისციპლინის გასაუმჯობესებლად.',
                 '2026-06-18',
             ],
             [
                 'Practice photography composition outdoors',
                 'ივარჯიშე გარე ფოტოგრაფიის კომპოზიციაში',
                 'Go outside and take several practice photos using simple composition rules. Focus on light, framing, background, and balance inside the image. Afterward, review the photos and choose the best examples to understand what made them stronger.',
                 'გადი გარეთ და გადაიღე რამდენიმე სავარჯიშო ფოტო მარტივი კომპოზიციის წესებით. ყურადღება მიაქციე სინათლეს, კადრის ჩარჩოს, ფონს და ბალანსს სურათში. შემდეგ გადაამოწმე ფოტოები და აირჩიე საუკეთესო მაგალითები, რომ გაიგო რა აძლიერებს მათ.',
                 '2026-06-21',
             ],
             [
                 'Prepare a relaxing music playlist for studying',
                 'მოამზადე მშვიდი მუსიკის playlist სწავლისთვის',
                 'Create a playlist that helps you focus while studying or working. Choose calm tracks without distracting lyrics, organize them by mood, and test whether the playlist helps you stay concentrated for at least one full study session.',
                 'შექმენი playlist, რომელიც სწავლაში ან მუშაობაში კონცენტრაციას დაგეხმარება. აირჩიე მშვიდი ტრეკები ყურადღების გამფანტველი ტექსტის გარეშე, დაალაგე განწყობის მიხედვით და დატესტე, გეხმარება თუ არა ერთი სრული სასწავლო სესიის განმავლობაში კონცენტრაციაში.',
                 '2026-06-24',
             ],
             [
                 'Cook a new healthy dinner recipe',
                 'მოამზადე ახალი ჯანსაღი ვახშმის რეცეპტი',
                 'Choose one healthy dinner recipe that you have never cooked before. Buy the needed ingredients, follow the steps carefully, and write down what you would improve next time. The goal is to learn something practical and enjoy the process.',
                 'აირჩიე ერთი ჯანსაღი ვახშმის რეცეპტი, რომელიც აქამდე არ მოგიმზადებია. იყიდე საჭირო ინგრედიენტები, ნაბიჯები ყურადღებით შეასრულე და ჩაინიშნე რას გააუმჯობესებდი შემდეგ ჯერზე. მიზანია პრაქტიკული ცოდნის მიღება და პროცესით სიამოვნება.',
                 '2026-06-26',
             ],
             [
                 'Clean and reorganize the working desk',
                 'დაალაგე და თავიდან მოაწესრიგე სამუშაო მაგიდა',
                 'Clean the working desk and remove everything that is not needed. Organize notebooks, cables, devices, and small tools in a clear way. A clean desk should make it easier to start work quickly and stay focused during the day.',
                 'დაალაგე სამუშაო მაგიდა და მოაშორე ყველაფერი, რაც აღარ გჭირდება. გასაგებად მოაწესრიგე რვეულები, კაბელები, მოწყობილობები და პატარა ხელსაწყოები. სუფთა მაგიდა უნდა დაგეხმაროს სამუშაოს სწრაფად დაწყებასა და დღის განმავლობაში კონცენტრაციაში.',
                 '2026-06-28',
             ],
             [
                 'Write a short journal about personal progress',
                 'დაწერე მოკლე დღიური პირად პროგრესზე',
                 'Write a short journal entry about your personal progress during the last week. Mention what went well, what was difficult, and what lesson you learned. Keep the writing honest, simple, and useful for future reflection.',
                 'დაწერე მოკლე დღიური გასული კვირის პირად პროგრესზე. ახსენე რა გამოვიდა კარგად, რა იყო რთული და რა გაკვეთილი მიიღე. ტექსტი იყოს გულწრფელი, მარტივი და მომავალში დაფიქრებისთვის სასარგებლო.',
                 '2026-06-30',
             ],
             [
                 'Learn basic guitar chord transitions',
                 'ისწავლე გიტარის ძირითადი აკორდების გადასვლები',
                 'Practice simple guitar chord transitions for at least twenty minutes. Focus on moving between the chords smoothly instead of playing fast. Record a short practice session so you can hear where the transitions still need improvement.',
                 'ივარჯიშე გიტარის მარტივ აკორდებს შორის გადასვლებზე მინიმუმ ოცი წუთი. სისწრაფის ნაცვლად ყურადღება გაამახვილე აკორდებს შორის რბილ გადასვლაზე. ჩაიწერე მოკლე სავარჯიშო სესია, რომ გაიგო სად არის ჯერ კიდევ გასაუმჯობესებელი ადგილი.',
                 '2026-07-02',
             ],
             [
                 'Design a small hobby project idea board',
                 'შექმენი პატარა ჰობის პროექტის იდეების დაფა',
                 'Create a simple idea board for a hobby project you want to build. Add possible features, visual inspiration, required materials, and the first small steps. The board should help you turn a vague idea into a clear and realistic plan.',
                 'შექმენი მარტივი იდეების დაფა ჰობის პროექტისთვის, რომლის გაკეთებაც გინდა. დაამატე შესაძლო ფუნქციები, ვიზუალური შთაგონება, საჭირო მასალები და პირველი პატარა ნაბიჯები. დაფა უნდა დაგეხმაროს ბუნდოვანი იდეის ნათელ და რეალისტურ გეგმად გადაქცევაში.',
                 '2026-07-04',
             ],
             [
                 'Practice speaking in a foreign language',
                 'ივარჯიშე უცხო ენაზე საუბარში',
                 'Prepare a short speaking practice session in a foreign language. Choose a simple topic, speak for a few minutes, and note the words you could not remember. Repeat the same topic again and try to speak more clearly the second time.',
                 'მოამზადე მოკლე სასაუბრო ვარჯიში უცხო ენაზე. აირჩიე მარტივი თემა, ილაპარაკე რამდენიმე წუთი და ჩაინიშნე სიტყვები, რომლებიც ვერ გაიხსენე. შემდეგ იგივე თემა გაიმეორე და მეორედ უფრო მკაფიოდ ეცადე საუბარს.',
                 '2026-07-06',
             ],
             [
                 'Review favorite movie scenes for storytelling',
                 'გადაამოწმე საყვარელი ფილმის სცენები თხრობისთვის',
                 'Watch a few favorite movie scenes and analyze how the story is presented. Pay attention to character motivation, camera movement, dialogue, and emotional tension. Write short notes about why these scenes feel strong or memorable.',
                 'ნახე რამდენიმე საყვარელი ფილმის სცენა და გააანალიზე როგორ არის ამბავი გადმოცემული. ყურადღება მიაქციე პერსონაჟის მოტივაციას, კამერის მოძრაობას, დიალოგს და ემოციურ დაძაბულობას. დაწერე მოკლე შენიშვნები რატომ არის ეს სცენები ძლიერი ან დასამახსოვრებელი.',
                 '2026-07-08',
             ],
             [
                 'Prepare a small indoor plant care routine',
                 'მოამზადე ოთახის მცენარეების მოვლის პატარა გეგმა',
                 'Check all indoor plants and create a simple care routine. Write down watering days, sunlight needs, and any signs of damage. The goal is to keep the plants healthy without forgetting basic maintenance during busy days.',
                 'შეამოწმე ოთახის ყველა მცენარე და შექმენი მოვლის მარტივი გეგმა. ჩაინიშნე მორწყვის დღეები, სინათლის საჭიროება და დაზიანების ნიშნები. მიზანია მცენარეების ჯანმრთელად შენარჩუნება ისე, რომ დატვირთულ დღეებში ძირითადი მოვლა არ დაგავიწყდეს.',
                 '2026-07-10',
             ],
             [
                 'Create a monthly personal budget overview',
                 'შექმენი თვის პირადი ბიუჯეტის მიმოხილვა',
                 'Prepare a simple monthly budget overview with income, regular expenses, optional spending, and savings goals. Review where money is being spent unnecessarily and decide one small change that can improve financial discipline next month.',
                 'მოამზადე თვის მარტივი ბიუჯეტის მიმოხილვა შემოსავლით, რეგულარული ხარჯებით, არჩევითი ხარჯებით და დანაზოგის მიზნებით. გადაამოწმე სად იხარჯება ფული ზედმეტად და გადაწყვიტე ერთი პატარა ცვლილება, რომელიც შემდეგ თვეში ფინანსურ დისციპლინას გააუმჯობესებს.',
                 '2026-07-12',
             ],
             [
                 'Plan a quiet evening without screen time',
                 'დაგეგმე მშვიდი საღამო ეკრანის გარეშე',
                 'Plan one quiet evening without using phone, laptop, or television. Choose simple activities like reading, walking, journaling, or preparing tea. The goal is to rest the mind, reduce digital noise, and end the day with more peace.',
                 'დაგეგმე ერთი მშვიდი საღამო ტელეფონის, ლეპტოპის ან ტელევიზორის გარეშე. აირჩიე მარტივი აქტივობები, როგორიცაა კითხვა, სეირნობა, დღიურის წერა ან ჩაის მომზადება. მიზანია გონების დასვენება, ციფრული ხმაურის შემცირება და დღის უფრო მშვიდად დასრულება.',
                 '2026-07-14',
             ],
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
