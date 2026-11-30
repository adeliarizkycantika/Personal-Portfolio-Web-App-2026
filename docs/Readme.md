
<!-- ================================================== -->
<!--                       HEADER                       -->
<!-- ================================================== -->

<p align="center">
  <img width="100%" src="https://capsule-render.vercel.app/api?type=waving&color=0:211B35,50:71539D,100:B49AD8&height=240&section=header&text=Personal%20Portfolio&fontSize=44&fontColor=FFFFFF&fontAlignY=35&desc=Dynamic%20Portfolio%20Web%20Application&descSize=19&descAlignY=55" alt="Personal Portfolio Banner"/>
</p>

<h2 align="center">Personal Portfolio Web Application 2026</h2>

<p align="center">
  Full Stack Web Development • Personal Branding • Content Management
</p>

<h3 align="center">Ujian Tengah Semester — Pemrograman Web</h3>

<p align="center">
  <strong>Nama:</strong> Adelia Rizky Cantika<br/>
  <strong>NIM:</strong> 20240801059<br/>
  <strong>Program Studi:</strong> Teknik Informatika<br/>
  <strong>Universitas:</strong> Universitas Esa Unggul<br/>
  <strong>Tahun:</strong> 2026
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white"/>
  <img src="https://img.shields.io/badge/Filament-v3-F59E0B?style=for-the-badge"/>
  <img src="https://img.shields.io/badge/Livewire-Frontend-FB70A9?style=for-the-badge&logo=livewire&logoColor=white"/>
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white"/>
  <img src="https://img.shields.io/badge/MariaDB-10.11-003545?style=for-the-badge&logo=mariadb&logoColor=white"/>
  <img src="https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white"/>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Project-Academic%20Assessment-71539D?style=flat-square"/>
  <img src="https://img.shields.io/badge/Type-Personal%20Portfolio-9575CD?style=flat-square"/>
  <img src="https://img.shields.io/badge/Year-2026-71539D?style=flat-square"/>
  <img src="https://img.shields.io/badge/Environment-Local%20Development-9575CD?style=flat-square"/>
</p>

<p align="center">
  <a href="#tentang-project">Tentang Project</a> •
  <a href="#fitur-aplikasi">Fitur Aplikasi</a> •
  <a href="#arsitektur-sistem">Arsitektur</a> •
  <a href="#database-management">Database</a> •
  <a href="#teknologi-dan-tools">Teknologi</a> •
  <a href="#status-project">Status Project</a>
</p>

---

<!-- ================================================== -->
<!--                    ABOUT PROJECT                   -->
<!-- ================================================== -->

## Tentang Project

**Personal Portfolio Web Application 2026** merupakan aplikasi berbasis web yang dikembangkan sebagai bagian dari penilaian Ujian Tengah Semester (UTS).

Project ini berfokus pada pengembangan website portofolio pribadi yang memiliki struktur frontend untuk pengunjung dan backend berupa panel administrasi untuk mengelola konten.

Website dirancang untuk menampilkan profil pribadi, kemampuan, pengalaman project, dokumentasi pengembangan, serta menyediakan halaman kontak.

Berbeda dengan website portofolio statis, aplikasi ini menggunakan database relasional dan Filament Admin Panel sebagai sarana pengelolaan informasi secara dinamis.

Pengembangan dilakukan menggunakan Laravel, Livewire, Blade, dan MariaDB dalam lingkungan lokal berbasis Docker Compose dan Nginx.

| Informasi | Keterangan |
| :--- | :--- |
| Nama Project | Personal Portfolio Web Application |
| Kategori | Academic Project |
| Jenis Penugasan | Ujian Tengah Semester (UTS) |
| Tahun | 2026 |
| Program Studi | Teknik Informatika |
| Universitas | Universitas Esa Unggul |
| Application Type | Dynamic Personal Portfolio |
| Framework | Laravel 12 |
| Frontend | Blade dan Livewire |
| Backend | Laravel dan Filament 3 |
| Database | MariaDB 10.11 |
| Environment | Local Development |
| Local Domain | `https://uts.test` |

