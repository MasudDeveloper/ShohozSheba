<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\SystemNotice;
use App\Models\WalletLedger;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Super Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@shohozsheba.com'],
            [
                'name' => 'Super Admin',
                'shop_name' => 'Shohoz Sheba Headquarter',
                'phone' => '01700000000',
                'role' => 'superadmin',
                'tier' => 'vip',
                'balance' => 50000.00,
                'status' => 'active',
                'password' => Hash::make('admin123'),
            ]
        );

        // 2. Create Shopkeeper (Rakib Bhai Demo)
        $shopkeeper = User::updateOrCreate(
            ['email' => 'md.rakib.bms.2003@gmail.com'],
            [
                'name' => 'Md. Rakib',
                'shop_name' => 'Rakib Digital Seba Point',
                'phone' => '01351283384',
                'role' => 'shopkeeper',
                'tier' => 'vip',
                'balance' => 35.00,
                'status' => 'active',
                'password' => Hash::make('986776'),
            ]
        );

        // Initial Ledger Entry
        WalletLedger::create([
            'user_id' => $shopkeeper->id,
            'type' => 'credit',
            'amount' => 35.00,
            'before_balance' => 0.00,
            'after_balance' => 35.00,
            'reference_type' => 'initial_seed',
            'description' => 'প্রারম্ভিক অ্যাকাউন্ট ব্যালেন্স',
        ]);

        // 3. System Notice
        SystemNotice::create([
            'title' => 'সার্ভার নোটিশ',
            'message' => 'সহজ সেবা প্ল্যাটফর্মে আপনাকে স্বাগতম! আমাদের সকল সার্ভার সক্রিয় এবং নিরবচ্ছিন্ন রয়েছে। জরুরি প্রয়োজনে আমাদের টেলিগ্রাম ও হোয়াটসঅ্যাপে যোগাযোগ করুন।',
            'type' => 'marquee',
            'is_active' => true,
        ]);

        // 4. Categories & Services Data
        $categories = [
            [
                'name' => 'ফোন টু NID ও সার্ভার কপি',
                'slug' => 'phone-to-nid',
                'icon' => 'phone',
                'badge_text' => '2টি',
                'badge_color' => 'blue',
                'services' => [
                    [
                        'name' => 'Number to NID',
                        'slug' => 'phone_nid',
                        'type' => 'manual',
                        'regular_price' => 120.00,
                        'vip_price' => 100.00,
                        'input_fields' => [
                            ['name' => 'phone', 'label' => 'ফোন নাম্বার দিন', 'type' => 'text', 'placeholder' => '01XXXXXXXXX', 'required' => true],
                            ['name' => 'attachment', 'label' => 'ডকুমেন্ট আপলোড (ঐচ্ছিক)', 'type' => 'file', 'required' => false],
                        ],
                    ],
                    [
                        'name' => 'ফোন নাম্বার টু সার্ভার কপি',
                        'slug' => 'phone_sv',
                        'type' => 'manual',
                        'regular_price' => 150.00,
                        'vip_price' => 120.00,
                        'input_fields' => [
                            ['name' => 'phone', 'label' => 'ফোন নাম্বার দিন', 'type' => 'text', 'placeholder' => '01XXXXXXXXX', 'required' => true],
                        ],
                    ],
                    [
                        'name' => 'রবি/এয়ারটেল নাম্বার টু সার্ভার কপি',
                        'slug' => 'robi_airtel_server',
                        'type' => 'manual',
                        'regular_price' => 130.00,
                        'vip_price' => 110.00,
                        'input_fields' => [
                            ['name' => 'phone', 'label' => 'রবি বা এয়ারটেল নাম্বার', 'type' => 'text', 'placeholder' => '018/016XXXXXXXX', 'required' => true],
                        ],
                    ],
                    [
                        'name' => 'বাংলালিংক/গ্রামীণ নাম্বার টু সার্ভার কপি',
                        'slug' => 'bl_gp_server',
                        'type' => 'manual',
                        'regular_price' => 140.00,
                        'vip_price' => 115.00,
                        'input_fields' => [
                            ['name' => 'phone', 'label' => 'বাংলালিংক বা গ্রামীণফোন নাম্বার', 'type' => 'text', 'placeholder' => '019/017XXXXXXXX', 'required' => true],
                        ],
                    ],
                    [
                        'name' => 'আন অফিসিয়াল সার্ভারকপি',
                        'slug' => 'unofficial_server_copy',
                        'type' => 'manual',
                        'regular_price' => 80.00,
                        'vip_price' => 60.00,
                        'input_fields' => [
                            ['name' => 'nid_or_form', 'label' => 'NID নম্বর অথবা ফরম নম্বর', 'type' => 'text', 'required' => true],
                            ['name' => 'dob', 'label' => 'জন্ম তারিখ (YYYY-MM-DD)', 'type' => 'date', 'required' => true],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'NID ও সাইন কপি সার্ভিস',
                'slug' => 'nid-and-sign',
                'icon' => 'id-card',
                'badge_text' => '4টি',
                'badge_color' => 'indigo',
                'services' => [
                    [
                        'name' => '১০/১৩/১৭ দিয়ে NID অটো',
                        'slug' => '10_13_17_diye_nid',
                        'type' => 'manual',
                        'regular_price' => 70.00,
                        'vip_price' => 50.00,
                        'input_fields' => [
                            ['name' => 'nid_number', 'label' => '১০, ১৩ অথবা ১৭ সংখ্যার NID', 'type' => 'text', 'required' => true],
                            ['name' => 'dob', 'label' => 'জন্ম তারিখ', 'type' => 'date', 'required' => true],
                        ],
                    ],
                    [
                        'name' => '১৩ সংখ্যা/ফরম/জন্মনিবন্ধন দিয়ে NID',
                        'slug' => 'form_birth_diye_nid',
                        'type' => 'manual',
                        'regular_price' => 90.00,
                        'vip_price' => 75.00,
                        'input_fields' => [
                            ['name' => 'identifier', 'label' => 'ফরম নং অথবা জন্মনিবন্ধন নম্বর', 'type' => 'text', 'required' => true],
                            ['name' => 'dob', 'label' => 'জন্ম তারিখ', 'type' => 'date', 'required' => true],
                        ],
                    ],
                    [
                        'name' => 'সকল নং দিয়ে সাইন কপি',
                        'slug' => 'all_diye_sign',
                        'type' => 'manual',
                        'regular_price' => 100.00,
                        'vip_price' => 80.00,
                        'input_fields' => [
                            ['name' => 'number_input', 'label' => 'NID / স্লিপ / ফরম নম্বর', 'type' => 'text', 'required' => true],
                        ],
                    ],
                    [
                        'name' => 'NID দিয়ে তোলা সকল নাম্বার',
                        'slug' => 'nid_to_all_numbers',
                        'type' => 'manual',
                        'regular_price' => 150.00,
                        'vip_price' => 120.00,
                        'input_fields' => [
                            ['name' => 'nid_no', 'label' => 'NID নম্বর', 'type' => 'text', 'required' => true],
                            ['name' => 'dob', 'label' => 'জন্ম তারিখ', 'type' => 'date', 'required' => true],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'বায়োমেট্রিক / সিমের মালিকানা যাচাই',
                'slug' => 'biometric-verification',
                'icon' => 'fingerprint',
                'badge_text' => '4টি',
                'badge_color' => 'emerald',
                'services' => [
                    [
                        'name' => 'গ্রামীণফোন বায়োমেট্রিক',
                        'slug' => 'gp_bio',
                        'type' => 'manual',
                        'regular_price' => 110.00,
                        'vip_price' => 90.00,
                        'input_fields' => [
                            ['name' => 'phone', 'label' => 'গ্রামীণফোন মোবাইল নম্বর', 'type' => 'text', 'placeholder' => '017XXXXXXXX', 'required' => true],
                        ],
                    ],
                    [
                        'name' => 'বাংলালিংক বায়োমেট্রিক',
                        'slug' => 'bl_bio',
                        'type' => 'manual',
                        'regular_price' => 110.00,
                        'vip_price' => 90.00,
                        'input_fields' => [
                            ['name' => 'phone', 'label' => 'বাংলালিংক মোবাইল নম্বর', 'type' => 'text', 'placeholder' => '019XXXXXXXX', 'required' => true],
                        ],
                    ],
                    [
                        'name' => 'রবি/এয়ারটেল বায়োমেট্রিক',
                        'slug' => 'robi_airtel_bio',
                        'type' => 'manual',
                        'regular_price' => 110.00,
                        'vip_price' => 90.00,
                        'input_fields' => [
                            ['name' => 'phone', 'label' => 'রবি অথবা এয়ারটেল নম্বর', 'type' => 'text', 'placeholder' => '018/016XXXXXXXX', 'required' => true],
                        ],
                    ],
                    [
                        'name' => 'টেলিটক বায়োমেট্রিক',
                        'slug' => 'teletalk_bio',
                        'type' => 'manual',
                        'regular_price' => 130.00,
                        'vip_price' => 100.00,
                        'input_fields' => [
                            ['name' => 'phone', 'label' => 'টেলিটক মোবাইল নম্বর', 'type' => 'text', 'placeholder' => '015XXXXXXXX', 'required' => true],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'লোকেশন ট্র্যাকিং সার্ভিস',
                'slug' => 'location-tracking',
                'icon' => 'map-pin',
                'badge_text' => '6টি',
                'badge_color' => 'amber',
                'services' => [
                    [
                        'name' => 'সিম অন রেডিও লোকেশন (LRL)',
                        'slug' => 'sim_on_radio_location',
                        'type' => 'manual',
                        'regular_price' => 300.00,
                        'vip_price' => 250.00,
                        'input_fields' => [
                            ['name' => 'phone', 'label' => 'চালু সিমের নম্বর', 'type' => 'text', 'required' => true],
                        ],
                    ],
                    [
                        'name' => 'সিম অফ লাস্ট টাওয়ার লোকেশন (LCL)',
                        'slug' => 'sim_off_last_location',
                        'type' => 'manual',
                        'regular_price' => 280.00,
                        'vip_price' => 230.00,
                        'input_fields' => [
                            ['name' => 'phone', 'label' => 'বন্ধ সিমের নম্বর', 'type' => 'text', 'required' => true],
                        ],
                    ],
                    [
                        'name' => 'সিম অন PIN POINT লোকেশন',
                        'slug' => 'sim_on_pinpoint',
                        'type' => 'manual',
                        'regular_price' => 350.00,
                        'vip_price' => 300.00,
                        'input_fields' => [
                            ['name' => 'phone', 'label' => 'সিম নম্বর', 'type' => 'text', 'required' => true],
                        ],
                    ],
                    [
                        'name' => 'CID লোকেশন সিম অন',
                        'slug' => 'cid_sim_on',
                        'type' => 'manual',
                        'regular_price' => 400.00,
                        'vip_price' => 350.00,
                        'input_fields' => [
                            ['name' => 'phone', 'label' => 'মোবাইল নম্বর', 'type' => 'text', 'required' => true],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'IMEI ও ডিভাইস ট্র্যাকিং',
                'slug' => 'imei-tracking',
                'icon' => 'smartphone',
                'badge_text' => '4টি',
                'badge_color' => 'purple',
                'services' => [
                    [
                        'name' => 'মোবাইল নাম্বার দিয়ে ফোনের IMEI বের করুন',
                        'slug' => 'phone_to_imei',
                        'type' => 'manual',
                        'regular_price' => 150.00,
                        'vip_price' => 120.00,
                        'input_fields' => [
                            ['name' => 'phone', 'label' => 'মোবাইল নম্বর', 'type' => 'text', 'required' => true],
                        ],
                    ],
                    [
                        'name' => 'IMEI দিয়ে ফোনের একটিভ নাম্বার বের করুন',
                        'slug' => 'imei_to_active_number',
                        'type' => 'manual',
                        'regular_price' => 200.00,
                        'vip_price' => 160.00,
                        'input_fields' => [
                            ['name' => 'imei', 'label' => '১৫ সংখ্যার IMEI নম্বর', 'type' => 'text', 'required' => true],
                        ],
                    ],
                    [
                        'name' => 'IMEI প্যাকেজ (এক্টিভ নম্বর + বায়োমেট্রিক + লোকেশন)',
                        'slug' => 'imei_full_package',
                        'type' => 'manual',
                        'regular_price' => 500.00,
                        'vip_price' => 420.00,
                        'input_fields' => [
                            ['name' => 'imei', 'label' => 'IMEI নম্বর', 'type' => 'text', 'required' => true],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'অটোমেটেড সনদ ও কার্ড মেকার',
                'slug' => 'auto-makers',
                'icon' => 'award',
                'badge_text' => 'ইনস্ট্যান্ট',
                'badge_color' => 'rose',
                'services' => [
                    [
                        'name' => 'NID কার্ড মেকার',
                        'slug' => 'nid_card_maker',
                        'type' => 'auto',
                        'regular_price' => 10.00,
                        'vip_price' => 5.00,
                        'route_name' => 'maker.nid',
                    ],
                    [
                        'name' => 'স্মার্ট কার্ড মেকার',
                        'slug' => 'smart_card_maker',
                        'type' => 'auto',
                        'regular_price' => 15.00,
                        'vip_price' => 10.00,
                        'route_name' => 'maker.smart_card',
                    ],
                    [
                        'name' => 'ডিজিটাল জন্ম নিবন্ধন V1',
                        'slug' => 'birth_reg_v1',
                        'type' => 'auto',
                        'regular_price' => 10.00,
                        'vip_price' => 5.00,
                        'route_name' => 'maker.birth_v1',
                    ],
                    [
                        'name' => 'ডিজিটাল জন্ম নিবন্ধন V2',
                        'slug' => 'birth_reg_v2',
                        'type' => 'auto',
                        'regular_price' => 15.00,
                        'vip_price' => 10.00,
                        'route_name' => 'maker.birth_v2',
                    ],
                    [
                        'name' => 'একাডেমিক মার্কশিট জেনারেটর',
                        'slug' => 'marksheet_maker',
                        'type' => 'auto',
                        'regular_price' => 20.00,
                        'vip_price' => 15.00,
                        'route_name' => 'maker.marksheet',
                    ],
                    [
                        'name' => 'SSC / HSC সার্টিফিকেট মেকার',
                        'slug' => 'board_certificate',
                        'type' => 'auto',
                        'regular_price' => 25.00,
                        'vip_price' => 20.00,
                        'route_name' => 'maker.certificate',
                    ],
                    [
                        'name' => 'ই-টিন (e-TIN) সার্টিফিকেট',
                        'slug' => 'tin_certificate',
                        'type' => 'auto',
                        'regular_price' => 15.00,
                        'vip_price' => 10.00,
                        'route_name' => 'maker.tin',
                    ],
                    [
                        'name' => 'ট্রেড লাইসেন্স মেকার (DNCC / DSCC / পৌরসভা)',
                        'slug' => 'trade_license',
                        'type' => 'auto',
                        'regular_price' => 25.00,
                        'vip_price' => 20.00,
                        'route_name' => 'maker.trade',
                    ],
                    [
                        'name' => 'সুরক্ষা ভ্যাকসিন সার্টিফিকেট',
                        'slug' => 'vaccine_card',
                        'type' => 'auto',
                        'regular_price' => 15.00,
                        'vip_price' => 10.00,
                        'route_name' => 'maker.vaccine',
                    ],
                    [
                        'name' => 'সুবর্ণ নাগরিক প্রতিবন্ধী কার্ড',
                        'slug' => 'disability_card',
                        'type' => 'auto',
                        'regular_price' => 20.00,
                        'vip_price' => 15.00,
                        'route_name' => 'maker.disability',
                    ],
                ],
            ],
            [
                'name' => 'ফ্রি সার্ভিস ও টুলস',
                'slug' => 'free-tools',
                'icon' => 'sparkles',
                'badge_text' => 'ফ্রি',
                'badge_color' => 'green',
                'services' => [
                    [
                        'name' => 'Bangla Digital Signature Maker',
                        'slug' => 'sign_maker',
                        'type' => 'auto',
                        'regular_price' => 0.00,
                        'vip_price' => 0.00,
                        'route_name' => 'maker.signature',
                    ],
                    [
                        'name' => 'বাংলালিংক সিম যাচাই ফ্রি',
                        'slug' => 'bl_verify_free',
                        'type' => 'auto',
                        'regular_price' => 0.00,
                        'vip_price' => 0.00,
                        'route_name' => 'maker.bl_verify',
                    ],
                ],
            ],
        ];

        foreach ($categories as $index => $catData) {
            $services = $catData['services'] ?? [];
            unset($catData['services']);
            $catData['order_position'] = $index + 1;

            $category = ServiceCategory::updateOrCreate(
                ['slug' => $catData['slug']],
                $catData
            );

            foreach ($services as $sIndex => $sData) {
                $sData['order_position'] = $sIndex + 1;
                $sData['category_id'] = $category->id;
                Service::updateOrCreate(
                    ['slug' => $sData['slug']],
                    $sData
                );
            }
        }
    }
}
