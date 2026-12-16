<?php
namespace Database\Seeders;
use App\Models\Category;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin=User::updateOrCreate(['email'=>'admin@skillbridge.test'],['name'=>'SkillBridge Admin','password'=>Hash::make('password'),'role'=>'admin','location'=>'Rajkot, Gujarat','bio'=>'Platform administrator']);
        $people=[];
        foreach ([['Aarav Patel','aarav@skillbridge.test','Ahmedabad, Gujarat'],['Diya Shah','diya@skillbridge.test','Rajkot, Gujarat'],['Kabir Mehta','kabir@skillbridge.test','Vadodara, Gujarat'],['Mira Joshi','mira@skillbridge.test','Surat, Gujarat'],['Riya Desai','riya@skillbridge.test','Gandhinagar, Gujarat']] as $person) {
            $people[]=User::updateOrCreate(['email'=>$person[1]],['name'=>$person[0],'password'=>Hash::make('password'),'role'=>'user','location'=>$person[2],'bio'=>'Curious learner and generous teacher on SkillBridge.']);
        }
        $cats=[['Design & Creative','🎨','UI/UX, graphic design, illustration and creative tools.'],['Technology','💻','Coding, web development, data and digital skills.'],['Business','📈','Marketing, sales, finance and entrepreneurship.'],['Languages','🌐','English, Gujarati, Hindi and other language practice.'],['Music','🎵','Guitar, piano, vocals and music production.'],['Lifestyle','🌿','Cooking, fitness, photography and everyday skills.']];
        $categories=[]; foreach($cats as [$name,$icon,$desc]) $categories[$name]=Category::updateOrCreate(['slug'=>Str::slug($name)],['name'=>$name,'icon'=>$icon,'description'=>$desc,'is_active'=>true]);
        $skills=[
            [$people[0],$categories['Technology'],'Build a modern Laravel website','Learn practical Laravel, MySQL and Blade by building a real project.','I help beginners turn a blank Laravel app into a polished web product. We cover routes, controllers, models, migrations, validation and Blade UI.','Intermediate','Online','https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=80'],
            [$people[1],$categories['Design & Creative'],'UI/UX design for real products','Turn rough ideas into clean, user-friendly product interfaces.','We can work through user flows, wireframes, design systems and high-fidelity screens using Figma.','Intermediate','Both','https://images.unsplash.com/photo-1558655146-d09347e92766?auto=format&fit=crop&w=900&q=80'],
            [$people[2],$categories['Languages'],'Conversational English practice','Friendly weekly conversations to build confidence in English.','Practice everyday conversation, vocabulary and interview communication in a relaxed environment.','Beginner','Online','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=900&q=80'],
            [$people[3],$categories['Business'],'Instagram marketing basics','Learn a simple content system for a small business.','Create a repeatable content plan, understand hooks and captions, and measure what actually works.','Beginner','Online','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=900&q=80'],
            [$people[4],$categories['Music'],'Acoustic guitar from zero','Learn chords and play your first songs without complicated theory.','A beginner-friendly path from tuning and basic chords to rhythm patterns and simple songs.','Beginner','Both','https://images.unsplash.com/photo-1525201548942-d8732f6617a0?auto=format&fit=crop&w=900&q=80'],
            [$people[0],$categories['Lifestyle'],'Street photography','Build your eye for light, composition and candid moments.','Learn practical camera settings and composition through small weekly photo challenges.','Advanced','In person','https://images.unsplash.com/photo-1452587925148-ce544e77e70d?auto=format&fit=crop&w=900&q=80'],
            [$people[2],$categories['Technology'],'Python automation','Automate repetitive office tasks with approachable Python.','We can build small scripts for spreadsheets, files, reports and data cleanup.','Intermediate','Online','https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=900&q=80'],
            [$people[3],$categories['Design & Creative'],'Canva for small businesses','Design social posts, flyers and simple brand assets quickly.','A practical crash course for owners who want better visuals without becoming a designer.','Beginner','Online','https://images.unsplash.com/photo-1545235617-9465d2a55698?auto=format&fit=crop&w=900&q=80'],
        ];
        foreach($skills as [$owner,$cat,$title,$short,$desc,$level,$mode,$image]) Skill::updateOrCreate(['slug'=>Str::slug($title).'-demo'],['user_id'=>$owner->id,'category_id'=>$cat->id,'title'=>$title,'short_description'=>$short,'description'=>$desc,'level'=>$level,'mode'=>$mode,'location'=>$owner->location,'image'=>$image,'is_active'=>true]);
    }
}