---

<!-- ================================================== -->
<!--                   PROJECT OBJECTIVES               -->
<!-- ================================================== -->

## Tujuan Pengembangan

- Mengembangkan website portofolio pribadi berbasis database.
- Mempelajari integrasi frontend dan backend menggunakan Laravel.
- Mengembangkan halaman web menggunakan Blade dan Livewire.
- Membangun panel administrasi menggunakan Filament.
- Mengelola informasi profil dan kemampuan secara dinamis.
- Mengelola dokumentasi project dan media pendukung.
- Mempelajari upload gambar dan pengelolaan file.
- Mengembangkan struktur pengelolaan pesan kontak.
- Mempelajari routing dan penggunaan slug pada halaman detail.
- Memahami database relasional, migration, dan seeder.
- Mengelola lingkungan pengembangan menggunakan Docker Compose.

---

<!-- ================================================== -->
<!--                    APPLICATION FEATURES            -->
<!-- ================================================== -->

## Fitur Aplikasi

Aplikasi memiliki dua bagian utama, yaitu halaman website untuk pengunjung dan panel administrasi untuk pengelolaan konten.

### 01 — Frontend Website

<p>
  <img src="https://img.shields.io/badge/Frontend-Blade-71539D?style=flat-square"/>
  <img src="https://img.shields.io/badge/Frontend-Livewire-9575CD?style=flat-square"/>
</p>

| Halaman | Route | Fungsi |
| :--- | :--- | :--- |
| Home | `/` | Halaman utama portofolio. |
| Projects | `/projects` | Menampilkan daftar project. |
| Project Detail | `/projects/{project:slug}` | Menampilkan detail project berdasarkan slug. |
| Contact | `/contact` | Menyediakan halaman kontak. |

Struktur halaman menggunakan Blade View dan routing menuju komponen Livewire.

---

### 02 — Profile Management

<p>
  <img src="https://img.shields.io/badge/Module-Profile%20Management-71539D?style=flat-square"/>
</p>

Modul pengelolaan informasi profil pribadi melalui Filament Admin Panel.

| Field | Fungsi |
| :--- | :--- |
| Name | Nama pemilik portofolio. |
| Headline | Judul atau deskripsi profesional. |
| Bio | Deskripsi profil pribadi. |
| Email | Informasi email. |
| Phone | Informasi nomor telepon. |
| Location | Informasi lokasi. |
| Avatar Image | Upload foto profil. |
| GitHub URL | Tautan GitHub. |
| LinkedIn URL | Tautan LinkedIn. |
| Website URL | Tautan website. |

**Komponen utama:**

- `Profile.php`
- `ProfileController.php`
- `ProfileResource.php`
- `ProfileSeeder.php`
- `ProfilePolicy.php`

---

### 03 — Skill Management

<p>
  <img src="https://img.shields.io/badge/Module-Skill%20Management-9575CD?style=flat-square"/>
</p>

Modul pengelolaan informasi kemampuan yang digunakan untuk mendukung konten portofolio.

| Field | Fungsi |
| :--- | :--- |
| Name | Nama kemampuan. |
| Category | Kategori kemampuan. |
| Level | Tingkat kemampuan. |
| Sort Order | Urutan tampilan. |

**Komponen utama:**

- `Skill.php`
- `SkillController.php`
- `SkillResource.php`
- `SkillSeeder.php`
- `SkillPolicy.php`

---

### 04 — Project Management

<p>
  <img src="https://img.shields.io/badge/Module-Project%20Management-71539D?style=flat-square"/>
  <img src="https://img.shields.io/badge/Feature-Dynamic%20Content-9575CD?style=flat-square"/>
</p>

Modul pengelolaan informasi project yang menjadi bagian utama dari website portofolio.

| Field | Fungsi |
| :--- | :--- |
| Title | Judul project. |
| Slug | Identitas URL halaman detail. |
| Summary | Ringkasan project. |
| Description | Deskripsi lengkap project. |
| Project Image | Upload gambar project. |
| Status | Status pengembangan project. |
| Progress | Persentase perkembangan project. |
| Featured | Penanda project unggulan. |
| Sort Order | Urutan tampilan project. |
| Demo URL | Tautan demonstrasi aplikasi. |
| Repository URL | Tautan repository source code. |
| Started At | Tanggal mulai project. |
| Finished At | Tanggal selesai project. |

