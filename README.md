# تدوير

منصة ويب لإعادة استخدام مواد البناء في قطاع غزة، بالبيع أو بالتبرع.
مشروع مساق برمجة الويب، الكلية الجامعية للعلوم التطبيقية، المجموعة 39.

**الفريق:** محمد سمير شحادة، أنس رأفت عقيلان، عبدالله محمد عقيلان

## التشغيل

المتطلبات: PHP 8.2 أو أحدث، وComposer.

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan serve
```

على Linux أو Mac استخدم `cp` بدل `copy`. بعدها افتح http://127.0.0.1:8000

## قاعدة البيانات

شغّل MySQL، ثم أنشئ الجداول مع البيانات التجريبية:

```bash
php artisan migrate --seed
```

إذا لم تكن قاعدة `tadweer` موجودة فسيعرض Laravel إنشاءها. ولإعادة البناء من الصفر (يحذف كل البيانات): `php artisan migrate:fresh --seed`

حسابات تجريبية بكلمة المرور `password`: المشرف `admin@tadweer.test`، والعارض `owner1@tadweer.test`، والزبون `customer1@tadweer.test`.

## الصفحات

| الرابط | الصفحة |
|---|---|
| `/` | الرئيسية |
| `/materials` | المواد مع البحث والفلترة |
| `/materials/{id}` | تفاصيل المادة ونموذج الطلب |
| `/materials/create` | إضافة مادة |
| `/wanted` | إعلانات «مطلوب» |
| `/assistant` | المساعد الذكي (نسخة أولية) |
| `/login` و`/register` | الدخول وإنشاء حساب |

## الوضع الحالي

الواجهات، والـ Migrations، والـ Models، والـ Seeders جاهزة. ما زالت الصفحات تعرض بيانات `config/demo.php`، وتُربط بقاعدة البيانات في مرحلة الـ Controllers.

وثائق المشروع في مجلد `docs`: متطلبات SRS، ومخطط ERD، وتقسيم المهام.
