# Чойхона Саёҳ — Веб-сайт

Премиум веб-сайт барои чойхонаи миллӣ «Саёҳ».

## Технологияҳо

- PHP 8
- MySQL (барои марҳилаи оянда)
- HTML5, CSS3, JavaScript (Vanilla)
- PDO барои базаи додаҳо
- Responsive design
- SEO basic, lazy loading

## Структура

```
├── index.php          — Саҳифаи асосӣ
├── menu.php           — Меню
├── about.php          — Дар бораи мо
├── gallery.php        — Галерея
├── contact.php        — Тамос
├── includes/
│   ├── config.php     — Танзимот
│   ├── header.php     — Header
│   └── footer.php     — Footer
├── data/
│   └── menu.php       — Маълумоти статикии меню
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── images/
├── database/
│   └── schema.sql     — Схемаи MySQL (барои админ)
└── admin/             — Админ-панел (марҳилаи оянда)
```

## Оғоз кардан

### 1. PHP встроенный сервер

```bash
cd c:\Users\admin\саёх
php -S localhost:8000
```

Сайт: http://localhost:8000

### 2. XAMPP / OpenServer

Папкаро ба `htdocs` ё `domains` кӯчонед ва Apache-ро оғоз кунед.

### 3. MySQL — насби база (ҳатмӣ)

MySQL бояд кор кунад. Танзимот дар `includes/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'choykhona_sayoh');
define('DB_USER', 'root');
define('DB_PASS', '');  // пароли MySQL-и шумо
```

Насби автоматӣ (ҷадвалҳо + маълумоти аввалия):

```bash
php database/install.php
```

Ё бо mysql CLI:

```bash
mysql -u root -p < database/schema.sql
php database/install.php
```

**Санҷиш:** `php database/test.php` — бояд `DB: OK` нишон диҳад.

### 4. Формаҳо ва база

| Саҳифа | Ҷадвал |
|--------|--------|
| checkout.php | orders, order_items |
| booking.php | reservations |
| contact.php | contact_messages |

## Марҳилаи ҷорӣ

✅ Сайти пурра (ТОҶ / РУС)  
✅ Админ-панел  
✅ MySQL + CSRF + PDO  

## Deploy (GitHub)

Нигаред ба [DEPLOY.md](DEPLOY.md).

> **Vercel:** репоро Import кунед (`sayoh`). Тафсилот: [DEPLOY.md](DEPLOY.md).  
> Барои админ + MySQL пурра — hosting-и PHP+MySQL беҳтар аст.

## Дизайн

- Рангҳо: сафед / сиёҳ / тиллоӣ (#C9A962)
- Шрифтҳо: Cormorant Garamond + Montserrat
- Responsive, fixed-width center layout
