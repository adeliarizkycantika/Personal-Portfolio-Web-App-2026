<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $this->createDiagramFiles();

        $projects = [
            [
                'title' => 'Sweetbite Cookies',
                'summary' => 'Website katalog dan promosi produk cookies yang menampilkan informasi produk secara rapi dan menarik.',
                'description' => 'Sweetbite Cookies adalah project website yang dibuat untuk menampilkan produk cookies secara profesional. Website ini dapat digunakan sebagai media promosi, katalog produk, dan pengenalan brand kepada calon pelanggan.',
                'tech_stack' => ['Laravel', 'Blade', 'MariaDB', 'Docker'],
                'status' => 'completed',
                'progress' => 100,
                'featured' => true,
                'sort_order' => 1,
                'image_url' => null,
                'demo_url' => null,
                'repository_url' => 'https://github.com/adeliarizkycantika/Sweetbite_Cookies',
                'started_at' => now()->subMonths(2)->toDateString(),
                'finished_at' => now()->subMonth()->toDateString(),
                'diagram_type' => 'erd',
                'diagram_image' => 'project-diagrams/sweetbite-cookies-erd.svg',
                'diagram_description' => 'ERD Sweetbite Cookies menggambarkan struktur database untuk katalog produk cookies, kategori, pesanan, dan detail pesanan.',
            ],
            [
                'title' => 'ProjectM',
                'summary' => 'Project aplikasi web yang masih dalam tahap pengembangan dan digunakan untuk membangun fitur berbasis kebutuhan sistem.',
                'description' => 'ProjectM adalah project aplikasi web yang sedang dalam proses pengembangan. Project ini digunakan untuk menerapkan konsep pemrograman web, pengelolaan data, dan struktur aplikasi berbasis framework modern.',
                'tech_stack' => ['Laravel', 'Livewire', 'Blade', 'Filament V3', 'MariaDB'],
                'status' => 'in_progress',
                'progress' => 65,
                'featured' => true,
                'sort_order' => 2,
                'image_url' => null,
                'demo_url' => null,
                'repository_url' => 'https://github.com/adeliarizkycantika/projectm',
                'started_at' => now()->subWeeks(3)->toDateString(),
                'finished_at' => null,
                'diagram_type' => 'flowchart',
                'diagram_image' => 'project-diagrams/projectm-flowchart.svg',
                'diagram_description' => 'Flowchart ProjectM menjelaskan alur sistem mulai dari user membuka aplikasi, login, mengakses dashboard, mengelola data, menyimpan perubahan, sampai data ditampilkan ulang.',
            ],
            [
                'title' => 'Website Portofolio Personal',
                'summary' => 'Website portofolio responsif menggunakan Laravel, Livewire, Blade, Filament V3, dan MariaDB.',
                'description' => 'Project ini dibuat untuk memenuhi kebutuhan UTS Pemrograman Web. Website memiliki halaman Home/About, Showcase/Project, Contact, serta admin panel untuk mengelola konten secara dinamis.',
                'tech_stack' => ['Laravel', 'Livewire', 'Blade', 'Filament V3', 'MariaDB', 'Docker'],
                'status' => 'in_progress',
                'progress' => 90,
                'featured' => true,
                'sort_order' => 3,
                'image_url' => null,
                'demo_url' => null,
                'repository_url' => null,
                'started_at' => now()->toDateString(),
                'finished_at' => null,

                'diagram_type' => 'erd',
                'diagram_image' => '/images/diagrams/portfolio-erd.png',
                'diagram_description' => 'ERD ini menggambarkan struktur database project aplikasi meal plan, mulai dari users, foods, ingredients, meal_plans, meal_plan_items, shopping_list_items, sampai food_categories.',

                'diagram_title' => 'ERD Project Meal Plan',
                'diagram_png' => '/images/diagrams/portfolio-erd.png',
                'diagram_notes' => 'Diagram ERD ini menjelaskan relasi database pada project meal plan. Tabel users digunakan sebagai pemilik data, foods menyimpan daftar makanan, ingredients menyimpan bahan makanan, meal_plans menyimpan rencana makan, meal_plan_items menyimpan detail menu pada meal plan, shopping_list_items menyimpan daftar belanja, dan food_categories digunakan untuk mengelompokkan makanan.',
            ],
        ];

        foreach ($projects as $project) {
            $this->saveProject($project);
        }
    }

    private function saveProject(array $project): void
    {
        $slug = Str::slug($project['title']);

        $payload = [
            'title' => $project['title'],
            'slug' => $slug,
            'summary' => $project['summary'],
            'description' => $project['description'],
            'tech_stack' => json_encode($project['tech_stack']),
            'status' => $project['status'],
            'progress' => $project['progress'],
            'featured' => $project['featured'],
            'sort_order' => $project['sort_order'],
            'image_url' => $project['image_url'],
            'demo_url' => $project['demo_url'],
            'repository_url' => $project['repository_url'],
            'started_at' => $project['started_at'],
            'finished_at' => $project['finished_at'],
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('projects', 'diagram_type')) {
            $payload['diagram_type'] = $project['diagram_type'];
        }

        if (Schema::hasColumn('projects', 'diagram_image')) {
            $payload['diagram_image'] = $project['diagram_image'];
        }

        if (Schema::hasColumn('projects', 'diagram_description')) {
            $payload['diagram_description'] = $project['diagram_description'];
        }

        $exists = DB::table('projects')
            ->where('slug', $slug)
            ->exists();

        if (! $exists) {
            $payload['created_at'] = now();
        }

        DB::table('projects')->updateOrInsert(
            ['slug' => $slug],
            $payload
        );
    }

    private function createDiagramFiles(): void
    {
        Storage::disk('public')->put(
            'project-diagrams/sweetbite-cookies-erd.svg',
            $this->sweetbiteCookiesErdSvg()
        );

        Storage::disk('public')->put(
            'project-diagrams/projectm-flowchart.svg',
            $this->projectMFlowchartSvg()
        );

        Storage::disk('public')->put(
            'project-diagrams/portfolio-erd.svg',
            $this->portfolioErdSvg()
        );
    }

    private function sweetbiteCookiesErdSvg(): string
    {
        return <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="720" viewBox="0 0 1200 720">
    <rect width="1200" height="720" fill="#f8fafc"/>
    <rect x="40" y="34" width="1120" height="652" rx="28" fill="#ffffff" stroke="#dbeafe" stroke-width="3"/>
    <text x="600" y="88" text-anchor="middle" font-family="Arial, sans-serif" font-size="32" font-weight="700" fill="#0f172a">ERD Sweetbite Cookies</text>
    <text x="600" y="122" text-anchor="middle" font-family="Arial, sans-serif" font-size="16" fill="#64748b">Rancangan database katalog produk cookies dan pesanan</text>

    <defs>
        <style>
            .box { fill: #ffffff; stroke: #2563eb; stroke-width: 3; }
            .head { fill: #2563eb; }
            .title { fill: #ffffff; font: bold 18px Arial, sans-serif; }
            .field { fill: #334155; font: 15px Arial, sans-serif; }
            .line { stroke: #94a3b8; stroke-width: 3; fill: none; marker-end: url(#arrow); }
            .label { fill: #475569; font: bold 13px Arial, sans-serif; }
        </style>
        <marker id="arrow" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse">
            <path d="M 0 0 L 10 5 L 0 10 z" fill="#94a3b8"/>
        </marker>
    </defs>

    <g>
        <rect class="box" x="90" y="180" width="230" height="160" rx="16"/>
        <rect class="head" x="90" y="180" width="230" height="46" rx="16"/>
        <text class="title" x="205" y="209" text-anchor="middle">users</text>
        <text class="field" x="114" y="257">id (PK)</text>
        <text class="field" x="114" y="284">name</text>
        <text class="field" x="114" y="311">email</text>
        <text class="field" x="114" y="338">password</text>
    </g>

    <g>
        <rect class="box" x="485" y="170" width="230" height="170" rx="16"/>
        <rect class="head" x="485" y="170" width="230" height="46" rx="16"/>
        <text class="title" x="600" y="199" text-anchor="middle">products</text>
        <text class="field" x="509" y="247">id (PK)</text>
        <text class="field" x="509" y="274">category_id (FK)</text>
        <text class="field" x="509" y="301">name</text>
        <text class="field" x="509" y="328">price</text>
    </g>

    <g>
        <rect class="box" x="860" y="180" width="230" height="150" rx="16"/>
        <rect class="head" x="860" y="180" width="230" height="46" rx="16"/>
        <text class="title" x="975" y="209" text-anchor="middle">categories</text>
        <text class="field" x="884" y="257">id (PK)</text>
        <text class="field" x="884" y="284">name</text>
        <text class="field" x="884" y="311">description</text>
    </g>

    <g>
        <rect class="box" x="300" y="455" width="230" height="160" rx="16"/>
        <rect class="head" x="300" y="455" width="230" height="46" rx="16"/>
        <text class="title" x="415" y="484" text-anchor="middle">orders</text>
        <text class="field" x="324" y="532">id (PK)</text>
        <text class="field" x="324" y="559">user_id (FK)</text>
        <text class="field" x="324" y="586">total_price</text>
        <text class="field" x="324" y="613">status</text>
    </g>

    <g>
        <rect class="box" x="690" y="445" width="250" height="180" rx="16"/>
        <rect class="head" x="690" y="445" width="250" height="46" rx="16"/>
        <text class="title" x="815" y="474" text-anchor="middle">order_items</text>
        <text class="field" x="714" y="522">id (PK)</text>
        <text class="field" x="714" y="549">order_id (FK)</text>
        <text class="field" x="714" y="576">product_id (FK)</text>
        <text class="field" x="714" y="603">quantity</text>
        <text class="field" x="714" y="630">subtotal</text>
    </g>

    <path class="line" d="M 320 260 C 370 260, 380 535, 300 535"/>
    <text class="label" x="338" y="398">1 user memiliki banyak order</text>

    <path class="line" d="M 530 535 C 590 535, 630 535, 690 535"/>
    <text class="label" x="565" y="518">1 order banyak item</text>

    <path class="line" d="M 815 445 C 790 350, 735 280, 715 260"/>
    <text class="label" x="770" y="390">item mengambil product</text>

    <path class="line" d="M 860 255 C 805 255, 770 255, 715 255"/>
    <text class="label" x="760" y="235">category memiliki product</text>
</svg>
SVG;
    }

    private function projectMFlowchartSvg(): string
    {
        return <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="720" viewBox="0 0 1200 720">
    <rect width="1200" height="720" fill="#f8fafc"/>
    <rect x="40" y="34" width="1120" height="652" rx="28" fill="#ffffff" stroke="#dbeafe" stroke-width="3"/>
    <text x="600" y="88" text-anchor="middle" font-family="Arial, sans-serif" font-size="32" font-weight="700" fill="#0f172a">Flowchart Sistem ProjectM</text>
    <text x="600" y="122" text-anchor="middle" font-family="Arial, sans-serif" font-size="16" fill="#64748b">Alur utama penggunaan aplikasi dari login sampai pengelolaan data</text>

    <defs>
        <style>
            .process { fill: #eff6ff; stroke: #2563eb; stroke-width: 3; }
            .decision { fill: #fff7ed; stroke: #f97316; stroke-width: 3; }
            .start { fill: #dcfce7; stroke: #16a34a; stroke-width: 3; }
            .end { fill: #fee2e2; stroke: #ef4444; stroke-width: 3; }
            .text { fill: #0f172a; font: bold 17px Arial, sans-serif; }
            .small { fill: #475569; font: 13px Arial, sans-serif; }
            .arrow { stroke: #94a3b8; stroke-width: 3; fill: none; marker-end: url(#arrow); }
        </style>
        <marker id="arrow" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse">
            <path d="M 0 0 L 10 5 L 0 10 z" fill="#94a3b8"/>
        </marker>
    </defs>

    <rect class="start" x="500" y="160" width="200" height="60" rx="30"/>
    <text class="text" x="600" y="197" text-anchor="middle">Start</text>

    <path class="arrow" d="M600 220 L600 265"/>

    <rect class="process" x="450" y="265" width="300" height="72" rx="18"/>
    <text class="text" x="600" y="294" text-anchor="middle">User Membuka Aplikasi</text>
    <text class="small" x="600" y="318" text-anchor="middle">Halaman utama ditampilkan</text>

    <path class="arrow" d="M600 337 L600 380"/>

    <polygon class="decision" points="600,380 755,455 600,530 445,455"/>
    <text class="text" x="600" y="448" text-anchor="middle">Sudah Login?</text>
    <text class="small" x="600" y="473" text-anchor="middle">Validasi session user</text>

    <path class="arrow" d="M445 455 C355 455 330 350 420 310"/>
    <text class="small" x="365" y="410">Tidak</text>

    <rect class="process" x="180" y="255" width="240" height="92" rx="18"/>
    <text class="text" x="300" y="292" text-anchor="middle">Login User</text>
    <text class="small" x="300" y="317" text-anchor="middle">Input email dan password</text>

    <path class="arrow" d="M420 301 L450 301"/>

    <path class="arrow" d="M755 455 L840 455"/>
    <text class="small" x="790" y="438">Ya</text>

    <rect class="process" x="840" y="410" width="240" height="92" rx="18"/>
    <text class="text" x="960" y="447" text-anchor="middle">Dashboard</text>
    <text class="small" x="960" y="472" text-anchor="middle">Menampilkan data utama</text>

    <path class="arrow" d="M960 502 L960 560"/>

    <rect class="process" x="805" y="560" width="310" height="72" rx="18"/>
    <text class="text" x="960" y="589" text-anchor="middle">Kelola Data Project</text>
    <text class="small" x="960" y="613" text-anchor="middle">Tambah, edit, hapus, update progress</text>

    <path class="arrow" d="M805 596 L610 596"/>

    <rect class="process" x="350" y="560" width="260" height="72" rx="18"/>
    <text class="text" x="480" y="589" text-anchor="middle">Simpan Perubahan</text>
    <text class="small" x="480" y="613" text-anchor="middle">Data masuk ke database</text>

    <path class="arrow" d="M350 596 L230 596"/>

    <rect class="end" x="80" y="560" width="150" height="72" rx="30"/>
    <text class="text" x="155" y="603" text-anchor="middle">End</text>
</svg>
SVG;
    }

    private function portfolioErdSvg(): string
    {
        return <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="720" viewBox="0 0 1200 720">
    <rect width="1200" height="720" fill="#f8fafc"/>
    <rect x="40" y="34" width="1120" height="652" rx="28" fill="#ffffff" stroke="#dbeafe" stroke-width="3"/>
    <text x="600" y="88" text-anchor="middle" font-family="Arial, sans-serif" font-size="32" font-weight="700" fill="#0f172a">ERD Website Portofolio Personal</text>
    <text x="600" y="122" text-anchor="middle" font-family="Arial, sans-serif" font-size="16" fill="#64748b">Rancangan database portfolio dinamis dengan Filament Admin Panel</text>

    <defs>
        <style>
            .box { fill: #ffffff; stroke: #2563eb; stroke-width: 3; }
            .head { fill: #2563eb; }
            .title { fill: #ffffff; font: bold 18px Arial, sans-serif; }
            .field { fill: #334155; font: 15px Arial, sans-serif; }
            .line { stroke: #94a3b8; stroke-width: 3; fill: none; marker-end: url(#arrow); }
            .label { fill: #475569; font: bold 13px Arial, sans-serif; }
        </style>
        <marker id="arrow" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse">
            <path d="M 0 0 L 10 5 L 0 10 z" fill="#94a3b8"/>
        </marker>
    </defs>

    <g>
        <rect class="box" x="80" y="175" width="240" height="180" rx="16"/>
        <rect class="head" x="80" y="175" width="240" height="46" rx="16"/>
        <text class="title" x="200" y="204" text-anchor="middle">profiles</text>
        <text class="field" x="104" y="250">id (PK)</text>
        <text class="field" x="104" y="277">name</text>
        <text class="field" x="104" y="304">headline</text>
        <text class="field" x="104" y="331">email, phone, location</text>
    </g>

    <g>
        <rect class="box" x="480" y="165" width="240" height="195" rx="16"/>
        <rect class="head" x="480" y="165" width="240" height="46" rx="16"/>
        <text class="title" x="600" y="194" text-anchor="middle">projects</text>
        <text class="field" x="504" y="240">id (PK)</text>
        <text class="field" x="504" y="267">title, slug</text>
        <text class="field" x="504" y="294">status, progress</text>
        <text class="field" x="504" y="321">diagram_type</text>
        <text class="field" x="504" y="348">diagram_image</text>
    </g>

    <g>
        <rect class="box" x="870" y="175" width="240" height="160" rx="16"/>
        <rect class="head" x="870" y="175" width="240" height="46" rx="16"/>
        <text class="title" x="990" y="204" text-anchor="middle">skills</text>
        <text class="field" x="894" y="250">id (PK)</text>
        <text class="field" x="894" y="277">name</text>
        <text class="field" x="894" y="304">category</text>
        <text class="field" x="894" y="331">level</text>
    </g>

    <g>
        <rect class="box" x="280" y="455" width="260" height="175" rx="16"/>
        <rect class="head" x="280" y="455" width="260" height="46" rx="16"/>
        <text class="title" x="410" y="484" text-anchor="middle">contact_messages</text>
        <text class="field" x="304" y="532">id (PK)</text>
        <text class="field" x="304" y="559">name, email</text>
        <text class="field" x="304" y="586">subject</text>
        <text class="field" x="304" y="613">message, read_at</text>
    </g>

    <g>
        <rect class="box" x="680" y="455" width="240" height="160" rx="16"/>
        <rect class="head" x="680" y="455" width="240" height="46" rx="16"/>
        <text class="title" x="800" y="484" text-anchor="middle">users</text>
        <text class="field" x="704" y="532">id (PK)</text>
        <text class="field" x="704" y="559">name</text>
        <text class="field" x="704" y="586">email</text>
        <text class="field" x="704" y="613">password, role</text>
    </g>

    <path class="line" d="M320 260 C390 260 410 250 480 250"/>
    <text class="label" x="350" y="238">portfolio menampilkan project</text>

    <path class="line" d="M720 250 C780 250 810 250 870 250"/>
    <text class="label" x="750" y="228">portfolio menampilkan skill</text>

    <path class="line" d="M200 355 C210 455 230 540 280 540"/>
    <text class="label" x="142" y="442">visitor kirim contact</text>

    <path class="line" d="M800 455 C805 390 730 350 690 360"/>
    <text class="label" x="735" y="410">admin kelola data</text>
</svg>
SVG;
    }
}