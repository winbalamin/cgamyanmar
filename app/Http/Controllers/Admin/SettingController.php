<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    /** Editable keys, grouped, in display order. */
    public const FIELDS = [
        'organisation' => [
            'label'  => ['my' => 'အဖွဲ့အစည်း', 'en' => 'Organisation'],
            'fields' => [
                'org_name_my'   => ['my' => 'အဖွဲ့အစည်းအမည် (မြန်မာ)', 'en' => 'Organisation name (Burmese)'],
                'org_name_en'   => ['my' => 'အဖွဲ့အစည်းအမည် (English)', 'en' => 'Organisation name (English)'],
                'founded_date'  => ['my' => 'စတင်တည်ထောင်သည့်နေ့', 'en' => 'Founded'],
                'founded_year'  => ['my' => 'တည်ထောင်သည့်ခုနှစ်', 'en' => 'Founded year'],
                'reg_no'        => ['my' => 'မှတ်ပုံတင်အမှတ်', 'en' => 'Registration No.'],
                'reg_date'      => ['my' => 'မှတ်ပုံတင်ထုတ်ပေးသည့်နေ့', 'en' => 'Registered on'],
                'registered_by' => ['my' => 'မှတ်ပုံတင်ခွင့်ပြုသည့်အဖွဲ့', 'en' => 'Registered with'],
                'member_count'  => ['my' => 'အသင်းဝင်ဦးရေ', 'en' => 'Member count'],
            ],
        ],
        'contact' => [
            'label'  => ['my' => 'ဆက်သွယ်ရန်', 'en' => 'Contact'],
            'fields' => [
                'office_address_my' => ['my' => 'ရုံးလိပ်စာ (မြန်မာ)', 'en' => 'Office address (Burmese)'],
                'office_address_en' => ['my' => 'ရုံးလိပ်စာ (English)', 'en' => 'Office address (English)'],
                'branch_address_my' => ['my' => 'ရုံးခွဲလိပ်စာ (မြန်မာ)', 'en' => 'Branch address (Burmese)'],
                'branch_address_en' => ['my' => 'ရုံးခွဲလိပ်စာ (English)', 'en' => 'Branch address (English)'],
                'email'             => ['my' => 'အီးမေးလ်', 'en' => 'Email'],
                'phone'             => ['my' => 'ဖုန်း', 'en' => 'Phone'],
                'viber'             => ['my' => 'Viber Channel', 'en' => 'Viber channel'],
                'cpd_url'           => ['my' => 'CPD စနစ် URL', 'en' => 'CPD system URL'],
            ],
        ],
        'home' => [
            'label'  => ['my' => 'ပင်မစာမျက်နှာ', 'en' => 'Home page'],
            'fields' => [
                'hero_title_my' => ['my' => 'ပင်မခေါင်းစဉ် (မြန်မာ)', 'en' => 'Hero title (Burmese)'],
                'hero_title_en' => ['my' => 'ပင်မခေါင်းစဉ် (English)', 'en' => 'Hero title (English)'],
                'hero_lead_my'  => ['my' => 'ပင်မစာသား (မြန်မာ)', 'en' => 'Hero lead (Burmese)'],
                'hero_lead_en'  => ['my' => 'ပင်မစာသား (English)', 'en' => 'Hero lead (English)'],
            ],
        ],
    ];

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'groups'   => self::FIELDS,
            'settings' => Setting::query()->pluck('value', 'key')->all(),
        ]);
    }

    public function update(Request $request)
    {
        $keys = collect(self::FIELDS)->flatMap(fn ($g) => array_keys($g['fields']))->all();

        $data = $request->validate(
            collect($keys)->mapWithKeys(fn ($k) => [$k => ['nullable', 'string', 'max:2000']])->all()
        );

        foreach ($data as $key => $value) {
            Setting::put($key, $value);
        }

        return back()->with('status', 'Settings saved.');
    }
}
