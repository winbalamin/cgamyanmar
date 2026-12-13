<?php

namespace Database\Seeders;

use App\Models\AnnualReport;
use App\Models\Page;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Public content transcribed from the 2026 annual report
 * ("CGA-Updated Draft Annual report-2026", presented 17 January 2027):
 * the association's history and objectives, key achievements, governance,
 * plans for 2027, the annual report download and the year's announcements.
 *
 * Run after CgaSeeder. Safe to re-run: every row is matched on a natural key.
 */
class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $this->pages();
        $this->annualReport();
        $this->posts();
    }

    private function settings(): void
    {
        Setting::put('about_body_my', implode("\n\n", [
            'ဝါဏိဇ္ဇဘွဲ့ရများအသင်း (မြန်မာ) ကို ၁၉၅၄ ခုနှစ်၊ ဇန်နဝါရီလ ၁၇ ရက်နေ့တွင် စတင်တည်ထောင်ခဲ့ပါသည်။ ၂၀၂၇ ခုနှစ်၊ ဇန်နဝါရီလ ၁၇ ရက်နေ့တွင် အသင်းကြီး၏ သက်တမ်းမှာ ၇၃ နှစ် ပြည့်မြောက်မည် ဖြစ်ပါသည်။',
            '၇၃ နှစ်တာကာလသည် အချိန်ကာလတစ်ခုကို ဖြတ်သန်းခဲ့ခြင်းမျှသာမဟုတ်ဘဲ မျိုးဆက်အဆက်ဆက်၏ ကြိုးပမ်းအားထုတ်မှု၊ ပညာရပ်ဆိုင်ရာ အတွေ့အကြုံများ၊ အပြန်အလှန် ကူညီဖေးမမှုများနှင့် စည်းလုံးညီညွတ်မှုတို့ဖြင့် တည်ဆောက်လာခဲ့သည့် ဂုဏ်ယူဖွယ် သမိုင်းမှတ်တိုင်တစ်ခု လည်း ဖြစ်ပါသည်။',
            'အသင်းကြီး၏ အဓိကရည်ရွယ်ချက်များမှာ ဝါဏိဇ္ဇဘာသာရပ်ဆိုင်ရာ ပညာဗဟုသုတများ ပြန့်ပွားတိုးတက်စေရန်၊ ဝါဏိဇ္ဇဘွဲ့ရ အသင်းသားများအချင်းချင်း စည်းလုံးညီညွတ်မှု ပိုမိုခိုင်မာစေရန်၊ ပညာရပ်ဆိုင်ရာ အတွေ့အကြုံများ အပြန်အလှန် ဖလှယ်နိုင်ရန်နှင့် လူမှုကူညီရေးလုပ်ငန်းများတွင် အပြန်အလှန် ပူးပေါင်းဆောင်ရွက်နိုင်ရန် တို့ ဖြစ်ပါသည်။',
            '၂၀၂၆ ခုနှစ်အတွင်း စာရင်းကိုင်နှင့် စာရင်းစစ်ပညာရပ်များသာမက စီးပွားရေးမဟာဗျူဟာ၊ မက်ခရိုစီးပွားရေး၊ ကုမ္ပဏီဥပဒေ၊ ငွေကြေးခဝါချမှုနှင့် အကြမ်းဖက်မှုကို ငွေကြေးထောက်ပံ့မှုတိုက်ဖျက်ရေးဆိုင်ရာ ဥပဒေ၊ စည်းမျဉ်းစည်းကမ်းများနှင့် နိုင်ငံတကာဘဏ္ဍာရေးအစီရင်ခံမှုစံနှုန်းများ (IFRS) ကို လွှမ်းခြုံသည့် လစဉ်ဟောပြောပွဲများ၊ ဆွေးနွေးပွဲများနှင့် Online Webinar များကို စီစဉ်ကျင်းပခဲ့ပါသည်။',
            'ယနေ့ အသင်းကြီးသည် ဂုဏ်သိက္ခာရှိစွာ ဆက်လက်ရပ်တည်နိုင်ခြင်းမှာ အသင်းကို စတင်တည်ထောင်ခဲ့ကြသော ပုဂ္ဂိုလ်များ၊ ယခင်အမှုဆောင်အဖွဲ့များ၊ နာယကကြီးများနှင့် အသင်းဝင်အဆက်ဆက်တို့၏ စေတနာ၊ အနစ်နာခံမှုနှင့် ကြိုးပမ်းအားထုတ်မှုများကြောင့် ဖြစ်ပါသည်။',
        ]), 'home');

        Setting::put('about_body_en', implode("\n\n", [
            'The Commerce Graduates\' Association (Myanmar) was founded on 17 January 1954. On 17 January 2027 the association reaches 73 years of service.',
            'Those 73 years are more than the passage of time: they are a milestone built by generations of effort, professional experience, mutual help and unity.',
            'The association\'s main objectives are to spread knowledge of commerce, to strengthen unity among commerce graduates, to exchange professional experience, and to work together on social welfare.',
            'In 2026 the monthly talks, discussions and online webinars covered accounting and auditing, business strategy, macroeconomics, company law, anti-money laundering and counter-terrorism financing rules, and International Financial Reporting Standards (IFRS).',
            'The association stands today with distinction because of the dedication and effort of its founders, past executive committees, patrons and members across the generations.',
        ]), 'home');
    }

    private function pages(): void
    {
        $pages = [
            [
                'slug'     => 'about',
                'sort'     => 1,
                'title_my' => 'အသင်းအကြောင်း',
                'title_en' => 'About the association',
                'body_my'  => implode("\n\n", [
                    'ဝါဏိဇ္ဇဘွဲ့ရများအသင်း (မြန်မာ) ကို ၁၉၅၄ ခုနှစ်၊ ဇန်နဝါရီလ ၁၇ ရက်နေ့တွင် စတင်တည်ထောင်ခဲ့ပါသည်။ ၂၀၂၇ ခုနှစ်၊ ဇန်နဝါရီလ ၁၇ ရက်နေ့တွင် အသင်းကြီး၏ သက်တမ်းမှာ ၇၃ နှစ် ပြည့်မြောက်မည် ဖြစ်ပါသည်။',
                    '၇၃ နှစ်တာကာလသည် အချိန်ကာလတစ်ခုကို ဖြတ်သန်းခဲ့ခြင်းမျှသာမဟုတ်ဘဲ မျိုးဆက်အဆက်ဆက်၏ ကြိုးပမ်းအားထုတ်မှု၊ ပညာရပ်ဆိုင်ရာ အတွေ့အကြုံများ၊ အပြန်အလှန် ကူညီဖေးမမှုများနှင့် စည်းလုံးညီညွတ်မှုတို့ဖြင့် တည်ဆောက်လာခဲ့သည့် ဂုဏ်ယူဖွယ် သမိုင်းမှတ်တိုင်တစ်ခု လည်း ဖြစ်ပါသည်။',
                    'အသင်းကြီး၏ အဓိကရည်ရွယ်ချက်များမှာ ဝါဏိဇ္ဇဘာသာရပ်ဆိုင်ရာ ပညာဗဟုသုတများ ပြန့်ပွားတိုးတက်စေရန်၊ ဝါဏိဇ္ဇဘွဲ့ရ အသင်းသားများအချင်းချင်း စည်းလုံးညီညွတ်မှု ပိုမိုခိုင်မာစေရန်၊ ပညာရပ်ဆိုင်ရာ အတွေ့အကြုံများ အပြန်အလှန် ဖလှယ်နိုင်ရန်နှင့် လူမှုကူညီရေးလုပ်ငန်းများတွင် အပြန်အလှန် ပူးပေါင်းဆောင်ရွက်နိုင်ရန် တို့ ဖြစ်ပါသည်။',
                    '၂၀၂၆ ခုနှစ်အတွင်း အသင်းအနေဖြင့် အဖွဲ့အစည်း၏ အခြေခံအုတ်မြစ်ကို ပိုမိုခိုင်မာစေရန်၊ အသက်မွေးဝမ်းကျောင်းဆိုင်ရာ ဗဟုသုတနှင့် ကျွမ်းကျင်မှုများ တိုးတက်စေရန်၊ ဝါဏိဇ္ဇဘွဲ့ရများ၊ စာရင်းကိုင်များ၊ စာရင်းစစ်များနှင့် ဘဏ္ဍာရေးဆိုင်ရာ ကျွမ်းကျင်ပညာရှင်များအတွက် စဉ်ဆက်မပြတ် သင်ယူလေ့လာနိုင်ရေးနှင့် ပညာရှင်အချင်းချင်း ချိတ်ဆက်ပူးပေါင်းဆောင်ရွက်နိုင်ရေးတို့ကို ရည်ရွယ်၍ ကြိုးပမ်းဆောင်ရွက်ခဲ့ပါသည်။',
                    'ဤသမိုင်းကြောင်းတစ်လျှောက် ဂုဏ်သိက္ခာ၊ အစဉ်အလာနှင့် စည်းလုံးညီညွတ်မှုတို့ကို ထိန်းသိမ်းတည်ဆောက်ပေးခဲ့ကြသော အသင်းတည်ထောင်သူများ၊ နာယကကြီးများ၊ ယခင်အမှုဆောင်အဖွဲ့ဝင်များနှင့် အသင်းဝင်အဆက်ဆက်အားလုံးကို လေးစားဂုဏ်ယူစွာဖြင့် မှတ်တမ်းတင်ဂုဏ်ပြုအပ်ပါသည်။',
                ]),
                'body_en'  => implode("\n\n", [
                    'The Commerce Graduates\' Association (Myanmar) was founded on 17 January 1954. On 17 January 2027 the association reaches 73 years of service.',
                    'Those 73 years are more than the passage of time: they are a milestone built by generations of effort, professional experience, mutual help and unity.',
                    'The association\'s main objectives are to spread knowledge of commerce, to strengthen unity among commerce graduates, to exchange professional experience, and to work together on social welfare.',
                    'During 2026 the association worked to strengthen its organisational foundations, to develop members\' professional knowledge and skills, and to support lifelong learning and professional networking for commerce graduates, accountants, auditors and finance professionals.',
                    'The association records its respect and gratitude to its founders, patrons, past executive committees and every generation of members who have preserved its dignity, tradition and unity.',
                ]),
            ],
            [
                'slug'     => 'objectives',
                'sort'     => 2,
                'title_my' => 'ရည်ရွယ်ချက်များ',
                'title_en' => 'Objectives',
                'body_my'  => implode("\n", [
                    '၁။ ဝါဏိဇ္ဇဘာသာရပ်ဆိုင်ရာ ပညာဗဟုသုတများ ပြန့်ပွားတိုးတက်စေရန်။',
                    '၂။ ဝါဏိဇ္ဇဘွဲ့ရ အသင်းသားများအချင်းချင်း စည်းလုံးညီညွတ်မှု ပိုမိုခိုင်မာစေရန်။',
                    '၃။ ပညာရပ်ဆိုင်ရာ အတွေ့အကြုံများ အပြန်အလှန် ဖလှယ်နိုင်ရန်။',
                    '၄။ လူမှုကူညီရေးလုပ်ငန်းများတွင် အပြန်အလှန် ပူးပေါင်းဆောင်ရွက်နိုင်ရန်။',
                    '၅။ စဉ်ဆက်မပြတ် အသက်မွေးဝမ်းကျောင်းဆိုင်ရာ ဖွံ့ဖြိုးတိုးတက်မှု (CPD) ကို အားပေးရန်။',
                    '၆။ ပညာရှင်များအကြား ချိတ်ဆက်မှုနှင့် ပူးပေါင်းဆောင်ရွက်မှုကို မြှင့်တင်ရန်။',
                    '၇။ လက်ရှိစီးပွားရေးနှင့် ပညာရပ်ဆိုင်ရာ ပြောင်းလဲမှုများကို လေ့လာဆွေးနွေးရန်။',
                ]),
                'body_en'  => implode("\n", [
                    '1. To spread and advance knowledge of commerce.',
                    '2. To strengthen unity among commerce graduates.',
                    '3. To exchange professional experience.',
                    '4. To cooperate on social welfare work.',
                    '5. To encourage continuing professional development (CPD).',
                    '6. To promote networking and cooperation among professionals.',
                    '7. To study and discuss current economic and professional developments.',
                ]),
            ],
            [
                'slug'     => 'achievements',
                'sort'     => 3,
                'title_my' => 'အောင်မြင်မှုများ',
                'title_en' => 'Key achievements',
                'body_my'  => implode("\n\n", [
                    '(က) အသက်မွေးဝမ်းကျောင်းဆိုင်ရာ Online Webinar များကို စီစဉ်ကျင်းပခြင်းနှင့် အားပေးမြှင့်တင်ခြင်း။',
                    '(ခ) စီးပွားရေးမဟာဗျူဟာများ၊ စာရင်းကိုင်နှင့် စာရင်းစစ်လုပ်ငန်းဆိုင်ရာ ပညာရပ်များ၊ ကုန်သွယ်ရေးဆိုင်ရာ တိုးတက်ပြောင်းလဲမှုများ၊ မက်ခရိုစီးပွားရေးအခြေအနေများ၊ ကုမ္ပဏီဥပဒေနှင့် သက်ဆိုင်ရာ စည်းမျဉ်းစည်းကမ်းများ၊ ငွေကြေးခဝါချမှုနှင့် အကြမ်းဖက်မှုကို ငွေကြေးထောက်ပံ့မှုတိုက်ဖျက်ရေးဆိုင်ရာ လိုက်နာဆောင်ရွက်မှုများနှင့် နိုင်ငံတကာဘဏ္ဍာရေးအစီရင်ခံမှုစံနှုန်းများ (IFRS) စသည့် ပညာရပ်နယ်ပယ်များကို လွှမ်းခြုံသည့် လစဉ်ဟောပြောပွဲများ၊ ဆွေးနွေးပွဲများနှင့် သင်ယူလေ့လာရေးအစီအစဉ်များကို စီစဉ်ကျင်းပခြင်းဖြင့် အသင်းဝင်များနှင့် သက်ဆိုင်ရာပညာရှင်များ၏ ပညာရပ်ဆိုင်ရာ ဗဟုသုတနှင့် ကျွမ်းကျင်မှုများ တိုးတက်မြင့်မားစေရန် အခွင့်အလမ်းများ ပံ့ပိုးပေးခြင်း။',
                    '(ဂ) အသင်း၏ တာဝန်ရှိသူများ၊ အလုပ်အမှုဆောင်များနှင့် ဖိတ်ကြားထားသော ပညာရှင်များအား အသက်မွေးဝမ်းကျောင်းဆိုင်ရာ ဗဟုသုတဖလှယ်ရေး လှုပ်ရှားမှုများတွင် ပါဝင်မှု ရရှိခဲ့ခြင်း။',
                    '(ဃ) အသင်းဝင်များနှင့် စိတ်ဝင်စားသူများအကြား ပညာရှင်အချင်းချင်း အပြန်အလှန်ဆက်သွယ်မှုနှင့် ချိတ်ဆက်မှုများကို အားပေးမြှင့်တင်ခြင်း။',
                    '(င) Online မှတစ်ဆင့် သင်ယူလေ့လာခြင်းနှင့် ဆက်သွယ်ရေးလုပ်ငန်းများကို အထောက်အကူပြုရန် ဒစ်ဂျစ်တယ်နည်းပညာ Platform တစ်ခုဖြစ်သည့် cpd.meet4u.online မှတစ်ဆင့် အလွယ်တကူ မှတ်ပုံတင်နိုင်ခြင်း၊ တက်ရောက်ပြီးစီးသူများအနေဖြင့် မိမိတို့ရရှိသော CPD နာရီ အထောက်အထားလက်မှတ်များကို ကိုယ်တိုင် အချိန်မရွေး ထုတ်ယူနိုင်ခြင်းနှင့် CPD Webinar သင်တန်းကြေးများကို ဘဏ်ငွေလွှဲ၊ KBZPay တို့အပြင် ၂၀၂၆ ခုနှစ်မှစတင်၍ MMQR စနစ်ဖြင့်ပါ အဆင်ပြေလွယ်ကူစွာ ပေးသွင်းနိုင်ရန် ဆောင်ရွက်ခဲ့ခြင်း။',
                    'အခြားဆောင်ရွက်ခဲ့မှုများ — ပြည်ထောင်စုစာရင်းစစ်ချုပ်ရုံး နှစ် ၉၀ ပြည့် အထိမ်းအမှတ် ဂုဏ်ပြုမှတ်တမ်း ပေးပို့ခြင်း (၂၀၂၆ ခုနှစ်၊ အောက်တိုဘာလ ၁၀ ရက်) နှင့် စီးပွားရေးတက္ကသိုလ်ဘွဲ့ရများအသင်း (MIEGA) ဆရာကန်တော့ပွဲအတွက် ကျပ် (၁,၀၀၀,၀၀၀) ပါဝင်ပူဇော်ကန်တော့ခြင်း (၃၀.၁၁.၂၀၂၆)။',
                ]),
                'body_en'  => implode("\n\n", [
                    '(a) Organising and promoting professional online webinars.',
                    '(b) Running monthly talks, discussions and learning programmes across business strategy, accounting and auditing, trade developments, macroeconomics, company law and regulation, anti-money laundering and counter-terrorism financing compliance, and IFRS — giving members and professionals the chance to raise their knowledge and skills.',
                    '(c) Involving office-bearers, executive members and invited experts in professional knowledge-sharing activities.',
                    '(d) Encouraging networking and connection between members and interested professionals.',
                    '(e) Supporting online learning and communication through the cpd.meet4u.online platform: easy registration, self-service CPD hour certificates at any time, and — from 2026 — payment by bank transfer, KBZPay and MMQR.',
                    'Other activities — a congratulatory record sent to the Office of the Union Auditor General on its 90th anniversary (10 October 2026), and a MMK 1,000,000 contribution to the MIEGA teacher-honouring ceremony (30 November 2026).',
                ]),
            ],
            [
                'slug'     => 'governance',
                'sort'     => 4,
                'title_my' => 'အုပ်ချုပ်မှုနှင့် ဘဏ္ဍာရေး',
                'title_en' => 'Governance and finance',
                'body_my'  => implode("\n\n", [
                    'အစည်းအဝေးများ — ၂၀၂၆ ခုနှစ်အတွင်း အလုပ်အမှုဆောင်အဖွဲ့၏ လစဉ်ပုံမှန်အစည်းအဝေးများကို Zoom Application ဖြင့် (၁၂) ကြိမ် ကျင်းပပြုလုပ်ခဲ့ပါသည်။ နှစ်ပတ်လည် အထွေထွေအစည်းအဝေးကို ၂၀၂၆ ခုနှစ်၊ ဇန်နဝါရီလ (၃၀) ရက်နေ့တွင် ကျင်းပခဲ့ပါသည်။',
                    'အစီရင်ခံတင်ပြခြင်း — ပြည်ထောင်စုစာရင်းစစ်ချုပ်ရုံး၊ ပြည်ထောင်စုမှတ်ပုံတင်ရေးအဖွဲ့ (ပြည်ထဲရေးဝန်ကြီးဌာန) နှင့် ဗိုလ်တထောင်မြို့နယ် အထွေထွေအုပ်ချုပ်ရေးဦးစီးဌာနတို့သို့ (၃) လပတ် အစီရင်ခံစာများကို ဧပြီလ၊ ဇူလိုင်လနှင့် စက်တင်ဘာလ ၂၀၂၆ အတွင်း ပေးပို့တင်ပြခဲ့ပါသည်။',
                    'ဘဏ္ဍာရေးအခြေအနေ — လစဉ်ရငွေ/ပေးငွေ စာရင်းများကို ပြုစု၍ ဘဏ္ဍာရေးရှင်းတမ်းကို လစဉ် အလုပ်အမှုဆောင်အစည်းအဝေးသို့ တင်ပြ၍ အတည်ပြုချက် ရယူခဲ့ပါသည်။ နှစ်ချုပ်ဘဏ္ဍာရေးရှင်းတမ်းကို ပြင်ပစာရင်းစစ်မှ စစ်ဆေးပြီးဖြစ်ပါသည်။',
                    'ဘဏ္ဍာရေးနှင့် အရင်းအမြစ်စီမံခန့်ခွဲမှု — အသင်းဝင်ကြေး၊ ဆွေးနွေးပွဲများ၊ အသက်မွေးဝမ်းကျောင်းဆိုင်ရာ လှုပ်ရှားမှုများနှင့် စီမံခန့်ခွဲရေးလုပ်ငန်းများနှင့် သက်ဆိုင်သည့် ဘဏ္ဍာရေးအရင်းအမြစ်များနှင့် အသုံးစရိတ်များကို အသင်း၏ ဘဏ္ဍာရေးဆိုင်ရာ လုပ်ထုံးလုပ်နည်းများနှင့်အညီ ဆောင်ရွက်ခဲ့ပါသည်။',
                ]),
                'body_en'  => implode("\n\n", [
                    'Meetings — the executive committee held 12 regular monthly meetings on Zoom during 2026. The Annual General Meeting was held on 30 January 2026.',
                    'Reporting — quarterly reports were submitted to the Office of the Union Auditor General, the Union Registration Body (Ministry of Home Affairs) and the Botahtaung Township General Administration Department in April, July and September 2026.',
                    'Financial position — monthly income and expenditure accounts were prepared and the financial statements were presented to, and approved by, the monthly executive meetings. The year-end financial statements have been audited externally.',
                    'Financial and resource management — membership fees, seminar and professional activity income, administrative funds and expenditure were managed in line with the association\'s financial procedures.',
                ]),
            ],
            [
                'slug'     => 'future-plans',
                'sort'     => 5,
                'title_my' => 'ရှေ့လုပ်ငန်းစဉ်များ',
                'title_en' => 'Plans for 2027',
                'body_my'  => implode("\n", [
                    '၁။ ပုံမှန်လစဉ် အသက်မွေးဝမ်းကျောင်းဆိုင်ရာ ဆွေးနွေးပွဲများနှင့် Webinar များကို ဆက်လက်ကျင်းပရန်။',
                    '၂။ အသက်မွေးဝမ်းကျောင်းဆိုင်ရာ ပညာရေး၊ နည်းပညာပိုင်းဆိုင်ရာ အလုပ်ရုံဆွေးနွေးပွဲများနှင့် စွမ်းဆောင်ရည်မြှင့်တင်ရေး အစီအစဉ်များကို တိုးချဲ့ဆောင်ရွက်ရန်။',
                    '၃။ အသင်းဝင်ဖွံ့ဖြိုးတိုးတက်ရေး၊ ဆက်သွယ်ရေးနှင့် အသင်းဝင်များ၏ ပါဝင်ဆောင်ရွက်မှုကို ပိုမိုခိုင်မာစေရန်။',
                    '၄။ အုပ်ချုပ်မှု၊ စီမံခန့်ခွဲမှုနှင့် ဘဏ္ဍာရေးစီမံခန့်ခွဲမှုစနစ်များကို ပိုမိုကောင်းမွန်စေရန်။',
                    '၅။ သက်ဆိုင်ရာ အသက်မွေးဝမ်းကျောင်းဆိုင်ရာ အဖွဲ့အစည်းများနှင့် သက်ဆိုင်သူများနှင့် ဆက်ဆံရေးများ တည်ဆောက်ပြီး ပိုမိုခိုင်မာစေရန်။',
                    '၆။ လှုပ်ရှားမှုများ၏ မှတ်တမ်းတင်ခြင်း၊ စောင့်ကြည့်လေ့လာခြင်း၊ အကဲဖြတ်ခြင်းနှင့် အစီရင်ခံတင်ပြခြင်းတို့ကို ပိုမိုကောင်းမွန်စေရန်။',
                    '၇။ ပြည်တွင်းနှင့် နိုင်ငံတကာ အသက်မွေးဝမ်းကျောင်းဆိုင်ရာ ပူးပေါင်းဆောင်ရွက်မှု အခွင့်အလမ်းများကို ရှာဖွေဖော်ထုတ်ရန်။',
                    '၈။ စီးပွားရေးတက္ကသိုလ်မှ နောက်ဆုံးနှစ် B.Com, B.Act, B.BA မှ ပညာထူးချွန်သော ကျောင်းသူ/သားများအား ဆုချီးမြှင့်ရန်။',
                    '၉။ ထုတ်ဝေလေ့ရှိသော ဝါဏိဇ္ဇဘွဲ့ရများအသင်း (မြန်မာ) ၏ ပြက္ခဒိန်အား ဆက်လက်ထုတ်ဝေနိုင်ရန် ကြိုးပမ်းရန်။',
                    '၁၀။ သဘာဝဘေးအန္တရာယ်ကျရောက်ခဲ့သည့်နေရာများတွင် ကူညီလှူဒါန်းရန်။',
                    '၁၁။ အသင်းသူ/အသင်းသားများ ချစ်ကြည်ရင်းနှီးစွာ ပြည်တွင်း၊ ပြည်ပခရီးစဉ်သွားရောက်ရန်၊ နေပြည်တော်သို့ သွားရောက်လည်ပတ်ရန်၊ ပြည်ထောင်စုစာရင်းစစ်ချုပ်ရုံးသို့လည်း သွားရောက်တွေ့ဆုံနှုတ်ဆက်ရန် စီစဉ်ဆောင်ရွက်လျက်ရှိပါသည်။',
                    '၁၂။ အသင်းသူ/အသင်းသားများ၏ သာရေး၊ နာရေး၊ လူမှုရေးကိစ္စရပ်များအား တတ်အားသရွေ့ ကူညီဆောင်ရွက်ရန်။',
                    '၁၃။ မုံရွာ၊ မိတ္ထီလာ၊ ရန်ကုန် စီးပွားရေးတက္ကသိုလ် ကျောင်းသူ ကျောင်းသားများနှင့် တွေ့ဆုံ၍ ပညာရပ်ဆိုင်ရာ ဆွေးနွေးရန်၊ အတွေ့အကြုံများ ဖလှယ်ရန်၊ ပညာရပ်ဆိုင်ရာ တိုးတက်မှုများအတွက် ရှေ့ဆောင်လမ်းပြရန်။',
                ]),
                'body_en'  => implode("\n", [
                    '1. Continue the regular monthly professional talks and webinars.',
                    '2. Expand professional education, technical workshops and capacity-building programmes.',
                    '3. Strengthen membership development, communication and member participation.',
                    '4. Improve governance, administration and financial management systems.',
                    '5. Build and strengthen relationships with professional bodies and stakeholders.',
                    '6. Improve the recording, monitoring, evaluation and reporting of activities.',
                    '7. Seek domestic and international professional cooperation opportunities.',
                    '8. Award prizes to outstanding final-year B.Com, B.Act and B.BA students from the University of Economics.',
                    '9. Continue publishing the association\'s calendar.',
                    '10. Provide relief and donations in disaster-affected areas.',
                    '11. Arrange friendly domestic and overseas trips for members, including visits to Nay Pyi Taw and the Office of the Union Auditor General.',
                    '12. Help members with social, health and bereavement matters as far as possible.',
                    '13. Meet students of the Monywa, Meiktila and Yangon universities of economics to discuss professional matters, share experience and guide their professional development.',
                ]),
            ],
        ];

        foreach ($pages as $row) {
            Page::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'title_my'         => $row['title_my'],
                    'title_en'         => $row['title_en'],
                    'body_my'          => $row['body_my'],
                    'body_en'          => $row['body_en'],
                    'meta_description' => mb_substr(strip_tags($row['body_en']), 0, 160),
                    'is_published'     => true,
                    'sort_order'       => $row['sort'],
                ]
            );
        }
    }

    private function annualReport(): void
    {
        $file = 'reports/cga-annual-report-2026.pdf';
        $path = storage_path('app/public/' . $file);

        if (! file_exists($path)) {
            $file = 'reports/cga-annual-report-2026.docx';
        }

        AnnualReport::updateOrCreate(
            ['year' => 2026],
            [
                'title_my'     => '၂၀၂၆ ခုနှစ် အလုပ်အမှုဆောင်အဖွဲ့၏ နှစ်ပတ်လည်အစီရင်ခံစာ',
                'title_en'     => '2026 Annual Report of the Executive Committee',
                'summary_my'   => '၂၀၂၆ ခုနှစ်၊ ဇန်နဝါရီလ ၁ ရက်နေ့မှ ဒီဇင်ဘာလ ၃၁ ရက်နေ့အထိ အစီရင်ခံကာလအတွင်း အသင်း၏ အဖွဲ့အစည်းဖွံ့ဖြိုးတိုးတက်မှု၊ အုပ်ချုပ်မှုနှင့် လုပ်ငန်းလည်ပတ်မှုဆိုင်ရာ အစီအစဉ်များ၊ အသက်မွေးဝမ်းကျောင်းဆိုင်ရာ လှုပ်ရှားမှုများ၊ အောင်မြင်မှုများနှင့် အနာဂတ်ဖွံ့ဖြိုးတိုးတက်ရေး ဦးစားပေးလုပ်ငန်းများကို ခြုံငုံတင်ပြထားပါသည်။ ၂၀၂၇ ခုနှစ်၊ ဇန်နဝါရီလ ၁၇ ရက်နေ့တွင် တင်ပြခဲ့ပါသည်။',
                'summary_en'   => 'The executive committee\'s report for the period 1 January to 31 December 2026: organisational development, governance and operations, professional activities, achievements and the priorities for the year ahead. Presented on 17 January 2027.',
                'file_path'    => file_exists(storage_path('app/public/' . $file)) ? $file : null,
                'is_published' => true,
            ]
        );
    }

    private function posts(): void
    {
        $posts = [
            [
                'slug'  => '2026-annual-general-meeting',
                'date'  => '2026-01-30 09:00:00',
                'cat'   => 'announcement',
                'title_my' => '၂၀၂၆ ခုနှစ် နှစ်ပတ်လည် အထွေထွေအစည်းအဝေး ကျင်းပခဲ့ခြင်း',
                'title_en' => '2026 Annual General Meeting held',
                'excerpt_my' => '၂၀၂၆ ခုနှစ်၊ ဇန်နဝါရီလ ၃၀ ရက်နေ့တွင် နှစ်ပတ်လည် အထွေထွေအစည်းအဝေးကို ကျင်းပခဲ့ပါသည်။',
                'excerpt_en' => 'The Annual General Meeting was held on 30 January 2026.',
                'body_my' => '၂၀၂၆ ခုနှစ်၊ ဇန်နဝါရီလ ၃၀ ရက်နေ့တွင် နှစ်ပတ်လည် အထွေထွေအစည်းအဝေးကို ကျင်းပခဲ့ပါသည်။ အစည်းအဝေးတွင် ၂၀၂၅ ခုနှစ်၏ လုပ်ငန်းဆောင်ရွက်မှုများနှင့် ဘဏ္ဍာရေးရှင်းတမ်းများကို တင်ပြအတည်ပြုခဲ့ပြီး ၂၀၂၆ ခုနှစ်အတွက် လုပ်ငန်းစဉ်များကို ချမှတ်ခဲ့ပါသည်။',
                'body_en' => 'The Annual General Meeting was held on 30 January 2026. The meeting reviewed and approved the 2025 activities and financial statements and set the work programme for 2026.',
            ],
            [
                'slug'  => 'auditor-general-90th-anniversary',
                'date'  => '2026-10-10 09:00:00',
                'cat'   => 'achievement',
                'title_my' => 'ပြည်ထောင်စုစာရင်းစစ်ချုပ်ရုံး နှစ် ၉၀ ပြည့် ဂုဏ်ပြုမှတ်တမ်း ပေးပို့ခြင်း',
                'title_en' => 'Congratulatory record sent to the Office of the Union Auditor General on its 90th anniversary',
                'excerpt_my' => 'ပြည်ထောင်စုစာရင်းစစ်ချုပ်ရုံး၏ နှစ် (၉၀) ပြည့်မြောက်ခြင်း အထိမ်းအမှတ်အဖြစ် ဂုဏ်ပြုမှတ်တမ်တစ်စောင် ပြုစု၍ ပေးပို့ခဲ့ပါသည်။',
                'excerpt_en' => 'A congratulatory record was prepared and sent to mark the 90th anniversary of the Office of the Union Auditor General.',
                'body_my' => '၂၀၂၆ ခုနှစ်၊ အောက်တိုဘာလ ၁၀ ရက်နေ့ ရက်စွဲပါ အကြောင်းကြားစာအရ ပြည်ထောင်စုစာရင်းစစ်ချုပ်ရုံးမှ တောင်းခံလာမှုအပေါ် ဝါဏိဇ္ဇဘွဲ့ရများအသင်း (မြန်မာ) သည် ပြည်ထောင်စုစာရင်းစစ်ချုပ်ရုံး၏ နှစ် (၉၀) ပြည့်မြောက်ခြင်း အထိမ်းအမှတ်အဖြစ် ဂုဏ်ပြုမှတ်တမ်းတစ်စောင် ပြုစု၍ ပေးပို့ခဲ့ပါသည်။ မှတ်တမ်းတွင် နိုင်ငံတော်၏ ပြည်သူ့ဘဏ္ဍာငွေများ စနစ်တကျ စီမံခန့်ခွဲသုံးစွဲနိုင်ရေး၊ ဘဏ္ဍာရေးဆိုင်ရာ တာဝန်ယူမှု၊ တာဝန်ခံမှုနှင့် ပွင့်လင်းမြင်သာမှုတို့ မြှင့်တင်နိုင်ရေးအတွက် စာရင်းစစ်ဆေးရေးလုပ်ငန်းများကို အစဉ်တစိုက် ကြိုးပမ်းဆောင်ရွက်ခဲ့သည့် သမိုင်းဝင်အခန်းကဏ္ဍများကို လေးစားဂုဏ်ယူစွာ အသိအမှတ်ပြု ဖော်ပြခဲ့ပါသည်။',
                'body_en' => 'Following a request dated 10 October 2026, the Commerce Graduates\' Association (Myanmar) prepared and sent a congratulatory record marking the 90th anniversary of the Office of the Union Auditor General, recognising its historic role in the systematic management of public funds and in promoting financial accountability, responsibility and transparency.',
            ],
            [
                'slug'  => 'miega-donation-2026',
                'date'  => '2026-11-30 09:00:00',
                'cat'   => 'news',
                'title_my' => 'MIEGA ဆရာကန်တော့ပွဲအတွက် ကျပ် ၁,၀၀၀,၀၀၀ လှူဒါန်းခြင်း',
                'title_en' => 'MMK 1,000,000 donated to the MIEGA teacher-honouring ceremony',
                'excerpt_my' => '၃၀.၁၁.၂၀၂၆ ရက်နေ့တွင် စီးပွားရေးတက္ကသိုလ်ဘွဲ့ရများအသင်း (MIEGA) ၏ ပုလဲရတု ဆရာကန်တော့ပွဲအတွက် ကျပ် (၁,၀၀၀,၀၀၀) ပါဝင်ပူဇော်ကန်တော့ခဲ့ပါသည်။',
                'excerpt_en' => 'On 30 November 2026 the association contributed MMK 1,000,000 to the MIEGA teacher-honouring ceremony.',
                'body_my' => '၃၀.၁၁.၂၀၂၆ ရက်နေ့တွင် စီးပွားရေးတက္ကသိုလ်ဘွဲ့ရများအသင်း (MIEGA) ပုလဲရတု ဆရာကန်တော့ပွဲအတွက် ကျပ် (၁,၀၀၀,၀၀၀) ဆယ့်သိန်းကို ပါဝင်ပူဇော်ကန်တော့ခဲ့ပါသည်။',
                'body_en' => 'On 30 November 2026 the association contributed MMK 1,000,000 to the pearl-jubilee teacher-honouring ceremony of the Economics University Graduates\' Association (MIEGA).',
            ],
            [
                'slug'  => 'annual-report-2026-presented',
                'date'  => '2027-01-17 09:00:00',
                'cat'   => 'announcement',
                'title_my' => '၂၀၂၆ ခုနှစ် နှစ်ပတ်လည်အစီရင်ခံစာ တင်ပြခြင်း',
                'title_en' => '2026 annual report presented',
                'excerpt_my' => '၂၀၂၇ ခုနှစ်၊ ဇန်နဝါရီလ ၁၇ ရက်နေ့တွင် ၂၀၂၆ ခုနှစ် အလုပ်အမှုဆောင်အဖွဲ့၏ နှစ်ပတ်လည်အစီရင်ခံစာကို တင်ပြခဲ့ပါသည်။',
                'excerpt_en' => 'The executive committee\'s 2026 annual report was presented on 17 January 2027.',
                'body_my' => '၂၀၂၇ ခုနှစ်၊ ဇန်နဝါရီလ ၁၇ ရက်နေ့တွင် ၂၀၂၆ ခုနှစ် အလုပ်အမှုဆောင်အဖွဲ့၏ နှစ်ပတ်လည်အစီရင်ခံစာကို တင်ပြခဲ့ပါသည်။ အစီရင်ခံစာတွင် အဖွဲ့အစည်းဖွံ့ဖြိုးတိုးတက်မှု၊ အုပ်ချုပ်မှုနှင့် လုပ်ငန်းလည်ပတ်မှု၊ အသက်မွေးဝမ်းကျောင်းဆိုင်ရာ လှုပ်ရှားမှုများ၊ အောင်မြင်မှုများနှင့် ရှေ့လုပ်ငန်းစဉ်များကို ခြုံငုံဖော်ပြထားပါသည်။',
                'body_en' => 'On 17 January 2027 the executive committee presented its 2026 annual report, covering organisational development, governance and operations, professional activities, achievements and the plans for the year ahead.',
            ],
            [
                'slug'  => 'nine-cpd-seminars-2026',
                'date'  => '2026-12-13 09:00:00',
                'cat'   => 'news',
                'title_my' => '၂၀၂၆ ခုနှစ် လစဉ်ဆွေးနွေးပွဲ (၉) ကြိမ် အောင်မြင်စွာ ကျင်းပပြီးစီး',
                'title_en' => 'Nine monthly CPD seminars held in 2026',
                'excerpt_my' => '၂၀၂၆ ခုနှစ်အတွင်း Zoom မှတစ်ဆင့် လစဉ်ဆွေးနွေးပွဲနှင့် Webinar (၉) ကြိမ်ကို ကျင်းပခဲ့ပြီး အသင်းဝင်များနှင့် ပညာရှင်များ စုစုပေါင်း တက်ရောက်မှု မြင့်မားခဲ့ပါသည်။',
                'excerpt_en' => 'Nine monthly talks and webinars were held online in 2026, with strong attendance from members and professionals.',
                'body_my' => '၂၀၂၆ ခုနှစ်အတွင်း Zoom Application မှတစ်ဆင့် လစဉ်ဆွေးနွေးပွဲနှင့် Webinar (၉) ကြိမ်ကို ကျင်းပခဲ့ပါသည်။ ခေါင်းစဉ်များတွင် စီးပွားရေးမဟာဗျူဟာနှင့် စာရင်းစစ်မူဘောင်များ၊ ငွေကြေးခဝါချမှုတိုက်ဖျက်ရေး၊ ကုမ္ပဏီဥပဒေ၊ လက်ရှိကုန်သွယ်ရေးအခြေအနေ၊ IFRS 9၊ မက်ခရိုစီးပွားရေး စိန်ခေါ်မှုများ၊ IASB မူဘောင်နှင့် IAS 8၊ IFRS for SMEs အပိုင်း ၁ နှင့် ၂၊ ဘူမိစီးပွားရေးဆိုင်ရာ ခေါင်းစဉ်များ ပါဝင်ပါသည်။',
                'body_en' => 'Nine monthly talks and webinars were held on Zoom in 2026, covering business strategy and auditing frameworks, anti-money laundering, company law, the current trade situation, IFRS 9, macroeconomic challenges, the IASB framework and IAS 8, IFRS for SMEs (parts 1 and 2), and geopolitics and geoeconomics.',
            ],
        ];

        foreach ($posts as $row) {
            Post::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'title_my'     => $row['title_my'],
                    'title_en'     => $row['title_en'],
                    'excerpt_my'   => $row['excerpt_my'],
                    'excerpt_en'   => $row['excerpt_en'],
                    'body_my'      => $row['body_my'],
                    'body_en'      => $row['body_en'],
                    'category'     => $row['cat'],
                    'published_at' => $row['date'],
                    'is_published' => true,
                ]
            );
        }
    }
}