**Komponen utama:**

- `Project.php`
- `ProjectController.php`
- `ProjectResource.php`
- `ProjectSeeder.php`
- `ProjectPolicy.php`

---

### 05 — Project Diagram Management

<p>
  <img src="https://img.shields.io/badge/Feature-ERD-71539D?style=flat-square"/>
  <img src="https://img.shields.io/badge/Feature-Flowchart-9575CD?style=flat-square"/>
  <img src="https://img.shields.io/badge/Feature-Media%20Upload-71539D?style=flat-square"/>
</p>

Project Resource menyediakan field untuk pengelolaan dokumentasi visual yang dapat mendukung penjelasan project.

| Field | Fungsi |
| :--- | :--- |
| Diagram Title | Judul dokumentasi diagram. |
| ERD Image | Upload gambar Entity Relationship Diagram. |
| Flowchart Image | Upload gambar flowchart. |
| Diagram Notes | Catatan atau penjelasan diagram. |

Komponen ini mendukung dokumentasi perancangan sistem dan visualisasi alur aplikasi pada portofolio.

---

### 06 — Contact Message Management

<p>
  <img src="https://img.shields.io/badge/Module-Contact%20Messages-9575CD?style=flat-square"/>
</p>

Modul pengelolaan pesan kontak melalui struktur database dan Filament Resource.

| Field | Fungsi |
| :--- | :--- |
| Name | Nama pengirim pesan. |
| Email | Email pengirim. |
| Subject | Subjek pesan. |
| Message | Isi pesan. |

**Komponen utama:**

- `ContactMessage.php`
- `ContactMessageController.php`
- `ContactMessageResource.php`
- `ContactMessageSeeder.php`
- `ContactMessagePolicy.php`

Alur pengiriman pesan dari halaman pengunjung masih memerlukan verifikasi melalui pengujian aplikasi.

---

### 07 — User Management

<p>
  <img src="https://img.shields.io/badge/Module-User%20Management-71539D?style=flat-square"/>
  <img src="https://img.shields.io/badge/Concept-Authorization-9575CD?style=flat-square"/>
</p>

Modul pengelolaan akun pengguna dan struktur otorisasi aplikasi.

Komponen yang teridentifikasi meliputi:

- Pengelolaan nama pengguna.
- Pengelolaan email.
- Pengelolaan foto akun.
- Field password dan konfirmasi password.
- Pemilihan role pengguna.
- Pengaturan profil akun.
- Authorization Policy.
- Widget informasi aktivitas akses.

Efektivitas autentikasi dan pembagian hak akses belum diverifikasi melalui pengujian menyeluruh.

---

<!-- ================================================== -->
<!--                    APPLICATION WORKFLOW            -->
<!-- ================================================== -->

## Alur Konseptual Aplikasi

### Alur Pengunjung

```mermaid
flowchart TD
    A[Visitor] --> B[Home Page]
    B --> C[Projects Page]
    B --> D[Contact Page]
    C --> E[Project Detail]
    E --> F[Project Information]
    E --> G[Project Diagrams]
    D -.-> H[Contact Message]

    classDef user fill:#211B35,color:#ffffff,stroke:#211B35
    classDef page fill:#71539D,color:#ffffff,stroke:#71539D
    classDef content fill:#D8C4EF,color:#211B35,stroke:#71539D

    class A user
    class B,C,D,E page
    class F,G,H content
```

### Alur Pengelolaan Konten

