# คู่มือพื้นฐาน PHP & Laravel สำหรับโปรเจกต์ Portfolio

คู่มือฉบับย่อสำหรับเรียนรู้ **PHP Syntax**, **Laravel Framework**, โครงสร้างโฟลเดอร์ `backend/` และ Flow การทำงานของโปรเจกต์นี้ (เทียบกับ JavaScript / Node.js)

---

## 1. เครื่องมือฝั่ง Backend ที่ติดตั้งไปคืออะไร?

| เครื่องมือ | เทียบกับฝั่ง Node.js | หน้าที่ในโปรเจกต์ |
| :--- | :--- | :--- |
| **`php`** | `node` | ตัวรันโค้ดภาษา PHP และเซิร์ฟเวอร์ Laravel (พอร์ต `8000`) |
| **`composer`** | `npm` | ตัวจัดการแพ็กเกจของ PHP (โหลด Laravel, Sanctum เก็บไว้ใน `backend/vendor/`) |
| **`pdo_pgsql`** | แพ็กเกจ `pg` | ไดรเวอร์สำหรับให้ PHP เชื่อมต่อกับฐานข้อมูล PostgreSQL บน **Supabase** |

---

## 2. พื้นฐาน PHP Syntax (เทียบ 1 ต่อ 1 กับ JavaScript)

### 2.1 แท็กเปิดไฟล์และ Semicolon
- ทุกไฟล์ PHP ต้องขึ้นต้นด้วย `<?php`
- ทุกคำสั่งต้องลงท้ายด้วย `;` เสมอ

### 2.2 ตัวแปร (ขึ้นต้นด้วย `$` เสมอ)
```php
// PHP                          // JavaScript
$name = 'Pimpitcha';            // const name = 'Pimpitcha'
$age = 21;                      // const age = 21
$isPublished = true;            // const isPublished = true
```

### 2.3 การต่อข้อความ (String)
- ใช้จุด `.` แทนเครื่องหมาย `+`
- แทรกตัวแปรในข้อความใช้ Double Quote `"..."` (เหมือน Template Literal `` `...` `` ใน JS)

```php
$greeting = 'Hello ' . $name;   // JS: 'Hello ' + name
$intro = "Hi {$name}!";         // JS: `Hi ${name}!`
```

### 2.4 การเข้าถึง Object (`->`), Static (`::`), Null-safe (`?->`) และ `??`
```php
$project->title;                // JS: project.title (เรียก property/method ของ Object)
$profile?->name ?? 'Guest';     // JS: profile?.name ?? 'Guest' (กัน Error กรณีเป็น null)
Project::all();                 // เรียก Static method จาก Class โดยตรง
```

### 2.5 Array และ Associative Array (`=>`)
ใน PHP ทั้ง List และ Object ใช้เครื่องหมาย `[...]` เหมือนกัน ต่างกันแค่มี `=>` (Key-Value) หรือไม่:

```php
// List ธรรมดา (เหมือน JS Array)
$tools = ['Figma', 'Vue.js', 'Laravel'];

// Associative Array (เหมือน JS Object { key: value })
$project = [
    'title' => 'Mon Sabai',
    'year'  => '2026',
];

// การอ่านค่า
$project['title']; // 'Mon Sabai'
```

### 2.6 `namespace` และ `use` (เหมือน `export` / `import` ใน JS)
- `namespace` ระบุที่อยู่ของไฟล์นี้ (ต้องตรงกับชื่อโฟลเดอร์)
- `use` นำเข้าคลาสจากไฟล์อื่นมาใช้งาน

```php
namespace App\Http\Controllers\Api;

use App\Models\Project;         // JS: import Project from '@/Models/Project'
```

### 2.7 Function, Type Hints และ Arrow Function (`fn`)
```php
// ระบุชนิดข้อมูลของพารามิเตอร์และค่าที่คืนกลับ (?int แปลว่า int หรือ null ก็ได้)
public function greet(string $name, ?int $year = null): string
{
    return "Hello {$name}";
}

// Arrow Function สั้นๆ (นิยมใช้กับ map/filter)
// PHP: fn ($p) => $p->title
// JS:  (p) => p.title
```

---

## 3. Syntax เฉพาะของ Laravel Framework (ที่ใช้จริงในโปรเจกต์)

### 3.1 Routing (`backend/routes/api.php`)
```php
// เส้นทางสาธารณะ
Route::get('/portfolio', [PortfolioController::class, 'index']);

// เส้นทางฝั่ง Admin ที่ป้องกันด้วย Laravel Sanctum (ต้องแนบ Bearer Token)
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    // apiResource สร้าง 4 เส้นทาง CRUD (GET, POST, PUT, DELETE) ให้ในบรรทัดเดียว
    Route::apiResource('/projects', ProjectController::class)->except(['show']);
});
```

### 3.2 Eloquent ORM (คุยกับตารางบน Supabase โดยไม่ต้องเขียน SQL)
ไฟล์ใน `backend/app/Models/` คือตัวแทนของแต่ละตาราง (1 ไฟล์ = 1 ตาราง):

