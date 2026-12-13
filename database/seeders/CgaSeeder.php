<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Milestone;
use App\Models\Setting;
use App\Models\Seminar;
use Illuminate\Database\Seeder;

/**
 * Seeds the site with the facts published in the CGA 2026 annual report
 * ("CGA-Updated Draft Annual report-2026", presented 17 Jan 2027).
 */
class CgaSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $this->patrons();
        $this->executives();
        $this->committee();
        $this->seminars();
        $this->milestones();
    }

    private function settings(): void
    {
        $rows = [
            ['org_name_my', 'ဝါဏိဇ္ဇဘွဲ့ရများအသင်း (မြန်မာ)', 'organisation'],
            ['org_name_en', "Commerce Graduates' Association (Myanmar)", 'organisation'],
            ['founded_date', '၁၉၅၄ ခုနှစ်၊ ဇန်နဝါရီလ ၁၇ ရက်', 'organisation'],
            ['founded_year', '1954', 'organisation'],
            ['reg_no', '၁/ပြည်တွင်း/၀၁၀၄ (၂၀၂၂)', 'organisation'],
            ['reg_date', '၄ ရက်၊ နို၀င်ဘာလ၊ ၂၀၂၄ ခုနှစ်', 'organisation'],
            ['registered_by', 'ပြည်ထောင်စုမှတ်ပုံတင်ရေးအဖွဲ့ / ပြည်ထဲရေး၀န်ကြီးဌာန', 'organisation'],
            ['member_count', '1530', 'organisation'],

            ['office_address_my', 'အမှတ် (၃၇/၄၁)၊ (၅၀) လမ်း၊ အမှတ် (၅) ရပ်ကွက်၊ ဗိုလ်တထောင်မြို့နယ်၊ ရန်ကုန်မြို့။', 'contact'],
            ['office_address_en', 'No. 37/41, 50th Street, Ward 5, Botahtaung Township, Yangon.', 'contact'],
            ['branch_address_my', 'အမှတ် (၃၄၅)၊ (၈) လွှာ၊ အောက်ပုစွန်တောင်လမ်း၊ ပုစွန်တောင် မြို့နယ်၊ ရန်ကုန်မြို့။', 'contact'],
            ['branch_address_en', 'No. 345, 8th Floor, Lower Pazundaung Road, Pazundaung Township, Yangon.', 'contact'],
            ['email', 'info@cgamyanmar.org', 'contact'],
            ['phone', '', 'contact'],
            ['viber', 'CGA Viber Channel', 'contact'],
            ['cpd_url', config('cga.cpd_url'), 'contact'],

            ['hero_title_my', 'ဝါဏိဇ္ဇဘွဲ့ရများအသင်း (မြန်မာ)', 'home'],
            ['hero_title_en', "Commerce Graduates' Association (Myanmar)", 'home'],
            ['hero_lead_my', 'ဝါဏိဇ္ဇဘာသာရပ်ဆိုင်ရာ ပညာဗဟုသုတ ပြန့်ပွားတိုးတက်စေရန်၊ အသင်းသားများ စည်းလုံးညီညွတ်စေရန်နှင့် အသက်မွေးဝမ်းကျောင်းဆိုင်ရာ စဉ်ဆက်မပြတ် သင်ယူလေ့လာမှုကို အားပေးရန်။', 'home'],
            ['hero_lead_en', 'Advancing commerce knowledge, strengthening the bond between graduates, and encouraging lifelong professional learning.', 'home'],
        ];

        foreach ($rows as [$key, $value, $group]) {
            Setting::put($key, $value, $group);
        }
    }

    private function patrons(): void
    {
        $patrons = [
            ['ဒေါက်တာ ဒေါ်ရီရီမြင့်', 'Dr Daw Yi Yi Myint'],
            ['ဒေါက်တာ ဒေါ်ခင်အုန်းသန့်', 'Dr Daw Khin Ohn Sant'],
            ['ဒေါက်တာ ဒေါ်လှမြင့်', 'Dr Daw Hla Myint'],
            ['ဒေါက်တာ အောင်ထွန်းသက်', 'Dr Aung Tun Thet'],
            ['ဦးမောင်မောင်ထိပ်', 'U Maung Maung Hteik'],
        ];

        foreach ($patrons as $i => [$my, $en]) {
            Member::updateOrCreate(
                ['name_my' => $my, 'category' => 'patron'],
                [
                    'name_en'     => $en,
                    'position_my' => 'နာယက',
                    'position_en' => 'Patron',
                    'sort_order'  => $i + 1,
                    'is_active'   => true,
                ]
            );
        }
    }

    private function executives(): void
    {
        // 9 office-bearers registered with the association (annual report §4).
        $rows = [
            ['ဒေါ်စိုးစိုးအောင်', 'Daw Soe Soe Aung', 'ဥက္ကဋ္ဌ', 'Chairman'],
            ['ဒေါ်မြမြသိန်း', 'Daw Mya Mya Thein', 'ဒု-ဥက္ကဋ္ဌ', 'Vice Chairman'],
            ['ဦးသန်းအောင်', 'U Than Aung', 'ဒု-ဥက္ကဋ္ဌ', 'Vice Chairman'],
            ['ဦးမိုးကျော်', 'U Moe Kyaw', 'အတွင်းရေးမှူး', 'Secretary'],
            ['ဒေါ်ဝင်းဝင်းရွှေ', 'Daw Win Win Shwe', 'တွဲဖက်အတွင်းရေးမှူး', 'Joint Secretary'],
            ['ဒေါ်တင်တင်ညို', 'Daw Tin Tin Nyo', 'ဘဏ္ဍာရေးမှူး', 'Treasurer'],
            ['ဒေါ်ခင်ပြည့်ဖြိုး', 'Daw Khin Pyae Phyo', 'တွဲဖက်ဘဏ္ဍာရေးမှူး', 'Joint Treasurer'],
            ['ဦးဝေလင်း', 'U Wai Lin', 'စာရင်းစစ်', 'Auditor'],
            ['ဒေါ်ချိုချိုတိုး', 'Daw Cho Cho Toe', 'အလုပ်အမှုဆောင်', 'Executive Member'],
        ];

        foreach ($rows as $i => [$my, $en, $pmy, $pen]) {
            Member::updateOrCreate(
                ['name_my' => $my, 'category' => 'executive'],
                [
                    'name_en'     => $en,
                    'position_my' => $pmy,
                    'position_en' => $pen,
                    'sort_order'  => $i + 1,
                    'is_active'   => true,
                ]
            );
        }
    }

    private function committee(): void
    {
        // 25 additional executive members (annual report §4, second table).
        $names = [
            ['ဦးမိုးခက်', 'U Moe Khet'],
            ['ဒေါ်နုနုသန်း', 'Daw Nu Nu Than'],
            ['ဦးမြင့်စိုး', 'U Myint Soe'],
            ['ဒေါ်တင်မာရီ', 'Daw Tin Mar Yi'],
            ['ဦးစိုးပိုင်', 'U Soe Paing'],
            ['ဒေါ်ဆန်းဆန်းလှ', 'Daw San San Hla'],
            ['ဦးထွန်းမြင့်', 'U Tun Myint'],
            ['ဦးဝမ်းတင်', 'U Wan Tin'],
            ['ဒေါ်စမ်းသွင်', 'Daw San Thwin'],
            ['ဒေါ်ရင်ကြည်', 'Daw Yin Kyi'],
            ['ဦးကျော်ထွန်းအောင်', 'U Kyaw Tun Aung'],
            ['ဒေါ်ခိုင်ရည်မွန်', 'Daw Khaing Yee Mon'],
            ['ဦးမင်းလွင်ဦး', 'U Min Lwin Oo'],
            ['ဦးမြင့်သိန်း', 'U Myint Thein'],
            ['ဦးနေမျိုးအောင်', 'U Nay Myo Aung'],
            ['ဦးသိန်းလွင်', 'U Thein Lwin'],
            ['ဒေါ်စုစုတင်', 'Daw Su Su Tin'],
            ['ဦးသန်းထိုက်အောင်', 'U Than Htaik Aung'],
            ['ဒေါ်အေးသီတာ', 'Daw Aye Thida'],
            ['ဒေါ်ဥမ္မာလှိုင်', 'Daw Umma Hlaing'],
            ['ဒေါ်ခိုင်နွယ်စိုး', 'Daw Khaing Nwe Soe'],
            ['ဒေါ်ခင်စပယ်မြိုင်', 'Daw Khin Sabai Myaing'],
            ['ဒေါ်သန်းသန်းဝင်း', 'Daw Than Than Win'],
            ['ဦးဝင်းဗလမင်း', 'U Win Bala Min'],
            ['ဦးကျော်အောင်', 'U Kyaw Aung'],
        ];

        foreach ($names as $i => [$my, $en]) {
            Member::updateOrCreate(
                ['name_my' => $my, 'category' => 'committee'],
                [
                    'name_en'     => $en,
                    'position_my' => 'အလုပ်အမှုဆောင်',
                    'position_en' => 'Executive Member',
                    'sort_order'  => $i + 1,
                    'is_active'   => true,
                ]
            );
        }
    }

    private function seminars(): void
    {
        // 2026 seminar calendar (annual report §11, table of 9 sessions).
        $rows = [
            [
                '2026-02-15', '202602',
                '2026 Business Strategies and Auditing Frameworks',
                '2026 Business Strategies and Auditing Frameworks',
                'U Moe Kyaw (Secretary, CGA), Daw Tin Mar Yi (Board Member, CGA), Daw Win Win Shwe (Joint Secretary, CGA)',
                151,
            ],
            [
                '2026-03-22', '202603',
                'ငွေကြေးခဝါချမှုနှင့် အကြမ်းဖက်မှုကို ငွေကြေးထောက်ပံ့မှု တိုက်ဖျက်ရေးဥပဒေ၊ စည်းမျဉ်းများနှင့် လိုက်နာဆောင်ရွက်ရေးဆိုင်ရာ အသိပညာမြှင့်တင်ရေးဟောပြောပွဲ',
                'Anti-Money Laundering and Counter-Terrorism Financing: Law, Regulations and Compliance',
                'ဒေါ်ခိုင်ဇင်၀င်း / Daw Khaing Zin Win',
                190,
            ],
            [
                '2026-04-26', '202604',
                'မြန်မာနိုင်ငံကုမ္ပဏီများ ဥပဒေနှင့် ညွှန်ကြားချက်များအရ ကုမ္ပဏီများ လိုက်နာရမည့် တာ၀န် နှင့် လုပ်ထုံးလုပ်နည်းများ',
                'Companies\' Duties and Procedures under the Myanmar Companies Law and Related Directives',
                'ဒေါ်သင်းသင်းမြတ် (ညွှန်ကြားရေးမှူး၊ ရင်းနှီးမြှပ်နှံမှုနှင့် ကုမ္ပဏီများ ညွှန်ကြားမှု ဦးစီးဌာန) / Daw Thin Thin Myat (Director, DICA)',
                214,
            ],
            [
                '2026-05-10', '202605',
                'Current Trade Situation',
                'Current Trade Situation',
                'ဦးသိန်းမြင့်ဝေ (M.Econ) / U Thein Myint Wai (M.Econ)',
                162,
            ],
            [
                '2026-06-13', '202606',
                'IFRS 9: Financial Instruments',
                'IFRS 9: Financial Instruments',
                'ဦးမိုးကျော် / ဒေါ်နီလာဝင်း — U Moe Kyaw, Daw Nilar Win',
                246,
            ],
            [
                '2026-08-01', '202608',
                'မြန်မာ့မက်ခရိုစီးပွားရေး စိန်ခေါ်မှုများနှင့် ဖြေရှင်းနည်းများ / IFRS 18 အနှစ်သာရ',
                'Myanmar Macro Economic Challenges and Solutions / Deep Dive to IFRS 18',
                'Dr Maung Aung, U Moe Kyaw (Secretary, CGA)',
                149,
            ],
            [
                '2026-09-06', '202609',
                'စည်းမျဉ်းဘောင်နှင့် IASB အယူအဆဆိုင်ရာ မူဘောင်၊ IAS 8 — စာရင်းမူဝါဒများ၊ ခန့်မှန်းချက်နှင့် အမှားများ ပြောင်းလဲခြင်း',
                'The Regulatory Framework & The IASB Conceptual Framework; IAS 8 — Accounting Policies, Changes in Estimates and Errors',
                'U Moe Kyaw (Secretary, CGA)',
                140,
            ],
            [
                '2026-11-07', '202611',
                'IFRS For SME Part-1',
                'IFRS for SMEs — Part 1',
                'U Moe Kyaw (Secretary, CGA)',
                211,
            ],
            [
                '2026-12-13', '202612',
                'IFRS For SME Part-2 / ဘူမိစီးပွားရေးနှင့် မြန်မာအပေါ် သက်ရောက်မှု',
                'IFRS for SMEs — Part 2 / Geopolitics and Geoeconomics: Implications for Myanmar',
                'U Moe Kyaw (Secretary, CGA), Dr Maung Aung',
                196,
            ],
        ];

        foreach ($rows as [$date, $code, $tmy, $ten, $speaker, $attendees]) {
            Seminar::updateOrCreate(
                ['code' => $code],
                [
                    'event_date'       => $date,
                    'title_my'         => $tmy,
                    'title_en'         => $ten,
                    'speaker_my'       => $speaker,
                    'speaker_en'       => $speaker,
                    'format'           => 'Zoom',
                    'cpd_hours'        => 4,
                    'attendees'        => $attendees,
                    'is_published'     => true,
                    'registration_url' => null,
                ]
            );
        }
    }

    private function milestones(): void
    {
        $rows = [
            ['1954', 'အသင်း စတင်တည်ထောင်ခြင်း', 'Association founded', '၁၉၅၄ ခုနှစ်၊ ဇန်နဝါရီလ ၁၇ ရက်နေ့တွင် စတင်တည်ထောင်ခဲ့သည်။', 'Founded on 17 January 1954.'],
            ['2022', 'မှတ်ပုံတင်အမှတ် ရရှိခြင်း', 'Registration number issued', '၁/ပြည်တွင်း/၀၁၀၄ (၂၀၂၂)။', 'Registration No. 1/Paingtwin/0104 (2022).'],
            ['2024', 'မှတ်ပုံတင် ပြန်လည်ထုတ်ပေးခြင်း', 'Registration certificate reissued', '၂၀၂၄ ခုနှစ်၊ နို၀င်ဘာလ ၄ ရက်။', '4 November 2024.'],
            ['2026', 'CPD ဒစ်ဂျစ်တယ်စနစ် တိုးချဲ့ခြင်း', 'CPD digital platform expanded', 'အွန်လိုင်း မှတ်ပုံတင်ခြင်း၊ CPD လက်မှတ် ထုတ်ယူခြင်းနှင့် MMQR ဖြင့် ငွေပေးချေခြင်းတို့ကို စတင်ဆောင်ရွက်ခဲ့သည်။', 'Online registration, self-service CPD certificates, and MMQR payments introduced.'],
            ['2027', 'နှစ်ပေါင်း ၇၃ ပြည့်မြောက်ခြင်း', '73 years of service', '၂၀၂၇ ခုနှစ်၊ ဇန်နဝါရီလ ၁၇ ရက်နေ့တွင် ၇၃ နှစ် ပြည့်မြောက်မည်။', 'The association reaches 73 years on 17 January 2027.'],
        ];

        foreach ($rows as $i => [$year, $tmy, $ten, $dmy, $den]) {
            Milestone::updateOrCreate(
                ['year' => $year, 'title_my' => $tmy],
                [
                    'title_en'       => $ten,
                    'description_my' => $dmy,
                    'description_en' => $den,
                    'sort_order'     => $i + 1,
                ]
            );
        }
    }
}
