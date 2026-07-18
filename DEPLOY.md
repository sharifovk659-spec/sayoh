# Deploy — GitHub + Vercel

## Vercel (Import)

1. Код ба GitHub пуш шудааст: `https://github.com/sharifovk659-spec/sayoh`
2. Дар Vercel → **Import** → репои **`sayoh`**
3. Framework Preset: **Other** (автоматӣ аз `vercel.json`)
4. **Deploy** пахш кунед

Сайт бо `vercel-php` кор мекунад. Меню ва контент аз `data/*.php` меояд (бе MySQL ҳам саҳифаҳо кушода мешаванд).

### Маҳдудиятҳо дар Vercel

| Қисм | Ҳолат |
|------|--------|
| Саҳифаҳои асосӣ | ✅ Кор мекунад |
| Меню / галерея (fallback) | ✅ Кор мекунад |
| Admin + MySQL | ⚠️ Барои пурра MySQL-и беруна лозим аст |
| Upload сурат | ⚠️ Дар serverless нигоҳ намешавад |

Барои админ-панели пурра: Hostinger / Railway + MySQL.

## Env (ихтиёрӣ)

Дар Vercel → Settings → Environment Variables:

```
SITE_URL=https://your-project.vercel.app
DB_HOST=...
DB_NAME=...
DB_USER=...
DB_PASS=...
```
