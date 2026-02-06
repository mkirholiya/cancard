<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            1 => [ // Canada (ISO: CA)
                ['Alberta', 'CA-AB'],
                ['British Columbia', 'CA-BC'],
                ['Manitoba', 'CA-MB'],
                ['New Brunswick', 'CA-NB'],
                ['Newfoundland and Labrador', 'CA-NL'],
                ['Nova Scotia', 'CA-NS'],
                ['Ontario', 'CA-ON'],
                ['Prince Edward Island', 'CA-PE'],
                ['Quebec', 'CA-QC'],
                ['Saskatchewan', 'CA-SK'],
                ['Northwest Territories', 'CA-NT'],
                ['Nunavut', 'CA-NU'],
                ['Yukon', 'CA-YT'],
            ],

            2 => [ // USA (ISO: US)
                ['Alabama', 'US-AL'], ['Alaska', 'US-AK'], ['Arizona', 'US-AZ'],
                ['Arkansas', 'US-AR'], ['California', 'US-CA'], ['Colorado', 'US-CO'],
                ['Connecticut', 'US-CT'], ['Delaware', 'US-DE'], ['Florida', 'US-FL'],
                ['Georgia', 'US-GA'], ['Hawaii', 'US-HI'], ['Idaho', 'US-ID'],
                ['Illinois', 'US-IL'], ['Indiana', 'US-IN'], ['Iowa', 'US-IA'],
                ['Kansas', 'US-KS'], ['Kentucky', 'US-KY'], ['Louisiana', 'US-LA'],
                ['Maine', 'US-ME'], ['Maryland', 'US-MD'], ['Massachusetts', 'US-MA'],
                ['Michigan', 'US-MI'], ['Minnesota', 'US-MN'], ['Mississippi', 'US-MS'],
                ['Missouri', 'US-MO'], ['Montana', 'US-MT'], ['Nebraska', 'US-NE'],
                ['Nevada', 'US-NV'], ['New Hampshire', 'US-NH'], ['New Jersey', 'US-NJ'],
                ['New Mexico', 'US-NM'], ['New York', 'US-NY'],
                ['North Carolina', 'US-NC'], ['North Dakota', 'US-ND'],
                ['Ohio', 'US-OH'], ['Oklahoma', 'US-OK'], ['Oregon', 'US-OR'],
                ['Pennsylvania', 'US-PA'], ['Rhode Island', 'US-RI'],
                ['South Carolina', 'US-SC'], ['South Dakota', 'US-SD'],
                ['Tennessee', 'US-TN'], ['Texas', 'US-TX'], ['Utah', 'US-UT'],
                ['Vermont', 'US-VT'], ['Virginia', 'US-VA'], ['Washington', 'US-WA'],
                ['West Virginia', 'US-WV'], ['Wisconsin', 'US-WI'],
                ['Wyoming', 'US-WY'],
                ['District of Columbia', 'US-DC'],
                ['Puerto Rico', 'US-PR'],
                ['Guam', 'US-GU'],
                ['American Samoa', 'US-AS'],
                ['U.S. Virgin Islands', 'US-VI'],
                ['Northern Mariana Islands', 'US-MP'],
            ],

            3 => [ // Mexico (ISO: MX)
                ['Aguascalientes', 'MX-AG'], ['Baja California', 'MX-BC'],
                ['Baja California Sur', 'MX-BS'], ['Campeche', 'MX-CM'],
                ['Chiapas', 'MX-CS'], ['Chihuahua', 'MX-CH'],
                ['Ciudad de México', 'MX-CMX'], ['Coahuila', 'MX-CO'],
                ['Colima', 'MX-CL'], ['Durango', 'MX-DG'],
                ['Guanajuato', 'MX-GT'], ['Guerrero', 'MX-GR'],
                ['Hidalgo', 'MX-HG'], ['Jalisco', 'MX-JA'],
                ['Estado de México', 'MX-MEX'], ['Michoacán', 'MX-MI'],
                ['Morelos', 'MX-MO'], ['Nayarit', 'MX-NA'],
                ['Nuevo León', 'MX-NL'], ['Oaxaca', 'MX-OA'],
                ['Puebla', 'MX-PU'], ['Querétaro', 'MX-QT'],
                ['Quintana Roo', 'MX-QR'], ['San Luis Potosí', 'MX-SL'],
                ['Sinaloa', 'MX-SI'], ['Sonora', 'MX-SO'],
                ['Tabasco', 'MX-TB'], ['Tamaulipas', 'MX-TM'],
                ['Tlaxcala', 'MX-TL'], ['Veracruz', 'MX-VE'],
                ['Yucatán', 'MX-YU'], ['Zacatecas', 'MX-ZA'],
            ],

            4 => [ // India (ISO: IN)
                ['Andhra Pradesh', 'IN-AP'], ['Arunachal Pradesh', 'IN-AR'],
                ['Assam', 'IN-AS'], ['Bihar', 'IN-BR'],
                ['Chhattisgarh', 'IN-CG'], ['Goa', 'IN-GA'],
                ['Gujarat', 'IN-GJ'], ['Haryana', 'IN-HR'],
                ['Himachal Pradesh', 'IN-HP'], ['Jharkhand', 'IN-JH'],
                ['Karnataka', 'IN-KA'], ['Kerala', 'IN-KL'],
                ['Madhya Pradesh', 'IN-MP'], ['Maharashtra', 'IN-MH'],
                ['Manipur', 'IN-MN'], ['Meghalaya', 'IN-ML'],
                ['Mizoram', 'IN-MZ'], ['Nagaland', 'IN-NL'],
                ['Odisha', 'IN-OR'], ['Punjab', 'IN-PB'],
                ['Rajasthan', 'IN-RJ'], ['Sikkim', 'IN-SK'],
                ['Tamil Nadu', 'IN-TN'], ['Telangana', 'IN-TS'],
                ['Tripura', 'IN-TR'], ['Uttar Pradesh', 'IN-UP'],
                ['Uttarakhand', 'IN-UK'], ['West Bengal', 'IN-WB'],
                ['Andaman and Nicobar Islands', 'IN-AN'],
                ['Chandigarh', 'IN-CH'],
                ['Dadra and Nagar Haveli and Daman and Diu', 'IN-DH'],
                ['Delhi', 'IN-DL'],
                ['Jammu and Kashmir', 'IN-JK'],
                ['Ladakh', 'IN-LA'],
                ['Lakshadweep', 'IN-LD'],
                ['Puducherry', 'IN-PY'],
            ],

            5 => [ // UAE (ISO: AE)
                ['Abu Dhabi', 'AE-AZ'],
                ['Dubai', 'AE-DU'],
                ['Sharjah', 'AE-SH'],
                ['Ajman', 'AE-AJ'],
                ['Umm Al Quwain', 'AE-UQ'],
                ['Ras Al Khaimah', 'AE-RK'],
                ['Fujairah', 'AE-FU'],
            ],
        ];

        foreach ($data as $countryId => $provinces) {
            foreach ($provinces as [$title, $iso]) {
                Province::firstOrCreate([
                    'country_id' => $countryId,
                    'iso_code'   => $iso,
                ], [
                    'title'  => $title,
                    'status' => 'active',
                ]);
            }
        }
    }
}
