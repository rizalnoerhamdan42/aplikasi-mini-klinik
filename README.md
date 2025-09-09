# e-Klinik – Sistem Manajemen Pendaftaran Pasien Rawat Jalan

## Ringkasan Aplikasi
e-Klinik adalah aplikasi berbasis web yang menggunakan **Laravel 11**, **Vue.js + Blade**, dan **Bootstrap**. Aplikasi ini merupakan sistem informasi manajemen rumah sakit atau klinik yang dapat diakses melalui browser di berbagai platform, termasuk **Windows, iOS, Android**, dan mendukung tampilan **responsive web** agar tetap rapi di berbagai ukuran layar.  
Aplikasi ini digunakan untuk mengelola proses **pendaftaran pasien rawat jalan**, termasuk CRUD data pasien, pendaftaran kunjungan baru, dan tampilan riwayat kunjungan.

Pada file project ini, sudah terdapat migration dan seed sehingga tidak perlu repot-repot untuk membuat table dan insert data dummy secara manual. Migration dan seed ada pada folder Database-migrations dan database-seeders yang ada struktur file project

---

## ⚙️ Fitur Utama

 


### A. Fitur Utama Sistem e-Klinik
1. Tampilan sudah mendukun Responsive web sehingga tampilan tidak berantakan di berbagai ukuran layar device termasuk di ukuran layer smartphone
---
2. Menu Data Pasien
a.	Menampilkan daftar data pasien  dengan menyertakan pagination
b.	Menambahkan data pasien baru
c.	Melihat detail data pasien pada halaman detail pasien
d.	Memperbaharui data pasien
e.	Melakukan Pencarian (search) berdasarkan karakter tertentu
f.	Menghapus data pasien
g.	Terdapat validasi ketika membuat dan memperharui data pasien
•	Ada pemeriksaan NIK dan nomor telepon sehingga tidak akan ada NIK dan nomor telepon yang sama. Jika menginputkan NIK ataupun nomor telepon yang sudah ada maka system akan memberitahukan bahwa NIK maupun nomor telepon tidak boleh sama sehingga system akan menolak untuk menambah ataupun memperharui data pasien
•	Sistem mendeteksi jika ada data pasien yang kosong. Form Data Penambahan maupun Pembaharuan data pasien tidak boleh kosong 1 pun. Jika ada yang kosong system akan menampikan peringatan dan system tidak akan memproses penambahan mapun pembaharuan data
•	Jika ada yang sengaja ataupun tidak sengaja menekan tombol hapus data system akan menampilkan kotak peringatan konfirmasi penghapusan data sehingga meminimalisir data terhapus karena tidak sengaja
•	Jika ada data pasien yang baru, diperbaharui, ataupun dihapus maka system akan menampilkan kotak pesan bahwa proses transaksi sudah berhasil
---
3. Menu Data Pasien
a.	Menampilkan daftar data pasien yang melakukan registrasi pada halaman Daftar Kunjungan PasienRawat Jalan  dengan menyertakan pagination
b.	Melakukan registrasi data pasien yang akan rawat jalan
c.	Melihat detail data pasien kunjungan rawat jalan pada halaman detail pasien kunjungan rawat jalan
d.	Memperbaharui data kunjungan rawat jalan 
e.	Melakukan Pencarian (search) berdasarkan pasien dengan menggunakan dropdown
f.	Menghapus data pasien kunjungan rawat jalan
g.	Terdapat validasi ketika membuat dan memperharui data pasien
•	Pasien tidak akan bisa mendaftar lebih dari 1 kali sebelum status keluarnya menjadi pulang dan sudah memiliki tanggal pulang. Jika pasien tidak menyelesaikan proses pelayanan medis, pasien tidak akan bisa daftar lagi sampai menyelesaikan proses pelayanan medis
•	Semua data registrasi kunjungan rawat jalan harus diisi jika tidak maka system akan menampilkan peringatan bahwa kolom inputan harus diisi Jika tidak diisi maka sisem akan menolak untuk melakukan proses transaksi data
•	Jika ada yang sengaja ataupun tidak sengaja menekan tombol hapus data system akan menampilkan kotak peringatan konfirmasi penghapusan data sehingga meminimalisir data terhapus karena tidak sengaja
•	Jika ada data kunjungan rawat jalan yang baru, diperbaharui, ataupun dihapus maka system akan menampilkan kotak pesan bahwa proses transaksi sudah berhasil

---



## B. Spesifikasi Tools Pengembangan 🛠️
- **Laravel:** 11  
- **PHP:** 8.3  
- **MySQL:** 8.4.3  
- **Vue.js + Blade**  
- **Bootstrap 5**




