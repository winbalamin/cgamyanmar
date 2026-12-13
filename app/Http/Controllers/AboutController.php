<?php

namespace App\Http\Controllers;

use App\Models\AnnualReport;
use App\Models\Member;
use App\Models\Milestone;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        return view('public.about', [
            'page'       => Page::published()->where('slug', 'about')->first(),
            'milestones' => Milestone::ordered()->get(),
            'facts'      => [
                ['key' => 'org_name',      'label' => ['my' => 'အဖွဲ့အစည်းအမည်', 'en' => 'Organisation']],
                ['key' => 'founded_date',  'label' => ['my' => 'စတင်တည်ထောင်သည့်နေ့', 'en' => 'Founded']],
                ['key' => 'reg_no',        'label' => ['my' => 'မှတ်ပုံတင်အမှတ်', 'en' => 'Registration No.']],
                ['key' => 'reg_date',      'label' => ['my' => 'မှတ်ပုံတင်ထုတ်ပေးသည့်နေ့', 'en' => 'Registered on']],
                ['key' => 'registered_by', 'label' => ['my' => 'မှတ်ပုံတင်ခွင့်ပြုသည့်အဖွဲ့', 'en' => 'Registered with']],
                ['key' => 'member_count',  'label' => ['my' => 'နှစ်ကုန်အသင်းဝင်', 'en' => 'Members at year end']],
            ],
            'reports'    => AnnualReport::published()->get(),
            'pages'      => Page::published()->orderBy('sort_order')->orderBy('title_my')->get(),
        ]);
    }
}
