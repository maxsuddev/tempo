# 🚀 Tempo IT Solutions — Deploy qo'llanmasi

## Mundarija
1. [Kirish](#1-kirish)
2. [Loyiha talablari](#2-loyiha-talablari)
3. [Deployment variantlari](#3-deployment-variantlari)
4. [Variant B: Qo'lda VPS deploy (batafsil)](#4-variant-b-qolda-vps-deploy-batafsil)
5. [Production sozlamalari](#5-production-sozlamalari)
6. [Xavfsizlik](#6-xavfsizlik)
7. [Monitoring va maintenance](#7-monitoring-va-maintenance)
8. [Muammolar va yechimlar](#8-muammolar-va-yechimlar)
9. [Xarajatlar](#9-xarajatlar)

---

## 1. Kirish

Bu qo'llanma **Tempo IT Solutions** loyihasini production serverga deploy qilish uchun yozilgan.
Agar siz ilgari hech qachon deploy qilmagan bo'lsangiz, bu yerda hamma narsa bosqichma-bosqich tushuntirilgan.

### Deployment nima?

Deployment — bu sizning loyihangizni internatga chiqarish. Ya'ni siz yozgan saytni `localhost` dan olib, hamma ko'radigan qilish. Buning uchun:
- **Server** (kompyuter) kerak — 24/7 ishlaydi
- **Domain** kerak — odamlar shu orqali kiradi (masalan `tempo.uz`)
- **SSL** kerak — xavfsiz ulanish (https)

---

## 2. Loyiha talablari

Tempo loyihasi ishlashi uchun serverda quyidagilar bo'lishi kerak:

| Komponent | Version | Nima uchun |
|-----------|---------|------------|
| **PHP** | 8.3+ | Laravel ishlashi uchun |
| **MySQL** | 8.0+ | Ma'lumotlar bazasi |
| **Composer** | 2.x | PHP paketlarini o'rnatish |
| **Node.js** | 20+ | Frontend build qilish (Vite) |
| **Nginx** | latest | Web server — so'rovlarni qabul qiladi |
| **Supervisor** | latest | Queue workerlarni boshqarish |
| **Git** | latest | Loyihani serverga yuklash |

### Nima uchun aynan bular?

- **PHP + Laravel**: Tempo Laravel frameworkida yozilgan. PHP serverda ishlaydigan backend tili
- **MySQL**: Barcha ma'lumotlar (services, projects, blog postlar) shu yerda saqlanadi
- **Nginx**: Brauzerdan so'rov kelganda, uni qabul qilib PHPga jo'natadi. Aks holda faqat IP orqali kirish mumkin
- **Node.js**: Vite frontend fayllarni yig'ish (build qilish) uchun kerak. Productionda faqat bir marta ishlatiladi
- **Supervisor**: Agar saytda "queue" ishlatilsa (masalan, email jo'natish), bu backgroundda ishlab turadi

---

## 3. Deployment variantlari

### Variant A — Laravel Forge (eng oson) ✅ Tavsiya qilaman

[Laravel Forge](https://forge.laravel.com) — bu serverlarni boshqarish paneli.

**Qanday ishlaydi:**
1. DigitalOcean yoki Vultr dan VPS olasiz ($12/oy)
2. Forge panelida "Create Server" tugmasini bosasiz
3. GitHub repozitoriyni ulaysiz
4. Forge avtomatik: PHP, Nginx, SSL, Queue hammasini o'rnatadi
5. Sayt tayyor!

**Narxi:** Forge $19/oy + VPS $12/oy = **$31/oy**

**Kimga mos:** Pul to'lashga tayyor, lekin vaqtni tejashni xohlaydiganlar

### Variant B — Qo'lda VPS (o'rganish uchun) ✅ Tavsiya qilaman

Hamma narsani o'zingiz o'rnatasiz. Bu qo'llanma aynan shu variant uchun.

**Narxi:** Faqat VPS — **$6-12/oy**

**Kimga mos:** O'rganmoqchi bo'lganlar, to'liq nazorat kerak bo'lsa

### Variant C — Shared Hosting (arzon)

**Masalan:** Hoster.uz, Qwerty.uz, Softacom

**Narxi:** ~$3-5/oy

**Cheklovlari:**
- PHP versiyasi cheklangan
- SSH kira olmaysiz (serverga to'g'ridan-to'g'ri)
- Queue ishlamaydi
- Ko'p hostinglarda Node.js yo'q

**Kimga mos:** Byudjet cheklangan bo'lsa, lekin tavsiya etilmaydi

### Variant D — Docker (hozirgi docker-compose bilan)

Serverda Docker o'rnatilgan bo'lsa, hozirgi `Dockerfile` va `docker-compose.yml` ni ishlatish mumkin.

**Narxi:** VPS $12/oy

**Eslatma:** Dockerfile hozir Node.js siz, uni ishlatish uchun avval `npm run build` ni hostda qilish kerak.

---

## 4. Variant B: Qo'lda VPS deploy (batafsil)

### Step 1 — VPS sotib olish

Eng arzon va ishonchli provayderlar:

| Provayder | Narx | RAM | CPU | SSD |
|-----------|------|-----|-----|-----|
| **[Hetzner](https://hetzner.com)** | €5.50/oy | 2GB | 2 | 40GB |
| **[DigitalOcean](https://digitalocean.com)** | $6/oy | 1GB | 1 | 25GB |
| **[Vultr](https://vultr.com)** | $6/oy | 1GB | 1 | 25GB |

**Tavsiya:** Hetzner eng arzon va ishonchli. Agar O'zbekistondan kirmoqchi bo'lsangiz, DigitalOcean tezroq bo'lishi mumkin.

**Server sozlamalari:**
- OS: **Ubuntu 24.04** (yoki 22.04)
- Location: sizga eng yaqin (masalan, Germaniya yoki Singapur)
- Authentication: **SSH key** (paroldan xavfsizroq)

### Step 2 — Serverga ulanish

```bash
# SSH orqali serverga kirish
ssh root@<server-ip>

# Misol:
ssh root@142.93.1.123
```

Agar SSH key qo'ygan bo'lsangiz, parol so'ramaydi.
Agar parol so'rasa, DigitalOcean panelida ko'rsatilgan parolni yozing.

### Step 3 — Serverni yangilash

```bash
apt update && apt upgrade -y
apt autoremove -y
```

### Step 4 — PHP 8.3 o'rnatish

```bash
apt install -y php8.3-fpm php8.3-cli php8.3-mysql \
  php8.3-xml php8.3-mbstring php8.3-curl php8.3-zip \
  php8.3-bcmath php8.3-gd php8.3-sqlite3
```

**Nima uchun bu extensionlar?**
- `php8.3-mysql` — MySQL bilan bog'lanish
- `php8.3-xml` — PHPUnit testlar uchun
- `php8.3-mbstring` — Unicode matnlar (uzbek, rus harflari)
- `php8.3-curl` — HTTP so'rovlar (masalan, API)
- `php8.3-zip` — ZIP fayllar
- `php8.3-bcmath` — Aniq matematik hisoblar
- `php8.3-gd` — Rasm bilan ishlash
- `php8.3-sqlite3` — Testlar uchun (productionda kerak emas)

### Step 5 — Composer o'rnatish

```bash
apt install -y composer
```

Composer PHP paketlarini boshqaradi. Masalan, `composer install` qilganda `vendor/` papkasiga Laravel va boshqa kutubxonalarni o'rnatadi.

### Step 6 — Nginx o'rnatish

```bash
apt install -y nginx
```

Nginx web server. Brauzerdan so'rov kelganda:
1. So'rovni qabul qiladi
2. Agar static fayl bo'lsa (css, js, rasm) — o'zi qaytaradi
3. Agar PHP bo'lsa — PHP-FPM ga jo'natadi

### Step 7 — MySQL o'rnatish

```bash
apt install -y mysql-server

# Xavfsizlik sozlamasi
mysql_secure_installation
```

**Ma'lumotlar bazasini yaratish:**

```bash
mysql -u root -p
```

Keyin MySQL ichida:

```sql
CREATE DATABASE tempo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'tempo'@'localhost' IDENTIFIED BY 'kuchli_parol';
GRANT ALL PRIVILEGES ON tempo.* TO 'tempo'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

**Muhim:** `kuchli_parol` o'rniga haqiqiy kuchli parol qo'ying! Masalan: `T3mp0#2025$ecure!`

### Step 8 — Node.js o'rnatish

```bash
curl -fsSL https://deb.nodesource.com/setup_22.x | bash -
apt install -y nodejs
```

Node.js frontend build qilish uchun kerak. `npm run build` orqali Vite CSS va JS fayllarni yig'adi.

### Step 9 — Supervisor o'rnatish

```bash
apt install -y supervisor
```

Supervisor background jarayonlarni boshqaradi. Laravel Queue workeri undan foydalanadi.

### Step 10 — Loyihani serverga yuklash

```bash
cd /var/www

# Git orqali clone qilish
git clone https://github.com/<username>/tempo.git
cd tempo
```

Agar Git Serverda o'rnatilmagan bo'lsa:

```bash
apt install -y git
```

**Alternativa — SCP orqali yuklash:**
```bash
# Local kompyuterdan:
scp -r /home/acer/Desktop/werstka/tempo/tempo root@<server-ip>:/var/www/
```

### Step 11 — .env faylini sozlash

```bash
cp .env.example .env
nano .env
```

**.env da o'zgartiriladigan qatorlar:**

```ini
APP_NAME=Tempo
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tempo.uz

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tempo
DB_USERNAME=tempo
DB_PASSWORD=kuchli_parol

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=sendgrid_api_key
MAIL_FROM_ADDRESS=noreply@tempo.uz
```

**Nega productionda bunday o'zgarishlar?**

| O'zgarish | Sabab |
|-----------|-------|
| `APP_ENV=production` | Laravel production rejimiga o'tadi |
| `APP_DEBUG=false` | **Muhim!** Xatoliklar tafsilotini foydalanuvchiga ko'rsatmaydi |
| `APP_URL=https://...` | URL to'g'ri ko'rsatilishi uchun |
| `SESSION_DRIVER=file` | Database session ishlashi uchun migrations kerak, oddiy file yetarli |
| `MAIL_MAILER=smtp` | Email jo'natish uchun SMTP kerak (SendGrid, Mailgun va h.k.) |

### Step 12 — Loyihani tayyorlash

```bash
cd /var/www/tempo

# PHP paketlarini o'rnatish
composer install --no-dev --optimize-autoloader

# Frontend build
npm install
npm run build

# Storage papkasiga ruxsat
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Ma'lumotlar bazasini yaratish
php artisan migrate --force
php artisan db:seed --force

# Storage link
php artisan storage:link

# Cachelarni tozalash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

**Nima uchun `--no-dev`?**

Development paketlari (PHPUnit, Debug bar) productionda kerak emas. Ular faqat test yozish uchun. `--no-dev` ularni o'rnatmaydi, shuning uchun loyiha tezroq va xavfsizroq.

**Nima uchun `config:cache`?**

`.env` va `config/*.php` dagi barcha sozlamalarni bitta faylga yig'adi. Bu Laravelni tezlashtiradi, chunki har safar config fayllarni o'qish shart emas.

### Step 13 — Nginx sozlamasi

Nginx konfiguratsiya faylini yaratish:

```bash
nano /etc/nginx/sites-available/tempo
```

Ichiga quyidagini yozing:

```nginx
server {
    listen 80;
    server_name tempo.uz www.tempo.uz;
    root /var/www/tempo/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header X-XSS-Protection "1; mode=block";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Static fayllarni cache qilish
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|webp)$ {
        expires 30d;
        add_header Cache-Control "public, immutable";
    }
}
```

Keyin saytni aktivlashtirish:

```bash
ln -s /etc/nginx/sites-available/tempo /etc/nginx/sites-enabled/
nginx -t  # Test qilish
systemctl reload nginx
```

**Nginx qoidalari tushuntirish:**

| Qoida | Nima qiladi? |
|-------|-------------|
| `listen 80` | 80-portni tinglash (HTTP) |
| `root /var/www/tempo/public` | Fayllar qayerda? Laravelning `public/` papkasi |
| `try_files $uri $uri/ /index.php` | Agar fayl topilmasa, index.php ga jo'nat |
| `fastcgi_pass ...` | PHP so'rovlarini PHP-FPM ga yo'naltirish |
| `expires 30d` | Static fayllarni 30 kun browserda saqlash |
| `deny all` | `.git`, `.env` kabi fayllarni yashirish |

### Step 14 — SSL/HTTPS (Let's Encrypt)

```bash
apt install -y certbot python3-certbot-nginx
certbot --nginx -d tempo.uz -d www.tempo.uz
```

**Nima uchun SSL kerak?**
- Brauzer "Not Secure" deb ko'rsatmaydi
- Ma'lumotlar shifrlanadi (parol, email va h.k.)
- SEO uchun yaxshi (Google https ni afzal ko'radi)
- **Bepul!** Let's Encrypt 90 kunga beradi, avtomatik yangilanadi

Avtomatik yangilanishni tekshirish:

```bash
certbot renew --dry-run
```

### Step 15 — Queue worker (Supervisor)

```bash
nano /etc/supervisor/conf.d/tempo-worker.conf
```

Ichiga:

```ini
[program:tempo-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/tempo/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/tempo/storage/logs/worker.log
stopwaitsecs=3600
```

Keyin ishga tushirish:

```bash
supervisorctl reread
supervisorctl update
supervisorctl start all
supervisorctl status
```

**Queue worker nima?**
Ba'zi ishlar vaqt oladi (masalan, email jo'natish, rasm o'lchamini o'zgartirish). Queue worker bularni backgroundda bajaradi. Foydalanuvchi "submit" tugmasini bosganda sahifa tez yuklanadi, chunki og'ir ish keyinroq bajariladi.

### Step 16 — Cron job (Laravel Scheduler)

```bash
crontab -e
```

Birinchi marta so'rasa, `1` (nano) ni tanlang. Keyin qator qo'shing:

```
* * * * * cd /var/www/tempo && php artisan schedule:run >> /dev/null 2>&1
```

**Bu nima qiladi?**
Har bir daqiqada Laravel scheduler ni ishga tushiradi. Scheduler orqali:
- Email navbatlarini tozalash
- Cachelarni yangilash
- Backup olish (agar sozlangan bo'lsa)

---

## 5. Production sozlamalari

### PHP sozlamalari (php.ini)

```bash
nano /etc/php/8.3/fpm/php.ini
```

O'zgartirish kerak:

```ini
upload_max_filesize = 10M
post_max_size = 12M
max_execution_time = 300
memory_limit = 256M
```

Keyin PHP-FPM ni qayta ishga tushirish:

```bash
systemctl reload php8.3-fpm
```

### MySQL sozlamalari

```bash
nano /etc/mysql/mysql.conf.d/mysqld.cnf
```

```ini
[mysqld]
character-set-server = utf8mb4
collation-server = utf8mb4_unicode_ci
max_allowed_packet = 64M
```

### Queue driver ni o'zgartirish

Hozir `.env` da `QUEUE_CONNECTION=database`. Bu oddiy holatda ishlaydi.
Katta loyihalar uchun **Redis** tavsiya qilinadi (tezroq).

### Mail sozlamalari

Productionda email jo'natish uchun SMTP xizmati kerak:

| Xizmat | Bepul limit | 
|--------|-------------|
| **[SendGrid](https://sendgrid.com)** | 100/oy |
| **[Mailgun](https://mailgun.com)** | 100/oy |
| **[Mailtrap](https://mailtrap.io)** | Email test uchun |

**.env da:**

```ini
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=SG.your_sendgrid_api_key
MAIL_FROM_ADDRESS=noreply@tempo.uz
MAIL_FROM_NAME="Tempo IT Solutions"
```

---

## 6. Xavfsizlik

### Muhim qoidalar

| # | Qoida | Nima uchun? |
|---|-------|-------------|
| 1 | `APP_DEBUG=false` | Xatolik tafsilotini foydalanuvchiga ko'rsatma! |
| 2 | `.env` ni gitga qo'shma | Parol, kalitlar — bular maxfiy |
| 3 | Har doim HTTPS | Ma'lumotlar shifrlanishi kerak |
| 4 | Kuchli parol | MySQL, admin panel |
| 5 | Regulyar backup | Hech qachon ma'lumot yo'qotmang |

### Admin panel xavfsizligi

Hozirgi vaqtda admin middleware faqat `Auth::check()` tekshiradi.
**Muhim:** Har qanday ro'yxatdan o'tgan foydalanuvchi admin panelga kira oladi!

**Buni tuzatish uchun:**

1. Users jadvaliga `is_admin` ustun qo'shing:

```bash
php artisan make:migration add_is_admin_to_users_table
```

Migration ichida:

```php
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->boolean('is_admin')->default(false);
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('is_admin');
    });
}
```

2. Admin middleware ni o'zgartiring:

```php
// app/Http/Middleware/AdminMiddleware.php
public function handle(Request $request, Closure $next): Response
{
    if (!Auth::check() || !Auth::user()->is_admin) {
        return redirect()->route('admin.login');
    }

    return $next($request);
}
```

3. DatabaseSeeder da admin userga `is_admin => true` qo'shing:

```php
User::factory()->create([
    'name' => 'Tempo Admin',
    'email' => 'admin@tempo.uz',
    'is_admin' => true,
]);
```

### Fail2ban (ijtimoiy hujumlardan himoya)

```bash
apt install -y fail2ban
```

### Har kuni backup

```bash
nano /var/www/tempo/backup.sh
```

```bash
#!/bin/bash
BACKUP_DIR="/backup/tempo"
DATE=$(date +%Y%m%d)
mkdir -p $BACKUP_DIR

# Database backup
mysqldump -u tempo -p'parol' tempo > $BACKUP_DIR/db_$DATE.sql

# Fayllar backup
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/tempo/storage/app

# 7 kundan eski backuplarni o'chirish
find $BACKUP_DIR -type f -mtime +7 -delete
```

```bash
chmod +x backup.sh

# Crontab ga qo'shish
crontab -e
# 0 3 * * * /var/www/tempo/backup.sh  (har kuni soat 03:00 da)
```

---

## 7. Monitoring va maintenance

### Sayt ishlayotganini tekshirish

**[UptimeRobot](https://uptimerobot.com)** — bepul xizmat

- Saytingizni qo'shasiz
- 5 daqiqada bir tekshiradi
- Agar sayt ishlamasa, email/SMS/Telegram orqali xabar beradi

### Loglarni kuzatish

```bash
# Laravel loglari
tail -f /var/www/tempo/storage/logs/laravel.log

# Nginx loglari
tail -f /var/log/nginx/access.log
tail -f /var/log/nginx/error.log

# Supervisor loglari
tail -f /var/www/tempo/storage/logs/worker.log
```

### Server monitoring

```bash
# Server yuklanishi
htop

# Disk holati
df -h

# Memory holati
free -m
```

### Muntazam bajariladigan ishlar

| Chastota | Ish |
|----------|-----|
| Har kuni | Backup tekshirish |
| Har hafta | Server yangilanishlari (`apt update && apt upgrade -y`) |
| Har oy | SSL sertifikat tekshirish |
| Har 3 oy | Log fayllarni tozalash |

---

## 8. Muammolar va yechimlar

### "Permission denied" xatosi

**Muammo:** Storage papkasiga yozib bo'lmayapti

**Yechim:**
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### "Class not found" xatosi

**Muammo:** Composer autoload yangilanmagan

**Yechim:**
```bash
composer dump-autoload
```

### 500 Internal Server Error

**Muammo:** Qandaydir server xatosi

**Yechim:**
```bash
# Loglarni tekshiring
tail -f /var/www/tempo/storage/logs/laravel.log

# Cachelarni tozalang
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### 404 Not Found (Nginx)

**Muammo:** So'rov to'g'ri yo'naltirilmayapti

**Yechim:**
```bash
# Nginx config test qilish
nginx -t

# Agar xato bo'lsa:
systemctl restart nginx
```

### "No application encryption key" xatosi

**Muammo:** APP_KEY yo'q

**Yechim:**
```bash
php artisan key:generate
```

### White screen (hech narsa ko'rinmaydi)

**Muammo:** PHP xatosi, lekin APP_DEBUG=false bo'lgani uchun ko'rinmaydi

**Yechim:**
```bash
# Loglarni tekshirish
tail -f /var/www/tempo/storage/logs/laravel.log

# Yoki vaqtincha debug ni true qilish
# .env da APP_DEBUG=true
php artisan config:clear
```

---

## 9. Xarajatlar

### Minimal byudjet (Hetzner + qo'lda sozlash)

| Xizmat | Narxi |
|--------|-------|
| VPS (Hetzner CX22) | €5.50/oy |
| Domain (.uz) | ~$10/yil |
| SSL (Let's Encrypt) | Bepul |
| SendGrid (email) | Bepul (100/oy) |
| UptimeRobot | Bepul |
| **JAMI** | **~$7/oy + $10/yil** |

### Oson yo'l (Forge + DigitalOcean)

| Xizmat | Narxi |
|--------|-------|
| VPS (DigitalOcean) | $12/oy |
| Laravel Forge | $19/oy |
| Domain | ~$10/yil |
| SSL | Bepul |
| **JAMI** | **~$31/oy + $10/yil** |

---

## Tezkor chek-list (deploydan oldin)

- [ ] VPS sotib olindi
- [ ] SSH orqali serverga kirish mumkin
- [ ] PHP 8.3 o'rnatildi
- [ ] Composer o'rnatildi
- [ ] Nginx o'rnatildi
- [ ] MySQL o'rnatildi va database yaratildi
- [ ] Node.js o'rnatildi
- [ ] Supervisor o'rnatildi
- [ ] Git clone qilindi
- [ ] `.env` to'g'ri sozlandi
- [ ] `composer install --no-dev` bajarildi
- [ ] `npm install && npm run build` bajarildi
- [ ] `php artisan migrate --force` bajarildi
- [ ] `php artisan db:seed --force` bajarildi
- [ ] Nginx config yozildi va aktivlashtirildi
- [ ] SSL o'rnatildi (certbot)
- [ ] Supervisor worker ishga tushdi
- [ ] Cron job qo'shildi
- [ ] `APP_DEBUG=false` qilingan
- [ ] `.env` gitignore da ekanligi tekshirildi
- [ ] Backup sozlandi

---

> **Maslahat:** Agar birinchi marta deploy qilayotgan bo'lsangiz, **DigitalOcean + Laravel Forge** kombinatsiyasini ishlating. Bir necha soatda sayt tayyor bo'ladi. Qo'lda sozlash ko'proq vaqt oladi, lekin ko'p narsa o'rganasiz.
