<?php

namespace Database\Seeders;

use App\Modules\Website\Models\AboutPoint;
use App\Modules\Website\Models\AboutSection;
use App\Modules\Website\Models\ContactSection;
use App\Modules\Website\Models\CtaSection;
use App\Modules\Website\Models\DirectionCard;
use App\Modules\Website\Models\FocusArea;
use App\Modules\Website\Models\GalleryItem;
use App\Modules\Website\Models\HeroSection;
use App\Modules\Website\Models\HeroSlide;
use App\Modules\Website\Models\NavigationItem;
use App\Modules\Website\Models\OwnerMessage;
use App\Modules\Website\Models\SiteSetting;
use App\Modules\Website\Models\Statistic;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        DB::transaction(function (): void {
            $this->call(AdminUserSeeder::class);

            $settings = [
                ['key'=>'brand_name','label'=>'Brand name','group_name'=>'General','value'=>'Bashir Agro','input_type'=>'text','sort_order'=>1],
                ['key'=>'logo_path','label'=>'Website logo','group_name'=>'General','value'=>'public:images/default/bashir-agro-logo.svg','input_type'=>'image','sort_order'=>2],
                ['key'=>'favicon_path','label'=>'Browser favicon','group_name'=>'General','value'=>null,'input_type'=>'image','sort_order'=>3],
                ['key'=>'logo_alt','label'=>'Logo alt text','group_name'=>'General','value'=>'Bashir Agro logo','input_type'=>'text','sort_order'=>4],
                ['key'=>'meta_title','label'=>'Browser title','group_name'=>'General','value'=>'Bashir Agro | Fresh Food, Local Roots','input_type'=>'text','sort_order'=>5],
                ['key'=>'meta_description','label'=>'Meta description','group_name'=>'General','value'=>'Bashir Agro is a Bangladeshi agro firm focused on vegetables, pond fish, cattle and quality feed.','input_type'=>'textarea','sort_order'=>6],
                ['key'=>'hero_primary_button','label'=>'Primary button label','group_name'=>'Hero','value'=>'Explore Our Farm','input_type'=>'text','sort_order'=>10],
                ['key'=>'hero_secondary_button','label'=>'Secondary button label','group_name'=>'Hero','value'=>'Talk to Us','input_type'=>'text','sort_order'=>11],
                ['key'=>'focus_eyebrow','label'=>'Focus eyebrow','group_name'=>'Focus Areas','value'=>'What we do','input_type'=>'text','sort_order'=>20],
                ['key'=>'focus_title','label'=>'Focus heading','group_name'=>'Focus Areas','value'=>'Four areas. One connected farm.','input_type'=>'text','sort_order'=>21],
                ['key'=>'focus_description','label'=>'Focus description','group_name'=>'Focus Areas','value'=>'Each part supports the others. Crops, ponds, cattle and feed are managed as one practical farming system.','input_type'=>'textarea','sort_order'=>22],
                ['key'=>'direction_eyebrow','label'=>'Direction eyebrow','group_name'=>'Mission Section','value'=>'Direction','input_type'=>'text','sort_order'=>30],
                ['key'=>'direction_title','label'=>'Direction heading','group_name'=>'Mission Section','value'=>'From a local need to a bigger promise.','input_type'=>'text','sort_order'=>31],
                ['key'=>'gallery_eyebrow','label'=>'Gallery eyebrow','group_name'=>'Gallery','value'=>'Farm gallery','input_type'=>'text','sort_order'=>40],
                ['key'=>'gallery_title','label'=>'Gallery heading','group_name'=>'Gallery','value'=>'A look at our everyday work.','input_type'=>'text','sort_order'=>41],
                ['key'=>'gallery_description','label'=>'Gallery description','group_name'=>'Gallery','value'=>'Sample farming photos are arranged in a clean, equal-sized gallery. Replace them with original Bashir Agro photos before launch.','input_type'=>'textarea','sort_order'=>42],
                ['key'=>'footer_summary','label'=>'Footer summary','group_name'=>'Footer','value'=>'Local roots. Responsible farming. A clear ambition to serve Bangladesh and go beyond.','input_type'=>'textarea','sort_order'=>50],
                ['key'=>'copyright_text','label'=>'Copyright text','group_name'=>'Footer','value'=>'Bashir Agro. All rights reserved.','input_type'=>'text','sort_order'=>51],
                ['key'=>'footer_note','label'=>'Footer note','group_name'=>'Footer','value'=>'Sample photography: Unsplash. Replace with original Bashir Agro photos before launch.','input_type'=>'textarea','sort_order'=>52],
            ];
            foreach ($settings as $setting) SiteSetting::query()->updateOrCreate(['key'=>$setting['key']],$setting);


            NavigationItem::query()->delete();
            foreach ([
                ['label'=>'About','section_key'=>'about','sort_order'=>1,'is_active'=>true],
                ['label'=>'Focus Areas','section_key'=>'focus','sort_order'=>2,'is_active'=>true],
                ['label'=>'Mission','section_key'=>'mission','sort_order'=>3,'is_active'=>true],
                ['label'=>'Gallery','section_key'=>'gallery','sort_order'=>4,'is_active'=>true],
                ['label'=>"Owner's Message",'section_key'=>'message','sort_order'=>5,'is_active'=>true],
                ['label'=>'Contact','section_key'=>'contact','sort_order'=>6,'is_active'=>true],
            ] as $row) NavigationItem::create($row);

            HeroSection::query()->delete();
            HeroSection::create([
                'eyebrow'=>'Fresh from Naoshendi, Bangladesh',
                'title'=>'Good food starts with honest farming.',
                'description'=>'Bashir Agro grows vegetables, raises fish and cattle, and produces dependable feed—starting with the needs of our local community and building toward all of Bangladesh.',
            ]);
            HeroSlide::query()->delete();
            foreach ([
                ['image_path'=>'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=2000&q=85','image_alt'=>'Green farm field','sort_order'=>1,'is_active'=>true],
                ['image_path'=>'https://images.unsplash.com/photo-1625246333195-78d9c38ad449?auto=format&fit=crop&w=2000&q=85','image_alt'=>'Agricultural field','sort_order'=>2,'is_active'=>true],
                ['image_path'=>'https://images.unsplash.com/photo-1492496913980-501348b61469?auto=format&fit=crop&w=2000&q=85','image_alt'=>'Farm landscape','sort_order'=>3,'is_active'=>true],
            ] as $row) HeroSlide::create($row);

            Statistic::query()->delete();
            foreach ([
                ['image_path'=>'public:images/default/stat-farm.svg','value'=>4,'suffix'=>'','label'=>'Main farm areas','sort_order'=>1,'is_active'=>true],
                ['image_path'=>'public:images/default/stat-fish.svg','value'=>3,'suffix'=>'','label'=>'Fish ponds and growing','sort_order'=>2,'is_active'=>true],
                ['image_path'=>'public:images/default/stat-community.svg','value'=>100,'suffix'=>'%','label'=>'Local-first commitment %','sort_order'=>3,'is_active'=>true],
                ['image_path'=>'public:images/default/stat-vision.svg','value'=>1,'suffix'=>'','label'=>'Long-term national vision','sort_order'=>4,'is_active'=>true],
            ] as $row) Statistic::create($row);

            AboutSection::query()->delete();
            AboutSection::create([
                'eyebrow'=>'Why it all started','title'=>'A farm with a simple purpose.',
                'description_primary'=>'Bashir Agro began with a practical idea: local people should have better access to fresh, responsibly produced food. We started close to home, learning from the land, the ponds and the people around us.',
                'description_secondary'=>'Now the goal is wider. First serve Naoshendi well. Then supply across Bangladesh. In time, take trusted Bangladeshi agro products to international markets.',
                'image_path'=>'https://images.unsplash.com/photo-1592982537447-7440770cbfc9?auto=format&fit=crop&w=1400&q=85','image_alt'=>'Farmer working in a cultivated field',
                'badge_title'=>'Rooted locally','badge_text'=>'Built to serve families with safe, fresh and responsible food.',
            ]);
            AboutPoint::query()->delete();
            foreach ([
                'Responsible production with attention to food safety and animal care.',
                'Local jobs, local supply and strong relationships with nearby communities.',
                'Steady growth without losing quality or trust.',
            ] as $i=>$text) AboutPoint::create(['text'=>$text,'sort_order'=>$i+1,'is_active'=>true]);

            FocusArea::query()->delete();
            foreach ([
                ['title'=>'Vegetable Production','description'=>'Seasonal vegetables grown with careful soil management, reduced chemical dependence and local freshness in mind.','tagline'=>'Fresh harvests','image_path'=>'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=1200&q=85','image_alt'=>'Vegetable Production sample photo'],
                ['title'=>'Pond Fish Farming','description'=>'Fish raised across multiple ponds with routine water checks, balanced feeding and responsible stocking.','tagline'=>'Healthy ponds','image_path'=>'https://images.unsplash.com/photo-1535591273668-578e31182c4f?auto=format&fit=crop&w=1200&q=85','image_alt'=>'Pond Fish Farming sample photo'],
                ['title'=>'Cattle','description'=>'Cattle raised with regular care, clean shelter, good nutrition and a focus on healthy growth.','tagline'=>'Better care','image_path'=>'https://images.unsplash.com/photo-1500595046743-cd271d694d30?auto=format&fit=crop&w=1200&q=85','image_alt'=>'Cattle sample photo'],
                ['title'=>'Feed Business','description'=>'Consistent feed products designed to support farm productivity and dependable nutrition.','tagline'=>'Quality inputs','image_path'=>'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=85','image_alt'=>'Feed Business sample photo'],
            ] as $i=>$row) FocusArea::create($row+['sort_order'=>$i+1,'is_active'=>true]);

            DirectionCard::query()->delete();
            foreach ([
                ['image_path'=>'public:images/default/direction-mission.svg','number'=>'01','title'=>'Mission','description'=>'Produce safe, fresh and dependable agro products while serving local families, creating work and improving farming practices.'],
                ['image_path'=>'public:images/default/direction-vision.svg','number'=>'02','title'=>'Vision','description'=>'Become a trusted Bangladeshi agro brand that serves the country and reaches selected international markets with pride.'],
                ['image_path'=>'public:images/default/direction-values.svg','number'=>'03','title'=>'Values','description'=>'Honesty in production. Care for people and animals. Respect for the land. Long-term relationships over quick gains.'],
            ] as $i=>$row) DirectionCard::create($row+['sort_order'=>$i+1,'is_active'=>true]);

            OwnerMessage::query()->delete();
            OwnerMessage::create([
                'eyebrow'=>"Owner's message",'title'=>'We want people to know where their food comes from.',
                'quote'=>'Bashir Agro started with a local responsibility. We saw demand for cleaner food and dependable farm products. Our promise is to grow carefully, stay honest, and never forget the people who trusted us first.',
                'description'=>'We are building step by step—improving our ponds, expanding production, caring for our cattle and developing feed that farmers can rely on.',
                'owner_name'=>'Md. Bashir Uddin','owner_designation'=>'Founder & Managing Director, Bashir Agro',
                'image_path'=>'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=1000&q=85','image_alt'=>'Sample portrait for Md. Bashir Uddin',
            ]);

            GalleryItem::query()->delete();
            foreach ([
                ['https://images.unsplash.com/photo-1523742810063-7c08d7c7c9f3?auto=format&fit=crop&w=1400&q=85','Farm field and agricultural work'],
                ['https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=1200&q=85','Fresh vegetables'],
                ['https://images.unsplash.com/photo-1535591273668-578e31182c4f?auto=format&fit=crop&w=1200&q=85','Fish farming sample'],
                ['https://images.unsplash.com/photo-1500595046743-cd271d694d30?auto=format&fit=crop&w=1200&q=85','Cattle farming sample'],
                ['https://images.unsplash.com/photo-1499529112087-3cb3b73cec95?auto=format&fit=crop&w=1400&q=85','Green agricultural field'],
                ['https://images.unsplash.com/photo-1530507629858-e4977d30e9e0?auto=format&fit=crop&w=1200&q=85','Farmer and farm operations'],
            ] as $i=>$row) GalleryItem::create(['image_path'=>$row[0],'image_alt'=>$row[1],'sort_order'=>$i+1,'is_active'=>true]);

            ContactSection::query()->delete();
            ContactSection::create([
                'eyebrow'=>'Visit or contact us','title'=>'Let’s grow something good.','description'=>'For product enquiries, supply discussions or farm visits, contact the Bashir Agro team.',
                'address'=>'Naoshendi, Bangladesh','phone_primary'=>'+880 1712-345678','phone_secondary'=>'+880 1812-345678','email'=>'hello@bashiragro.com',
                'business_hours'=>'Saturday–Thursday, 8:00 AM–6:00 PM',
                'address_icon_path'=>'public:images/default/contact-location.svg','phone_icon_path'=>'public:images/default/contact-phone.svg',
                'email_icon_path'=>'public:images/default/contact-email.svg','hours_icon_path'=>'public:images/default/contact-hours.svg',
                'map_embed_url'=>'https://www.google.com/maps?q=Naoshendi%2C%20Bangladesh&output=embed',
                'note'=>'The phone numbers, email and owner name are sample content. Replace them with confirmed business details before publishing.',
            ]);

            CtaSection::query()->delete();
            CtaSection::create(['eyebrow'=>'Wholesale & supply','title'=>'Interested in buying from Bashir Agro?','description'=>'Speak with us about vegetables, fish, cattle or feed supply.','button_label'=>'Call Now','button_url'=>'tel:+8801712345678']);
        });
    }
}
