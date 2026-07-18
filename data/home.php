<?php
declare(strict_types=1);

require __DIR__ . '/../includes/config.php';

$catImages = require __DIR__ . '/../data/category_images.php';

return [
    'featured' => [
        [
            'id' => 101,
            'name' => 'Паловӣ Саёҳ',
            'description' => 'Палави аслии тоҷикӣ бо гӯшти гӯсфанд, сабзавот ва зафар',
            'price' => 75,
            'image' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=800&q=80',
        ],
        [
            'id' => 102,
            'name' => 'Курутобӣ Саёҳ',
            'description' => 'Курутоби тоза бо нон, кашк, сабзӣ ва гӯшт',
            'price' => 45,
            'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&q=80',
        ],
        [
            'id' => 103,
            'name' => 'Шашлики гов',
            'description' => 'Кабоби гови тоза, маринад бо пиёз ва зафар',
            'price' => 60,
            'image' => 'https://images.unsplash.com/photo-1603360946369-dc9bb6258143?w=800&q=80',
        ],
        [
            'id' => 104,
            'name' => 'Лагмани хонагӣ',
            'description' => 'Хамирҳои дастӣ бо гӯшт, сабзавот ва соус',
            'price' => 35,
            'image' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=800&q=80',
        ],
        [
            'id' => 105,
            'name' => 'Чойи сиёҳ',
            'description' => 'Чойи аслии тоҷикӣ дар қумқум — анъанаи қадим',
            'price' => 8,
            'image' => 'https://images.unsplash.com/photo-1564890369478-c89ca6d9cde9?w=800&q=80',
        ],
        [
            'id' => 106,
            'name' => 'Пахлава',
            'description' => 'Пахлаваи лағзанда бо асал ва ҷуворимакка',
            'price' => 20,
            'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=800&q=80',
        ],
    ],
    'categories' => array_map(
        static fn(array $cat): array => [
            'id'    => $cat['id'],
            'name'  => $cat['name'],
            'image' => categoryImagePath($cat['id']),
            'href'  => '/menu.php?cat=' . $cat['id'],
        ],
        (require __DIR__ . '/menu.php')['categories']
    ),
];
