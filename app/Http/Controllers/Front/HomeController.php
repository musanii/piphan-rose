<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\News;
use App\Models\Notice;
use App\Models\Programme;
use App\Models\Testimonial;
use A17\Twill\Facades\TwillCapsules;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Cache homepage data for 10 minutes for performance
        $data = Cache::remember('homepage_data', 600, function () {
            return [
                'programmes'   => Programme::published()
                    ->orderBy('position')
                    ->take(4)
                    ->get(),

                'news'         => News::published()
                    ->latest('published_at')
                    ->take(6)
                    ->get(),

                'featuredNews' => News::published()
                    ->where('featured', true)
                    ->latest('published_at')
                    ->first(),

                'events'       => Event::published()
                    ->where('start_date', '>=', now())
                    ->orderBy('start_date')
                    ->take(5)
                    ->get(),

                'testimonials' => Testimonial::published()
                    ->orderBy('position')
                    ->take(3)
                    ->get(),

                'gallery'      => GalleryItem::published()
                    ->where('featured', true)
                    ->orderBy('position')
                    ->take(8)
                    ->get(),

                'notices'      => Notice::published()
                    ->where(function ($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>=', now());
                    })
                    ->where('audience', 'all')
                    ->orderBy('position')
                    ->take(3)
                    ->get(),
            ];
        });

        return view('front.pages.home', array_merge($data, [
            'settings' => $this->getSettings(),
        ]));
    }

    protected function getSettings(): array
    {
        return [
            'hero_headline'       => twillSetting('homepage.hero_headline', 'Nurturing Tomorrow\'s Leaders Today'),
            'hero_subheadline'    => twillSetting('homepage.hero_subheadline', 'Excellence in Education'),
            'hero_cta_label'      => twillSetting('homepage.hero_cta_label', 'Apply for Admission'),
            'stats_students'      => twillSetting('homepage.stats_students', '847'),
            'stats_teachers'      => twillSetting('homepage.stats_teachers', '52'),
            'stats_pass_rate'     => twillSetting('homepage.stats_pass_rate', '98'),
            'stats_years'         => twillSetting('homepage.stats_years', '25'),
            'site_phone'          => twillSetting('site.phone', '+254 700 123 456'),
            'site_email'          => twillSetting('site.email', 'info@piphanrose.edu.ke'),
            'site_address'        => twillSetting('site.address', 'P.O. Box 12345, Westlands, Nairobi'),
        ];
    }
}