```mermaid
flowchart TD
    A[Administrator] --> B[Filament Admin Panel]
    B --> C[Profile Management]
    B --> D[Skill Management]
    B --> E[Project Management]
    B --> F[Contact Messages]
    B --> G[User Management]

    C --> H[(MariaDB)]
    D --> H
    E --> H
    F --> H
    G --> H

    H -.-> I[Portfolio Website]

    classDef user fill:#211B35,color:#ffffff,stroke:#211B35
    classDef system fill:#71539D,color:#ffffff,stroke:#71539D
    classDef module fill:#9575CD,color:#ffffff,stroke:#9575CD
    classDef database fill:#D8C4EF,color:#211B35,stroke:#71539D

    class A user
    class B,I system
    class C,D,E,F,G module
    class H database
```

Diagram menggambarkan alur konseptual berdasarkan struktur aplikasi, bukan hasil pengujian seluruh fungsi secara langsung.

---

<!-- ================================================== -->
<!--                    DATABASE MANAGEMENT             -->
<!-- ================================================== -->

## Database Management

<p>
  <img src="https://img.shields.io/badge/MariaDB-10.11-003545?style=for-the-badge&logo=mariadb&logoColor=white"/>
  <img src="https://img.shields.io/badge/Database-Relational-71539D?style=for-the-badge"/>
</p>

MariaDB digunakan sebagai database utama pada konfigurasi Laravel untuk menyimpan data profil, kemampuan, project, pesan kontak, dan akun pengguna.

### Struktur Tabel

| Tabel | Fungsi |
| :--- | :--- |
| `profiles` | Menyimpan informasi profil pribadi. |
| `skills` | Menyimpan informasi kemampuan. |
| `projects` | Menyimpan informasi project dan dokumentasi pendukung. |
| `contact_messages` | Menyimpan pesan kontak. |
| `users` | Menyimpan data akun pengguna. |
| Permission Tables | Struktur role dan permission. |
| Activity Log Tables | Struktur pencatatan aktivitas. |
| Cache Tables | Pengelolaan cache aplikasi. |
| Jobs Tables | Pengelolaan antrean pekerjaan. |

### Gambaran Model Data

```mermaid
flowchart TD
    A[Portfolio Application] --> B[(profiles)]
    A --> C[(skills)]
    A --> D[(projects)]
    A --> E[(contact_messages)]
    A --> F[(users)]
    A --> G[(Permission Tables)]
    A --> H[(Activity Log)]

    classDef app fill:#71539D,color:#ffffff,stroke:#71539D
    classDef database fill:#D8C4EF,color:#211B35,stroke:#71539D

    class A app
    class B,C,D,E,F,G,H database
```

Diagram tersebut merupakan gambaran kelompok data aplikasi, bukan ERD final yang menunjukkan relasi foreign key.

### Database Migration

Migration yang teridentifikasi mencakup:

- Pembuatan tabel profiles.
- Pembuatan tabel skills.
- Pembuatan tabel projects.
- Pembuatan tabel contact messages.
- Penambahan field dokumentasi diagram.
- Penambahan field gambar ERD dan flowchart.
- Penambahan field upload gambar profil dan project.
- Struktur permission dan activity log.

### Database Seeder

```text
database/seeders/
├── DatabaseSeeder.php
├── UserSeeder.php
├── RoleSeeder.php
├── ProfileSeeder.php
├── SkillSeeder.php
├── ProjectSeeder.php
└── ContactMessageSeeder.php
```

Seeder merupakan komponen untuk menyiapkan data awal aplikasi pada lingkungan pengembangan.

---

<!-- ================================================== -->
<!--                   ADMIN PANEL                      -->
<!-- ================================================== -->

## Filament Admin Panel

<p>
  <img src="https://img.shields.io/badge/Filament-v3-F59E0B?style=for-the-badge"/>
  <img src="https://img.shields.io/badge/Backend-Content%20Management-71539D?style=for-the-badge"/>
</p>

Filament digunakan sebagai framework pengembangan panel administrasi untuk mengelola informasi yang menjadi bagian dari website portofolio.

| Resource | Fokus Pengelolaan |
| :--- | :--- |
| ProfileResource | Informasi profil pribadi. |
| SkillResource | Informasi kemampuan. |
| ProjectResource | Informasi project dan media. |
| ContactMessageResource | Pesan kontak. |
| UserResource | Akun pengguna. |

Setiap resource memiliki halaman List, Create, dan Edit yang teridentifikasi pada source code.