---

 
## C. Cara Instalasi 🚀
```bash
1. git clone https://github.com/rizalnoerhamdan42/aplikasi-mini-klinik.git
---
2. cd aplikasi-mini-klinik
---
3. Lakukan setting pada .env pada bagian ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_klinik
DB_USERNAME=root
DB_PASSWORD=
---
4. php artisan key:generate	
5. Lakukan instalasi ketik pada terminal yang sama :  yarn
6. yarn build
7. php artisan migrate:refresh --seed
8. php artisan serve
9. Lalu arahkan kursor mouse dengan sambal menekan tombol Ctrl+klik kiri pada mouse


---

D. Struktur File Project
|   .editorconfig
|   .env
|   .env.example
|   .eslintignore
|   .eslintrc.json
|   .gitattributes
|   .gitignore
|   .prettierignore
|   .prettierrc.json
|   .styleci.yml
|   artisan
|   CHANGELOG.md
|   composer.json
|   composer.lock
|   documentation.html
|   hire-us.html
|   LICENSE
|   package-lock.json
|   package.json
|   phpunit.xml
|   README.md
|   structure.txt
|   struktur.php
|   vite.config.js
|   yarn.lock
|   
+-- 
|       
+---app
|   +---Http
|   |   \---Controllers
|   |       |   Controller.php
|   |       |   PatientController.php
|   |       |   VisitController.php
|   |       +---form_layouts
|   |       |       HorizontalForm.php
|   |       |       VerticalForm.php
|   |       |       
|   |       +---icons
|   |       |       RiIcons.php
|   |       |       
|   |       +---layouts
|   |       |       Blank.php
|   |       |       Container.php
|   |       |       Fluid.php
|   |       |       WithoutMenu.php
|   |       |       WithoutNavbar.php
 
|   |       |       
|   |       +---Patients
|   |       |       PatientController.php
|   |       |       
|   |       +---tables
|   |       |       Basic.php
|   |       |       
|   |       \---user_interface
|   |               Accordion.php
|   |               Alerts.php
|   |               Badges.php
|   |               Buttons.php
|   |               Carousel.php
|   |               Collapse.php
|   |               Dropdowns.php
|   |               Footer.php
|   |               ListGroups.php
|   |               Modals.php
|   |               Navbar.php
|   |               Offcanvas.php
|   |               PaginationBreadcrumbs.php
|   |               Progress.php
|   |               Spinners.php
|   |               TabsPills.php
|   |               Toasts.php
|   |               TooltipsPopovers.php
|   |               Typography.php
|   |               
|   +---Models
|   |       DepartementModel.php
|   |       EmployeeModel.php
|   |       EmployeeTypeModel.php
|   |       ExitStatusModel.php
|   |       GenderModel.php
|   |       PatientModel.php
|   |       RoomModel.php
|   |       User.php
|   |       VisitModel.php
|   |       
|   \---Providers
|           AppServiceProvider.php
|           MenuServiceProvider.php
|           
+---bootstrap
|   |   app.php
|   |   providers.php
|   |   
|   \---cache
|           .gitignore
|           packages.php
|           services.php
|           
+---config
|       app.php
|       auth.php
|       cache.php
|       database.php
|       filesystems.php
|       logging.php
|       mail.php
|       queue.php
|       services.php
|       session.php
|       variables.php
|       
+---database
|   |   .gitignore
|   |   
|   +---factories
|   |       UserFactory.php
|   |       
|   +---migrations
|   |       0001_01_01_000000_create_users_table.php
|   |       0001_01_01_000001_create_cache_table.php
|   |       0001_01_01_000002_create_jobs_table.php
|   |       2025_09_08_121749_create_m_genders_table.php
|   |       2025_09_08_123947_create_m_employee_types_table.php
|   |       2025_09_08_125606_create_m_departements_table.php
|   |       2025_09_08_132500_create_m_rooms_table.php
|   |       2025_09_08_141101_create_m_employees_table.php
|   |       2025_09_08_145416_create_m_exit_statuses_table.php
|   |       2025_09_08_152807_create_m_patients_table.php
|   |       2025_09_08_154906_create_t_visits_table.php
|   |       
|   \---seeders
|           DatabaseSeeder.php
|           MDepartementSeeder.php
|           MEmployeeSeeder.php
|           MEmployeeTypeSeeder.php
|           MExitStatusSeeder.php
|           MGenderSeeder.php
|           MPatientSeeder.php
|           MRoomSeeder.php
|           
+---node_modules
|   |   .yarn-integrity
|   |   
|  
|   +---@ampproject
|   |   \---remapping
|   |       |   LICENSE
|   |       |   package.json
|   |       |   README.md
