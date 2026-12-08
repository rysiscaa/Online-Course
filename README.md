# Online-Course REST API

REST API sederhana untuk mengelola data kategori dan kursus online menggunakan Laravel.

**Project ini dibuat untuk memenuhi Tugas Mandiri mata kuliah Pemrograman Web Lanjut.**

## Teknologi

- PHP
- Laravel
- MySQL
- Eloquent ORM
- Postman

## Fitur

- CRUD Categories
- CRUD Courses
- Relasi One-to-Many antara Category dan Course
- Validasi input
- API Resource
- Eager Loading
- Pagination

## Database

Project ini menggunakan dua tabel utama:

| Tabel        | Keterangan                                               |
| ------------ | -------------------------------------------------------- |
| `categories` | Menyimpan data kategori kursus                           |
| `courses`    | Menyimpan data kursus dan kategori melalui `category_id` |

Relasi database menggunakan One-to-Many, yaitu satu kategori dapat memiliki banyak kursus.

## API Endpoints

Base URL: `http://127.0.0.1:8000/api`

### Categories

| Method    | Endpoint           | Fungsi               |
| --------- | ------------------ | -------------------- |
| GET       | `/categories`      | Menampilkan kategori |
| POST      | `/categories`      | Menambahkan kategori |
| GET       | `/categories/{id}` | Detail kategori      |
| PUT/PATCH | `/categories/{id}` | Mengubah kategori    |
| DELETE    | `/categories/{id}` | Menghapus kategori   |

### Courses

| Method    | Endpoint        | Fungsi             |
| --------- | --------------- | ------------------ |
| GET       | `/courses`      | Menampilkan kursus |
| POST      | `/courses`      | Menambahkan kursus |
| GET       | `/courses/{id}` | Detail kursus      |
| PUT/PATCH | `/courses/{id}` | Mengubah kursus    |
| DELETE    | `/courses/{id}` | Menghapus kursus   |

## Pengujian API

Pengujian dilakukan menggunakan Postman dengan beberapa skenario:

- GET, POST, PUT, dan DELETE
- Validasi input
- Pagination
- Pengujian relasi kategori dan kursus

File Postman Collection tersedia di folder `documentation`.

## Repository

[GitHub - Online-Course](https://github.com/rysiscaa/Online-Course)

---

_Dibuat sebagai bagian dari Tugas Mandiri Pemrograman Web Lanjut._
