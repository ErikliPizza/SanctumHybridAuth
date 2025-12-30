<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            'Satış', 'Finans', 'Muhasebe', 'Yönetim', 'İK', 'Pazarlama', 'Hukuk', 'Bilgi Teknolojileri',
            'Ar-Ge', 'Üretim', 'Lojistik', 'Müşteri Hizmetleri', 'Satın Alma', 'Kalite Kontrol', 'Eğitim',
            'İş Geliştirme', 'Planlama', 'Strateji', 'Operasyon', 'Halkla İlişkiler', 'Reklam', 'Tedarik Zinciri',
            'Servis', 'Destek', 'Danışmanlık', 'Saha Operasyon', 'Veri Analizi', 'Proje Yönetimi', 'Kurumsal İletişim',
            'Risk Yönetimi', 'Uyum', 'Güvenlik', 'Sağlık', 'Çevre', 'Enerji', 'İnovasyon', 'Sosyal Sorumluluk',
            'Mali İşler', 'Kurumsal Planlama', 'Yatırım', 'Vergi', 'Araştırma', 'Dış İlişkiler', 'Medya', 'Satış Destek',
            'CRM', 'E-Ticaret', 'Eğlence', 'Turizm', 'Liderlik', 'İletişim', 'Kariyer', 'İnovasyon Yönetimi',
            'Topluluk Yönetimi', 'Bilgi Güvenliği', 'Dijital Pazarlama', 'Performans', 'İç Denetim', 'Satış Operasyon',
            'Operasyon Yönetimi', 'Teknik Destek', 'Müşteri Deneyimi', 'Ürün Yönetimi', 'Marka Yönetimi', 'Sponsorluk',
            'Etkinlik', 'Tasarım', 'UX/UI', 'Mobil Geliştirme', 'Web Geliştirme', 'Veri Bilimi', 'Makine Öğrenimi',
            'Yapay Zeka', 'Robotik', 'Kalibrasyon', 'Test', 'Bakım', 'Liderlik Geliştirme', 'Mentorluk', 'Siber Güvenlik',
            'İş Zekası', 'Hedef Yönetimi', 'Süreç İyileştirme', 'Yasal İşler', 'Patent', 'Lojistik Planlama', 'Dağıtım',
            'Satış Analizi', 'Bütçe', 'Maliyet Kontrol', 'Tedarik Yönetimi', 'Operasyon Planlama', 'Proje Analizi',
            'Kampanya Yönetimi', 'İnovasyon Projeleri', 'Verimlilik', 'Kalite Yönetimi'
        ];

        foreach ($departments as $name) {
            Department::create(['name' => $name]);
        }
    }
}