Komponen tambahan:

- `AdminPanelProvider.php`
- `LatestAccessLogs.php`
- `EditProfile.php`
- Authorization Policies
- Role Seeder

---

<!-- ================================================== -->
<!--                    SYSTEM ARCHITECTURE             -->
<!-- ================================================== -->

## Arsitektur Sistem

```mermaid
flowchart TD
    A[Web Browser] -->|HTTPS uts.test| B[Nginx]

    subgraph DOCKER["Docker Compose Environment"]
        B --> C[PHP 8.3-FPM]
        C --> D[Laravel 12]

        D --> E[Blade and Livewire]
        D --> F[Filament Admin Panel]

        E --> G[Portfolio Pages]
        F --> H[Content Management]

        D --> I[(MariaDB 10.11)]
    end

    classDef client fill:#211B35,color:#ffffff,stroke:#211B35
    classDef server fill:#71539D,color:#ffffff,stroke:#71539D
    classDef app fill:#9575CD,color:#ffffff,stroke:#9575CD
    classDef database fill:#D8C4EF,color:#211B35,stroke:#71539D

    class A client
    class B,C server
    class D,E,F,G,H app
    class I database
```

Arsitektur konseptual disusun berdasarkan konfigurasi Docker dan struktur source code aplikasi.

### Docker Containers

| Container | Teknologi | Fungsi |
| :--- | :--- | :--- |
| `uts_php` | PHP 8.3-FPM | Application runtime. |
| `uts_nginx` | Nginx | Web server. |
| `uts_db` | MariaDB 10.11 | Database utama. |

Daftar container menunjukkan konfigurasi layanan, bukan status runtime saat ini.

---

<!-- ================================================== -->
<!--                    LOCAL DEVELOPMENT               -->
<!-- ================================================== -->

## Local Development Environment

<p>
  <img src="https://img.shields.io/badge/Environment-Local%20Development-71539D?style=for-the-badge"/>
  <img src="https://img.shields.io/badge/Domain-uts.test-9575CD?style=for-the-badge"/>
  <img src="https://img.shields.io/badge/Protocol-HTTPS-71539D?style=for-the-badge"/>
</p>

| Komponen | Konfigurasi |
| :--- | :--- |
| APP_ENV | local |
| APP_URL | `https://uts.test` |
| ASSET_URL | `https://uts.test` |
| Nginx Server Name | `uts.test` |
| Database Connection | mariadb |
| Application Runtime | PHP-FPM |
| Containerization | Docker Compose |

### Local Application Access

```text
https://uts.test
```

Domain tersebut merupakan alamat pengembangan lokal dan bukan alamat website publik.

Akses membutuhkan konfigurasi domain lokal, sertifikat HTTPS, dependency aplikasi, dan layanan Docker yang sesuai.

---

<!-- ================================================== -->
<!--                    PROJECT STRUCTURE               -->
<!-- ================================================== -->

## Struktur Project

```text
uts/
│
├── db/
│   └── conf.d/
│
├── docs/
├── nginx/
│   └── default.conf
│
├── php/
│   └── Dockerfile
│
├── src/
│   ├── app/
│   │   ├── Models/
│   │   │   ├── Profile.php
│   │   │   ├── Skill.php
│   │   │   ├── Project.php
│   │   │   ├── ContactMessage.php
│   │   │   └── User.php
│   │   │
│   │   ├── Http/
│   │   │   └── Controllers/
│   │   │
│   │   ├── Filament/
│   │   │   ├── Admin/
│   │   │   │   ├── Resources/
│   │   │   │   └── Widgets/
│   │   │   └── Pages/
│   │   │
│   │   ├── Policies/
│   │   └── Providers/
│   │
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   │
│   ├── resources/
│   │   └── views/
│   │       ├── layouts/
│   │       └── livewire/
│   │           ├── home-page.blade.php
│   │           ├── projects-page.blade.php
│   │           ├── project-detail-page.blade.php
│   │           └── contact-page.blade.php
│   │
│   ├── routes/
│   │   ├── web.php
│   │   ├── api.php
│   │   └── console.php
│   │
│   └── composer.json
│
├── .gitignore
├── docker-compose.yml
└── README.md
```

