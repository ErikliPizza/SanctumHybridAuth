<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            ["plate_code" => "15", "name" => "BURDUR"],
            ["plate_code" => "26", "name" => "ESKİŞEHİR"],
            ["plate_code" => "18", "name" => "ÇANKIRI"],
            ["plate_code" => "80", "name" => "OSMANİYE"],
            ["plate_code" => "41", "name" => "KOCAELİ"],
            ["plate_code" => "27", "name" => "GAZİANTEP"],
            ["plate_code" => "31", "name" => "HATAY"],
            ["plate_code" => "38", "name" => "KAYSERİ"],
            ["plate_code" => "29", "name" => "GÜMÜŞHANE"],
            ["plate_code" => "54", "name" => "SAKARYA"],
            ["plate_code" => "16", "name" => "BURSA"],
            ["plate_code" => "69", "name" => "BAYBURT"],
            ["plate_code" => "17", "name" => "ÇANAKKALE"],
            ["plate_code" => "57", "name" => "SİNOP"],
            ["plate_code" => "74", "name" => "BARTIN"],
            ["plate_code" => "33", "name" => "MERSİN"],
            ["plate_code" => "51", "name" => "NİĞDE"],
            ["plate_code" => "42", "name" => "KONYA"],
            ["plate_code" => "60", "name" => "TOKAT"],
            ["plate_code" => "2", "name" => "ADIYAMAN"],
            ["plate_code" => "6", "name" => "ANKARA"],
            ["plate_code" => "66", "name" => "YOZGAT"],
            ["plate_code" => "52", "name" => "ORDU"],
            ["plate_code" => "53", "name" => "RİZE"],
            ["plate_code" => "1", "name" => "ADANA"],
            ["plate_code" => "40", "name" => "KIRŞEHİR"],
            ["plate_code" => "76", "name" => "IĞDIR"],
            ["plate_code" => "45", "name" => "MANİSA"],
            ["plate_code" => "21", "name" => "DİYARBAKIR"],
            ["plate_code" => "64", "name" => "UŞAK"],
            ["plate_code" => "5", "name" => "AMASYA"],
            ["plate_code" => "24", "name" => "ERZİNCAN"],
            ["plate_code" => "32", "name" => "ISPARTA"],
            ["plate_code" => "23", "name" => "ELAZIĞ"],
            ["plate_code" => "78", "name" => "KARABÜK"],
            ["plate_code" => "30", "name" => "HAKKARİ"],
            ["plate_code" => "36", "name" => "KARS"],
            ["plate_code" => "67", "name" => "ZONGULDAK"],
            ["plate_code" => "68", "name" => "AKSARAY"],
            ["plate_code" => "44", "name" => "MALATYA"],
            ["plate_code" => "10", "name" => "BALIKESİR"],
            ["plate_code" => "20", "name" => "DENİZLİ"],
            ["plate_code" => "49", "name" => "MUŞ"],
            ["plate_code" => "73", "name" => "ŞIRNAK"],
            ["plate_code" => "48", "name" => "MUĞLA"],
            ["plate_code" => "59", "name" => "TEKİRDAĞ"],
            ["plate_code" => "39", "name" => "KIRKLARELİ"],
            ["plate_code" => "56", "name" => "SİİRT"],
            ["plate_code" => "28", "name" => "GİRESUN"],
            ["plate_code" => "63", "name" => "ŞANLIURFA"],
            ["plate_code" => "9", "name" => "AYDIN"],
            ["plate_code" => "72", "name" => "BATMAN"],
            ["plate_code" => "13", "name" => "BİTLİS"],
            ["plate_code" => "3", "name" => "AFYONKARAHİSAR"],
            ["plate_code" => "8", "name" => "ARTVİN"],
            ["plate_code" => "4", "name" => "AĞRI"],
            ["plate_code" => "77", "name" => "YALOVA"],
            ["plate_code" => "50", "name" => "NEVŞEHİR"],
            ["plate_code" => "61", "name" => "TRABZON"],
            ["plate_code" => "58", "name" => "SİVAS"],
            ["plate_code" => "7", "name" => "ANTALYA"],
            ["plate_code" => "37", "name" => "KASTAMONU"],
            ["plate_code" => "47", "name" => "MARDİN"],
            ["plate_code" => "46", "name" => "KAHRAMANMARAŞ"],
            ["plate_code" => "25", "name" => "ERZURUM"],
            ["plate_code" => "75", "name" => "ARDAHAN"],
            ["plate_code" => "81", "name" => "DÜZCE"],
            ["plate_code" => "55", "name" => "SAMSUN"],
            ["plate_code" => "19", "name" => "ÇORUM"],
            ["plate_code" => "65", "name" => "VAN"],
            ["plate_code" => "14", "name" => "BOLU"],
            ["plate_code" => "43", "name" => "KÜTAHYA"],
            ["plate_code" => "11", "name" => "BİLECİK"],
            ["plate_code" => "34", "name" => "İSTANBUL"],
            ["plate_code" => "79", "name" => "KİLİS"],
            ["plate_code" => "62", "name" => "TUNCELİ"],
            ["plate_code" => "12", "name" => "BİNGÖL"],
            ["plate_code" => "22", "name" => "EDİRNE"],
            ["plate_code" => "71", "name" => "KIRIKKALE"],
            ["plate_code" => "70", "name" => "KARAMAN"],
            ["plate_code" => "35", "name" => "İZMİR"]
        ];
        DB::table('cities')->insert($cities);

        $this->command->info('Cities created');
    }
}