```php
// ดึงโปรเจกต์ที่เผยแพร่แล้ว เรียงตาม sort_order
$projects = Project::where('is_published', true)
    ->orderBy('sort_order')
    ->get();

// เพิ่ม / แก้ไข / ลบ
$project = Project::create($validated);
$project->update($validated);
$project->delete();
```

### 3.3 Request Validation (`$request->validate`)
```php
$validated = $request->validate([
    'title' => ['required', 'string', 'max:255'],
    'email' => ['required', 'email'],
    'file'  => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
]);
// หากข้อมูลไม่ผ่านเงื่อนไข Laravel จะตอบกลับ HTTP 422 พร้อมข้อความ Error JSON อัตโนมัติ
```

### 3.4 Route Model Binding
```php
public function update(Request $request, Project $project): JsonResponse
```
เมื่อมีการยิง `PUT /api/admin/projects/5` Laravel จะไปค้นหา `Project::findOrFail(5)` จาก Supabase ให้เองอัตโนมัติแล้วส่งมาเป็นตัวแปร `$project` (ถ้าไม่พบ ID 5 จะตอบ `404` ให้อัตโนมัติ)

### 3.5 การส่ง JSON และ Helpers ที่เจอบ่อย
```php
return response()->json($project, 201); // ส่ง JSON พร้อม HTTP Status 201 Created
config('supabase.url');                 // อ่านค่าจาก backend/config/supabase.php
now()->format('YmdHis');                // วันเวลาปัจจุบัน
Str::slug('Mon Sabai Project');         // แปลงเป็น 'mon-sabai-project'
```

---

## 4. โครงสร้างโฟลเดอร์ใน `backend/`

### โฟลเดอร์ที่เราทำงานด้วยจริง
- **`app/Http/Controllers/Api/`** — รับ Request, ตรวจข้อมูล, สั่งอ่าน/เขียน DB แล้วตอบ JSON กลับ
- **`app/Models/`** — ตัวแทนตารางใน Supabase (`User`, `Profile`, `Education`, `SkillCategory`, `Project`, `Activity`, `Award`, `ContactMessage`)
- **`app/Services/`** — Logic เฉพาะทาง เช่น `SupabaseStorageService.php` สำหรับอัปโหลดรูปภาพขึ้น Supabase Storage
- **`routes/api.php`** — แผนที่เส้นทาง API ทั้งหมด (Public + Admin)
- **`database/migrations/`** — พิมพ์เขียวสร้าง/แก้ตารางบน Supabase
- **`database/seeders/`** — สคริปต์สร้างบัญชี Admin และนำเข้าข้อมูลเริ่มต้น
- **`config/`** และ **`.env`** — ค่าตั้งต้นและความลับ (รหัส Supabase, Storage Key, บัญชี Admin)

### โฟลเดอร์ระบบของ Laravel (ไม่ต้องไปแก้ไข)
- **`public/`** — ประตูรับ HTTP Request แรกสุด (`index.php`)
- **`bootstrap/`** — ตัวบูตระบบและเชื่อม Route/Middleware ตอนเปิด Server
- **`storage/`** — เก็บ Cache และ Log (ดู Error ตอน Debug ได้ที่ `storage/logs/laravel.log`)
- **`vendor/`** — ไลบรารีทั้งหมดที่โหลดด้วย Composer (= `node_modules/`)
- **`resources/`** — หน้า View ของ Laravel (โปรเจกต์นี้ใช้ Vue 3 ที่ root จึงไม่ได้ใช้)
- **`tests/`** — สำหรับเขียน Automated Test ด้วย PHPUnit

---

## 5. Flow การทำงาน (หน้าบ้าน → หลังบ้าน → Supabase)

```text
[Vue 3 Frontend (พอร์ต 5173)]
   HomePage.vue / AdminDashboardPage.vue
        │  fetch('/api/...')
        ▼
[Vite Proxy (vite.config.js)]
   ส่งต่อ /api/* ไปที่ http://127.0.0.1:8000
        ▼
[Laravel Backend (backend/)]
   public/index.php
        → routes/api.php
        → auth:sanctum (ตรวจ Bearer Token เฉพาะ /api/admin/*)
        → Controller (ตรวจ Validation)
        → Model (Eloquent) / SupabaseStorageService
        ▼
[Supabase Cloud]
   PostgreSQL Database (7 ตาราง + users + personal_access_tokens)
   Storage Bucket (portfolio-media)
```

---

## 6. คำสั่ง Artisan & npm ที่ใช้บ่อย (Cheat Sheet)

```bash
# รันทั้ง Vue 3 (5173) และ Laravel API (8000) พร้อมกัน
npm run dev

# ดูรายการ API Route ทั้งหมดใน Laravel
php backend/artisan route:list --path=api

# รัน Migration สร้าง/อัปเดตตารางบน Supabase
php backend/artisan migrate

# รัน Seeder (เช่น หลังเปลี่ยน ADMIN_PASSWORD ใน backend/.env)
php backend/artisan db:seed

# ล้าง Cache Config หลังแก้ .env (หากค่าไม่อัปเดต)
php backend/artisan config:clear

# Build ฝั่ง Vue 3 สำหรับ Production
npm run build
```
