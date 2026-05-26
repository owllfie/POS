<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseInitializer
{
    public static function init()
    {
        // Check if database needs setup
        if (Schema::hasTable('role')) {
            return;
        }

        // Disable foreign keys during setup
        Schema::disableForeignKeyConstraints();

        // Drop default users table if it exists to recreate it with the custom id_user schema
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');

        // Drop custom tables if they exist
        Schema::dropIfExists('role');
        Schema::dropIfExists('aksess');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('menu');
        Schema::dropIfExists('meja');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('shift');
        Schema::dropIfExists('activity_log');
        Schema::dropIfExists('history_update');

        // 1. Table: role
        Schema::create('role', function (Blueprint $table) {
            $table->integer('id_role')->primary();
            $table->string('role', 50);
        });

        // 2. Table: users
        Schema::create('users', function (Blueprint $table) {
            $table->integer('id_user')->primary();
            $table->string('username', 255);
            $table->string('email', 255);
            $table->string('password', 80);
            $table->integer('id_role');
            $table->timestamps();
            $table->softDeletes();
        });

        // 3. Table: aksess
        Schema::create('aksess', function (Blueprint $table) {
            $table->integer('id_akses')->primary();
            $table->integer('id_role');
            $table->string('modul', 255);
            $table->enum('allowed', ['0', '1'])->default('1');
            $table->timestamps();
            $table->softDeletes();
        });

        // 4. Table: kategori
        Schema::create('kategori', function (Blueprint $table) {
            $table->integer('id_kategori')->primary();
            $table->string('kategori', 50);
        });

        // 5. Table: menu
        Schema::create('menu', function (Blueprint $table) {
            $table->integer('id_menu')->primary();
            $table->string('nama_menu', 255);
            $table->integer('id_kategori');
            $table->string('foto', 255)->nullable();
            $table->integer('harga');
            $table->enum('status', ['habis', 'tersedia'])->default('tersedia');
            $table->timestamps();
            $table->softDeletes();
        });

        // 6. Table: meja
        Schema::create('meja', function (Blueprint $table) {
            $table->integer('id_meja')->primary();
            $table->integer('nomor_meja');
            $table->string('qrcode_token', 255);
            $table->enum('status', ['kosong', 'terisi'])->default('kosong');
            $table->timestamps();
            $table->softDeletes();
        });

        // 7. Table: pesanan
        Schema::create('pesanan', function (Blueprint $table) {
            $table->integer('id_pesanan')->primary();
            $table->string('kode_struk', 255)->nullable();
            $table->integer('id_meja');
            $table->enum('metode_pembayaran', ['cash', 'qris'])->nullable();
            $table->integer('total_harga')->default(0);
            $table->integer('pajak')->default(0);
            $table->integer('total_bayar')->default(0);
            $table->integer('id_user')->nullable(); // cashier
            $table->timestamps();
            $table->softDeletes();
        });

        // 8. Table: detail_pesanan
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->integer('id_detail')->primary();
            $table->integer('id_pesanan');
            $table->integer('id_menu');
            $table->integer('jumlah');
            $table->integer('harga_satuan');
            $table->integer('subtotal');
            $table->string('catatan', 255)->nullable();
            $table->enum('status', ['menunggu', 'dimasak', 'selesai'])->default('menunggu');
            $table->timestamps();
            $table->softDeletes();
        });

        // 9. Table: shift
        Schema::create('shift', function (Blueprint $table) {
            $table->integer('id_shift')->primary();
            $table->integer('id_user');
            $table->timestamp('jam_mulai')->nullable();
            $table->timestamp('jam_selesai')->nullable();
            $table->integer('cash_masuk')->default(0);
            $table->integer('qris_masuk')->default(0);
            $table->integer('total_masuk')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        // 10. Table: activity_log
        Schema::create('activity_log', function (Blueprint $table) {
            $table->integer('id_log')->primary();
            $table->integer('id_user');
            $table->string('aktivitas', 255);
            $table->string('detail_aktivitas', 255)->nullable();
            $table->string('ip_address', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // 11. Table: history_update
        Schema::create('history_update', function (Blueprint $table) {
            $table->integer('id_update')->primary();
            $table->string('table', 255);
            $table->integer('record_id');
            $table->text('data_lama')->nullable();
            $table->text('data_baru')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Re-enable foreign keys
        Schema::enableForeignKeyConstraints();

        // --- SEED SEED DATA ---
        
        // 1. Roles
        DB::table('role')->insert([
            ['id_role' => 1, 'role' => 'superadmin'],
            ['id_role' => 2, 'role' => 'admin'],
            ['id_role' => 3, 'role' => 'manager'],
            ['id_role' => 4, 'role' => 'kasir'],
            ['id_role' => 5, 'role' => 'chef'],
        ]);

        // 2. Users (Passwords: 'password')
        $hashedPassword = Hash::make('password');
        DB::table('users')->insert([
            ['id_user' => 1, 'username' => 'superadmin', 'email' => 'superadmin@pos.com', 'password' => $hashedPassword, 'id_role' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_user' => 2, 'username' => 'admin', 'email' => 'admin@pos.com', 'password' => $hashedPassword, 'id_role' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['id_user' => 3, 'username' => 'manager', 'email' => 'manager@pos.com', 'password' => $hashedPassword, 'id_role' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['id_user' => 4, 'username' => 'kasir', 'email' => 'kasir@pos.com', 'password' => $hashedPassword, 'id_role' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['id_user' => 5, 'username' => 'chef', 'email' => 'chef@pos.com', 'password' => $hashedPassword, 'id_role' => 5, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Categories
        DB::table('kategori')->insert([
            ['id_kategori' => 1, 'kategori' => 'Makanan'],
            ['id_kategori' => 2, 'kategori' => 'Minuman'],
        ]);

        // 4. Menu Items
        DB::table('menu')->insert([
            ['id_menu' => 1, 'nama_menu' => 'Nasi Goreng Spesial', 'id_kategori' => 1, 'foto' => null, 'harga' => 25000, 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['id_menu' => 2, 'nama_menu' => 'Mie Goreng Jawa', 'id_kategori' => 1, 'foto' => null, 'harga' => 22000, 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['id_menu' => 3, 'nama_menu' => 'Sate Ayam Madura', 'id_kategori' => 1, 'foto' => null, 'harga' => 30000, 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['id_menu' => 4, 'nama_menu' => 'Ayam Taliwang', 'id_kategori' => 1, 'foto' => null, 'harga' => 35000, 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['id_menu' => 5, 'nama_menu' => 'Es Teh Manis', 'id_kategori' => 2, 'foto' => null, 'harga' => 5000, 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['id_menu' => 6, 'nama_menu' => 'Es Jeruk Kelapa', 'id_kategori' => 2, 'foto' => null, 'harga' => 10000, 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
            ['id_menu' => 7, 'nama_menu' => 'Kopi Susu Gula Aren', 'id_kategori' => 2, 'foto' => null, 'harga' => 15000, 'status' => 'tersedia', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 5. Tables (nomor_meja, qrcode_token)
        DB::table('meja')->insert([
            ['id_meja' => 1, 'nomor_meja' => 1, 'qrcode_token' => 'meja-1', 'status' => 'kosong', 'created_at' => now(), 'updated_at' => now()],
            ['id_meja' => 2, 'nomor_meja' => 2, 'qrcode_token' => 'meja-2', 'status' => 'kosong', 'created_at' => now(), 'updated_at' => now()],
            ['id_meja' => 3, 'nomor_meja' => 3, 'qrcode_token' => 'meja-3', 'status' => 'kosong', 'created_at' => now(), 'updated_at' => now()],
            ['id_meja' => 4, 'nomor_meja' => 4, 'qrcode_token' => 'meja-4', 'status' => 'kosong', 'created_at' => now(), 'updated_at' => now()],
            ['id_meja' => 5, 'nomor_meja' => 5, 'qrcode_token' => 'meja-5', 'status' => 'kosong', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 6. Access / Permissions Setup (Allowed Modules based on role matrix)
        $permissions = [
            // Superadmin has all (id_role = 1)
            1 => [
                'Order Queue', 'Proses Transaksi', 'Cetak Struk', 'Laporan Harian', 'Laporan Mingguan',
                'Laporan Bulanan', 'Laporan Transaksi', 'Manage Kategori', 'Manage Menu', 'Manage Meja',
                'Manage Shift', 'Manage Users', 'Manage Pesanan', 'Manage Role & Akses', 'Activity Log',
                'Web Settings', 'Backup Database'
            ],
            // Admin (id_role = 2)
            2 => [
                'Order Queue', 'Proses Transaksi', 'Cetak Struk', 'Laporan Harian', 'Laporan Mingguan',
                'Laporan Bulanan', 'Laporan Transaksi', 'Manage Kategori', 'Manage Menu', 'Manage Meja',
                'Manage Shift', 'Manage Users', 'Manage Pesanan'
            ],
            // Manager (id_role = 3)
            3 => [
                'Laporan Harian', 'Laporan Mingguan', 'Laporan Bulanan', 'Laporan Transaksi'
            ],
            // Kasir (id_role = 4)
            4 => [
                'Order Queue', 'Proses Transaksi', 'Cetak Struk', 'Laporan Harian'
            ],
            // Chef (id_role = 5)
            5 => [
                'Order Queue'
            ]
        ];

        $idAkses = 1;
        foreach ($permissions as $roleId => $modules) {
            foreach ($modules as $module) {
                DB::table('aksess')->insert([
                    'id_akses' => $idAkses++,
                    'id_role' => $roleId,
                    'modul' => $module,
                    'allowed' => '1',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }
    }
}