Struktur tersebut merupakan ringkasan folder dan file yang relevan dengan pengembangan aplikasi. File konfigurasi sensitif dan data runtime tidak dirinci.

<p>
  <a href="./src/app">
    <img src="https://img.shields.io/badge/Source%20Code-Application-71539D?style=for-the-badge&logo=github&logoColor=white"/>
  </a>
  <a href="./src/app/Filament">
    <img src="https://img.shields.io/badge/Backend-Filament-9575CD?style=for-the-badge"/>
  </a>
  <a href="./src/resources/views/livewire">
    <img src="https://img.shields.io/badge/Frontend-Livewire%20Views-71539D?style=for-the-badge"/>
  </a>
</p>

---

<!-- ================================================== -->
<!--                    TECHNOLOGY STACK                -->
<!-- ================================================== -->

## Teknologi dan Tools

### Backend Development

<p>
  <img src="https://skillicons.dev/icons?i=php,laravel"/>
</p>

<p>
  <img src="https://img.shields.io/badge/PHP-8.3-71539D?style=flat-square&logo=php&logoColor=white"/>
  <img src="https://img.shields.io/badge/Laravel-12-9575CD?style=flat-square&logo=laravel&logoColor=white"/>
  <img src="https://img.shields.io/badge/Filament-v3-F59E0B?style=flat-square"/>
</p>

### Frontend Development

<p>
  <img src="https://skillicons.dev/icons?i=html,css,js"/>
</p>

<p>
  <img src="https://img.shields.io/badge/Blade-Template%20Engine-71539D?style=flat-square"/>
  <img src="https://img.shields.io/badge/Livewire-Dynamic%20Components-9575CD?style=flat-square&logo=livewire&logoColor=white"/>
</p>

### Database Management

<p>
  <img src="https://img.shields.io/badge/MariaDB-10.11-003545?style=for-the-badge&logo=mariadb&logoColor=white"/>
  <img src="https://img.shields.io/badge/SQL-71539D?style=for-the-badge"/>
</p>

### Server dan Containerization

<p>
  <img src="https://skillicons.dev/icons?i=docker,nginx"/>
</p>

### Development Tools

<p>
  <img src="https://skillicons.dev/icons?i=vscode,git,github"/>
</p>

### Technology Requirements

| Teknologi | Versi atau Persyaratan |
| :--- | :--- |
| PHP Requirement | ^8.2 |
| PHP Docker Runtime | 8.3-FPM |
| Laravel | ^12.0 |
| Filament | ^3.3 |
| MariaDB | 10.11 |
| Livewire | Komponen frontend |
| Blade | Laravel Template Engine |
| Nginx | Web Server |
| Docker Compose | Containerization |

---

<!-- ================================================== -->
<!--                    DEVELOPMENT HISTORY             -->
<!-- ================================================== -->

## Riwayat Pengembangan

Berdasarkan migration dan riwayat commit yang teridentifikasi, project mengalami beberapa tahap pengembangan.

| Periode | Pengembangan |
| :--- | :--- |
| Mei 2026 | Struktur data profil, skill, project, dan pesan kontak. |
| Mei 2026 | Penambahan field dokumentasi diagram project. |
| Mei 2026 | Penambahan field gambar diagram. |
| Juli 2026 | Penambahan field upload media profil dan project. |

Riwayat commit juga menunjukkan pembaruan tampilan portofolio dan penambahan field upload media.

---

<!-- ================================================== -->
<!--                    LEARNING OUTCOMES               -->
<!-- ================================================== -->

## Kompetensi yang Dikembangkan

