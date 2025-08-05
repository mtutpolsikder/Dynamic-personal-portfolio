<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Client;
use App\Models\PricingPlan;
use App\Models\Gallery;
use App\Models\SocialLink;

class AdvancedDemoSeeder extends Seeder
{
    public function run()
    {
        Blog::create([
            'title' => 'Welcome to My Portfolio',
            'slug' => 'welcome-to-my-portfolio',
            'content' => json_encode([
                'en' => 'This is an example blog post in English.',
                'bn' => 'এটি একটি বাংলা ব্লগ পোস্টের নমুনা।'
            ]),
            'is_published' => true,
            'tags' => json_encode(['portfolio', 'welcome']),
        ]);

        Project::create([
            'title' => json_encode(['en' => 'Smart AI Chatbot', 'bn' => 'স্মার্ট এআই চ্যাটবট']),
            'description' => json_encode([
                'en' => 'An advanced AI chatbot for business automation.',
                'bn' => 'ব্যবসায়িক অটোমেশনের জন্য উন্নত এআই চ্যাটবট।'
            ]),
            'image' => '/demo/project1.jpg',
            'live_url' => 'https://example.com/demo',
            'github_url' => 'https://github.com/utpolsikder/ai-chatbot',
            'is_featured' => true,
        ]);

        Service::create([
            'title' => json_encode(['en' => 'Digital Marketing', 'bn' => 'ডিজিটাল মার্কেটিং']),
            'description' => json_encode(['en' => 'Grow your business online.', 'bn' => 'আপনার ব্যবসা অনলাইনে বৃদ্ধি করুন।']),
            'icon' => 'fas fa-bullhorn',
        ]);

        Testimonial::create([
            'client_name' => 'John Doe',
            'client_image' => '/demo/john.jpg',
            'content' => json_encode(['en' => 'Great work and communication!', 'bn' => 'চমৎকার কাজ এবং যোগাযোগ!']),
            'designation' => 'CEO, Acme Corp',
        ]);

        Client::create([
            'name' => 'Acme Corp',
            'logo' => '/demo/acme.png',
            'url' => 'https://acme.com'
        ]);

        PricingPlan::create([
            'title' => json_encode(['en' => 'Premium', 'bn' => 'প্রিমিয়াম']),
            'features' => json_encode(['en' => ['All features', 'Priority Support'], 'bn' => ['সব ফিচার', 'প্রায়োরিটি সাপোর্ট']]),
            'price' => 99.99,
            'interval' => 'month',
        ]);

        Gallery::create([
            'image' => '/demo/gallery1.jpg',
            'caption' => json_encode(['en' => 'My Award', 'bn' => 'আমার পুরস্কার'])
        ]);

        SocialLink::create([
            'platform' => 'Facebook',
            'url' => 'https://facebook.com/utpolsikder',
            'icon' => 'fab fa-facebook'
        ]);
    }
}
