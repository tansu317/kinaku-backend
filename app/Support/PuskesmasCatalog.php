<?php

namespace App\Support;

class PuskesmasCatalog
{
    /**
     * @return list<array{name: string, slug: string, code: string, district: ?string, description: string}>
     */
    public static function all(): array
    {
        $names = [
            'UPT Puskesmas Lawawoi',
            'UPT Puskesmas Bilokka',
            'UPT Puskesmas Belawae',
            'UPT Puskesmas TanruTedong',
            'UPT Puskesmas Amparita',
            'UPT Puskesmas Barukku',
            'UPT Puskesmas Manisa',
            'UPT Puskesmas Empagae',
            'UPT Puskesmas Pangkajene',
            'UPT Puskesmas Kulo',
            'UPT Puskesmas Dongi',
            'UPT Puskesmas Baranti',
            'UPT Puskesmas Rappang',
            'UPT Puskesmas Lancirang',
        ];

        $districts = [
            'bilokka' => 'Panca Lautang',
            'kulo' => 'Kulo',
            'baranti' => 'Baranti',
        ];

        $rows = [];
        foreach ($names as $index => $name) {
            $slug = strtolower(str_replace('UPT Puskesmas ', '', $name));
            $rows[] = [
                'name' => $name,
                'slug' => $slug,
                'code' => sprintf('UPT-%02d', $index + 1),
                'district' => $districts[$slug] ?? null,
                'description' => 'Unit Pelaksana Teknis Dinas Kesehatan Kabupaten Sidenreng Rappang yang terhubung dengan pemantauan Kinaku.',
            ];
        }

        return $rows;
    }
}