| Bidang | Fokus Pembelajaran |
| :--- | :--- |
| Full Stack Development | Integrasi frontend dan backend. |
| Backend Development | Pengembangan aplikasi Laravel. |
| Frontend Development | Blade dan Livewire. |
| Content Management | Pengelolaan konten melalui Filament. |
| CRUD Operations | Pengelolaan informasi portofolio. |
| Database Management | Migration, Seeder, dan database relasional. |
| Media Management | Field upload foto dan gambar project. |
| Dynamic Routing | Halaman detail berdasarkan slug. |
| Authorization | Role, Permission, dan Policy. |
| System Documentation | Dokumentasi ERD dan flowchart. |
| Containerization | Lingkungan pengembangan Docker. |
| Version Control | Git dan GitHub. |

---

<!-- ================================================== -->
<!--                    APPLICATION REVIEW              -->
<!-- ================================================== -->

## Panduan Mempelajari Source Code

| Bagian | Lokasi |
| :--- | :--- |
| Application Models | `src/app/Models/` |
| Controllers | `src/app/Http/Controllers/` |
| Admin Resources | `src/app/Filament/Admin/Resources/` |
| Authorization | `src/app/Policies/` |
| Database Migration | `src/database/migrations/` |
| Database Seeder | `src/database/seeders/` |
| Frontend Views | `src/resources/views/livewire/` |
| Web Routing | `src/routes/web.php` |
| Docker Configuration | `docker-compose.yml` |

Prosedur instalasi ulang belum diverifikasi secara menyeluruh. Gunakan konfigurasi lokal, sertifikat, kredensial, dan database pengembangan milik sendiri.

Jangan menggunakan file private key atau kredensial yang tersimpan pada riwayat repository.

---

<!-- ================================================== -->
<!--                    PROJECT STATUS                  -->
<!-- ================================================== -->

## Status Project

<p>
  <img src="https://img.shields.io/badge/Status-Academic%20Project-71539D?style=flat-square"/>
  <img src="https://img.shields.io/badge/Environment-Local%20Development-9575CD?style=flat-square"/>
</p>

Project ini dikembangkan sebagai bagian dari penilaian akademik Ujian Tengah Semester tahun 2026.

Struktur source code mencakup halaman portofolio, panel administrasi, pengelolaan profil, kemampuan, project, pesan kontak, dan dokumentasi media pendukung.

Konfigurasi pengembangan yang teridentifikasi menggunakan lingkungan lokal dengan domain `uts.test`.

Aplikasi tidak diklaim sebagai aplikasi produksi. Pengujian fungsional, keamanan, prosedur deployment, dan seluruh integrasi aplikasi masih memerlukan verifikasi.

---

<!-- ================================================== -->
<!--                       SCREENSHOTS                  -->
<!-- ================================================== -->

<!--

Tambahkan dokumentasi screenshot setelah
tampilan aplikasi diperiksa secara langsung.

## Tampilan Aplikasi

### Home Page
### Projects Page
### Project Detail
### Contact Page
### Filament Admin Panel
### Profile Management
### Skill Management
### Project Management
### Project Diagram Upload
### Contact Message Management

Samarkan data pribadi, informasi akun,
kredensial, dan informasi sensitif lainnya.

-->

<!-- ================================================== -->
<!--                         AUTHOR                     -->
<!-- ================================================== -->

## Author

**Adelia Rizky Cantika**

Mahasiswa S1 Teknik Informatika  
Universitas Esa Unggul

<p>
  <a href="https://github.com/adeliarizkycantika">
    <img src="https://img.shields.io/badge/GitHub-211B35?style=for-the-badge&logo=github&logoColor=white"/>
  </a>
  <a href="https://orcid.org/0009-0006-9358-3920">
    <img src="https://img.shields.io/badge/ORCID-A6CE39?style=for-the-badge&logo=orcid&logoColor=white"/>
  </a>
</p>

---

<!-- ================================================== -->
<!--                         FOOTER                     -->
<!-- ================================================== -->

<p align="center">
  <i>
    Combining personal branding, web development,
    and continuous learning through technology.
  </i>
</p>

<p align="center">
  <strong>
    Keep Learning • Keep Building • Keep Growing
  </strong>
</p>

<p align="center">
  <img width="100%" src="https://capsule-render.vercel.app/api?type=waving&color=0:211B35,50:71539D,100:B49AD8&height=110&section=footer" alt="Footer"/>
</p>
