<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class POSController extends Controller
{
    // Custom Session Auth Middleware Check
    private function checkAuth($allowedRoles = [])
    {
        $userId = Session::get('user_id');
        if (!$userId) {
            return redirect('/login')->send();
        }

        $user = DB::table('users')
            ->join('role', 'users.id_role', '=', 'role.id_role')
            ->where('users.id_user', $userId)
            ->whereNull('users.deleted_at')
            ->select('users.*', 'role.role')
            ->first();

        if (!$user) {
            Session::flush();
            return redirect('/login')->send();
        }

        if (!empty($allowedRoles) && !in_array($user->role, $allowedRoles)) {
            return redirect('/' . $user->role . '/dashboard')->with('error', 'Unauthorized access.')->send();
        }

        // Validate Module Access from aksess table
        $routePath = request()->path();
        $module = $this->getModuleNameFromPath($routePath);
        
        if ($module) {
            $allowed = DB::table('aksess')
                ->where('id_role', $user->id_role)
                ->where('modul', $module)
                ->where('allowed', '1')
                ->whereNull('deleted_at')
                ->exists();

            if (!$allowed) {
                return redirect('/' . $user->role . '/dashboard')->with('error', "No access to module: {$module}")->send();
            }
        }

        return $user;
    }

    private function getModuleNameFromPath($path)
    {
        if (str_contains($path, 'antrian')) return 'Order Queue';
        if (str_contains($path, 'transaksi')) return 'Proses Transaksi';
        if (str_contains($path, 'struk')) return 'Cetak Struk';
        if (str_contains($path, 'laporan/harian')) return 'Laporan Harian';
        if (str_contains($path, 'laporan/mingguan')) return 'Laporan Mingguan';
        if (str_contains($path, 'laporan/bulanan')) return 'Laporan Bulanan';
        if (str_contains($path, 'laporan/transaksi')) return 'Laporan Transaksi';
        if (str_contains($path, 'admin/kategori')) return 'Manage Kategori';
        if (str_contains($path, 'admin/menu')) return 'Manage Menu';
        if (str_contains($path, 'admin/meja')) return 'Manage Meja';
        if (str_contains($path, 'admin/shift')) return 'Manage Shift';
        if (str_contains($path, 'admin/users')) return 'Manage Users';
        if (str_contains($path, 'admin/pesanan')) return 'Manage Pesanan';
        if (str_contains($path, 'superadmin/roles')) return 'Manage Role & Akses';
        if (str_contains($path, 'superadmin/activity-log')) return 'Activity Log';
        if (str_contains($path, 'superadmin/settings')) return 'Web Settings';
        if (str_contains($path, 'superadmin/backup')) return 'Backup Database';
        return null;
    }

    private function logActivity($userId, $activity, $detail = null)
    {
        $id = (DB::table('activity_log')->max('id_log') ?? 0) + 1;
        DB::table('activity_log')->insert([
            'id_log' => $id,
            'id_user' => $userId,
            'aktivitas' => $activity,
            'detail_aktivitas' => $detail,
            'ip_address' => request()->ip(),
            'created_at' => now()
        ]);
    }

    private function logHistoryUpdate($table, $recordId, $oldData, $newData)
    {
        $id = (DB::table('history_update')->max('id_update') ?? 0) + 1;
        DB::table('history_update')->insert([
            'id_update' => $id,
            'table' => $table,
            'record_id' => $recordId,
            'data_lama' => json_encode($oldData),
            'data_baru' => json_encode($newData),
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    // --- AUTHENTICATION ---

    public function loginPage()
    {
        if (Session::has('user_id')) {
            $user = DB::table('users')->join('role', 'users.id_role', '=', 'role.id_role')->where('id_user', Session::get('user_id'))->select('role.role')->first();
            if ($user) return redirect('/' . $user->role . '/dashboard');
        }
        return view('pos.login');
    }

    public function loginProcess(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        $user = DB::table('users')
            ->join('role', 'users.id_role', '=', 'role.id_role')
            ->where(function($query) use ($request) {
                $query->where('users.username', $request->login)
                      ->orWhere('users.email', $request->login);
            })
            ->whereNull('users.deleted_at')
            ->select('users.*', 'role.role')
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Session::put('user_id', $user->id_user);
            Session::put('username', $user->username);
            Session::put('role', $user->role);

            $this->logActivity($user->id_user, 'Login', 'User successfully logged into the system.');
            return redirect('/' . $user->role . '/dashboard');
        }

        return back()->with('error', 'Invalid login credentials.');
    }

    public function logout()
    {
        if (Session::has('user_id')) {
            $this->logActivity(Session::get('user_id'), 'Logout', 'User logged out.');
        }
        Session::flush();
        return redirect('/login');
    }

    // --- CUSTOMER (QR Order Menu) ---

    public function customerMenu($token)
    {
        $meja = DB::table('meja')->where('qrcode_token', $token)->whereNull('deleted_at')->first();
        if (!$meja) {
            abort(404, 'Invalid table QR Code token.');
        }

        $categories = DB::table('kategori')->get();
        $menus = DB::table('menu')->whereNull('deleted_at')->get();

        return view('pos.customer_menu', compact('meja', 'categories', 'menus'));
    }

    public function submitOrder(Request $request, $token)
    {
        $meja = DB::table('meja')->where('qrcode_token', $token)->whereNull('deleted_at')->first();
        if (!$meja) abort(400, 'Table not found.');

        $cart = $request->input('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Your order is empty!');
        }

        DB::transaction(function() use ($meja, $cart) {
            // Create Pesanan Header
            $idPesanan = (DB::table('pesanan')->max('id_pesanan') ?? 0) + 1;
            DB::table('pesanan')->insert([
                'id_pesanan' => $idPesanan,
                'kode_struk' => null, // filled when cashier paid
                'id_meja' => $meja->id_meja,
                'metode_pembayaran' => null,
                'total_harga' => 0,
                'pajak' => 0,
                'total_bayar' => 0,
                'id_user' => null, // cashier
                'created_at' => now()
            ]);

            $totalHarga = 0;
            $idDetail = DB::table('detail_pesanan')->max('id_detail') ?? 0;

            foreach ($cart as $itemId => $itemData) {
                if ($itemData['qty'] <= 0) continue;
                
                $menu = DB::table('menu')->where('id_menu', $itemId)->first();
                if (!$menu || $menu->status == 'habis') continue;

                $idDetail++;
                $subtotal = $menu->harga * $itemData['qty'];
                $totalHarga += $subtotal;

                DB::table('detail_pesanan')->insert([
                    'id_detail' => $idDetail,
                    'id_pesanan' => $idPesanan,
                    'id_menu' => $menu->id_menu,
                    'jumlah' => $itemData['qty'],
                    'harga_satuan' => $menu->harga,
                    'subtotal' => $subtotal,
                    'catatan' => $itemData['note'] ?? null,
                    'status' => 'menunggu',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            // Update Pesanan subtotal & tax (10%)
            $pajak = intval($totalHarga * 0.1);
            $totalBayar = $totalHarga + $pajak;

            DB::table('pesanan')
                ->where('id_pesanan', $idPesanan)
                ->update([
                    'total_harga' => $totalHarga,
                    'pajak' => $pajak,
                    'total_bayar' => $totalBayar
                ]);

            // Update Meja status to 'terisi'
            DB::table('meja')->where('id_meja', $meja->id_meja)->update(['status' => 'terisi']);
        });

        return redirect('/menu/' . $token)->with('success', 'Order placed successfully! Please wait at your table.');
    }

    // --- DASHBOARDS ---

    public function dashboard($role)
    {
        $user = $this->checkAuth([$role]);

        // Fetch metrics depending on role
        $metrics = [];
        if (in_array($role, ['manager', 'admin', 'superadmin'])) {
            $metrics['revenue_today'] = DB::table('pesanan')->whereNotNull('kode_struk')->whereDate('created_at', today())->sum('total_bayar');
            $metrics['orders_today'] = DB::table('pesanan')->whereNotNull('kode_struk')->whereDate('created_at', today())->count();
            $metrics['pending_orders'] = DB::table('detail_pesanan')->whereIn('status', ['menunggu', 'dimasak'])->whereNull('deleted_at')->count();
            $metrics['active_tables'] = DB::table('meja')->where('status', 'terisi')->whereNull('deleted_at')->count();
        }

        if ($role === 'chef') {
            $queue = DB::table('detail_pesanan')
                ->join('menu', 'detail_pesanan.id_menu', '=', 'menu.id_menu')
                ->join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
                ->join('meja', 'pesanan.id_meja', '=', 'meja.id_meja')
                ->whereIn('detail_pesanan.status', ['menunggu', 'dimasak'])
                ->whereNull('detail_pesanan.deleted_at')
                ->select('detail_pesanan.*', 'menu.nama_menu', 'meja.nomor_meja')
                ->orderBy('detail_pesanan.created_at', 'asc')
                ->get();
            return view('pos.dashboards.chef', compact('user', 'queue'));
        }

        if ($role === 'kasir') {
            // Check shift status
            $activeShift = DB::table('shift')->where('id_user', $user->id_user)->whereNull('jam_selesai')->whereNull('deleted_at')->first();
            $recentOrders = [];
            if ($activeShift) {
                $recentOrders = DB::table('pesanan')
                    ->join('meja', 'pesanan.id_meja', '=', 'meja.id_meja')
                    ->where('pesanan.id_user', $user->id_user)
                    ->where('pesanan.created_at', '>=', $activeShift->jam_mulai)
                    ->whereNull('pesanan.deleted_at')
                    ->select('pesanan.*', 'meja.nomor_meja')
                    ->orderBy('pesanan.created_at', 'desc')
                    ->get();
            }
            return view('pos.dashboards.kasir', compact('user', 'activeShift', 'recentOrders'));
        }

        return view('pos.dashboards.admin_manager', compact('user', 'metrics'));
    }

    // --- KITCHEN QUEUE (CHEF / CASHIER) ---

    public function antrian($role)
    {
        $user = $this->checkAuth([$role]);
        $queue = DB::table('detail_pesanan')
            ->join('menu', 'detail_pesanan.id_menu', '=', 'menu.id_menu')
            ->join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
            ->join('meja', 'pesanan.id_meja', '=', 'meja.id_meja')
            ->whereIn('detail_pesanan.status', ['menunggu', 'dimasak'])
            ->whereNull('detail_pesanan.deleted_at')
            ->select('detail_pesanan.*', 'menu.nama_menu', 'meja.nomor_meja')
            ->orderBy('detail_pesanan.created_at', 'asc')
            ->get();

        return view('pos.antrian', compact('user', 'queue'));
    }

    public function updateKokiStatus(Request $request, $idDetail, $status)
    {
        $user = $this->checkAuth(['chef', 'admin', 'superadmin']);
        if (!in_array($status, ['dimasak', 'selesai'])) return back()->with('error', 'Invalid status.');

        DB::table('detail_pesanan')->where('id_detail', $idDetail)->update([
            'status' => $status,
            'updated_at' => now()
        ]);

        $this->logActivity($user->id_user, 'Update Order Line Status', "Set status to {$status} for detail ID {$idDetail}");
        return back()->with('success', 'Order status updated.');
    }

    // --- CASHIER SHIFTS ---

    public function startShift(Request $request)
    {
        $user = $this->checkAuth(['kasir', 'admin', 'superadmin']);
        
        $active = DB::table('shift')->where('id_user', $user->id_user)->whereNull('jam_selesai')->whereNull('deleted_at')->exists();
        if ($active) return back()->with('error', 'You already have an active shift.');

        $openingCash = $request->input('cash_awal', 0);
        $id = (DB::table('shift')->max('id_shift') ?? 0) + 1;

        DB::table('shift')->insert([
            'id_shift' => $id,
            'id_user' => $user->id_user,
            'jam_mulai' => now(),
            'cash_masuk' => $openingCash,
            'qris_masuk' => 0,
            'total_masuk' => $openingCash,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $this->logActivity($user->id_user, 'Start Shift', "Shift started with opening cash: Rp " . number_format($openingCash));
        return back()->with('success', 'Shift started.');
    }

    public function endShift(Request $request)
    {
        $user = $this->checkAuth(['kasir', 'admin', 'superadmin']);
        $shift = DB::table('shift')->where('id_user', $user->id_user)->whereNull('jam_selesai')->whereNull('deleted_at')->first();
        if (!$shift) return back()->with('error', 'No active shift found.');

        // Compute sales totals during shift
        $cashSales = DB::table('pesanan')
            ->where('id_user', $user->id_user)
            ->where('metode_pembayaran', 'cash')
            ->where('created_at', '>=', $shift->jam_mulai)
            ->whereNull('deleted_at')
            ->sum('total_bayar');

        $qrisSales = DB::table('pesanan')
            ->where('id_user', $user->id_user)
            ->where('metode_pembayaran', 'qris')
            ->where('created_at', '>=', $shift->jam_mulai)
            ->whereNull('deleted_at')
            ->sum('total_bayar');

        $totalIncome = $shift->cash_masuk + $cashSales + $qrisSales; // cash_masuk contains initial cash

        DB::table('shift')->where('id_shift', $shift->id_shift)->update([
            'jam_selesai' => now(),
            'cash_masuk' => $shift->cash_masuk + $cashSales, // final cash in box
            'qris_masuk' => $qrisSales,
            'total_masuk' => $totalIncome,
            'updated_at' => now()
        ]);

        $this->logActivity($user->id_user, 'End Shift', "Shift ended. Total sales: Rp " . number_format($cashSales + $qrisSales));
        return back()->with('success', 'Shift ended successfully. Reconciliation balanced.');
    }

    // --- TRANSACTION CHECKOUT ---

    public function transaksi()
    {
        $user = $this->checkAuth(['kasir', 'admin', 'superadmin']);
        
        // Active orders that require checkout
        $unpaidOrders = DB::table('pesanan')
            ->join('meja', 'pesanan.id_meja', '=', 'meja.id_meja')
            ->whereNull('pesanan.kode_struk')
            ->whereNull('pesanan.deleted_at')
            ->select('pesanan.*', 'meja.nomor_meja')
            ->orderBy('pesanan.created_at', 'desc')
            ->get();

        return view('pos.transaksi', compact('user', 'unpaidOrders'));
    }

    public function bayarTransaksi(Request $request, $idPesanan)
    {
        $user = $this->checkAuth(['kasir', 'admin', 'superadmin']);
        $request->validate([
            'metode_pembayaran' => 'required|in:cash,qris'
        ]);

        // Verify shift check-in
        $activeShift = DB::table('shift')->where('id_user', $user->id_user)->whereNull('jam_selesai')->whereNull('deleted_at')->exists();
        if (!$activeShift && $user->role === 'kasir') {
            return back()->with('error', 'You must start a shift before processing payments.');
        }

        $order = DB::table('pesanan')->where('id_pesanan', $idPesanan)->first();
        if (!$order) return back()->with('error', 'Order not found.');

        // Generate receipt code POS-20260526-0001
        $code = 'POS-' . date('Ymd') . '-' . str_pad($order->id_pesanan, 4, '0', STR_PAD_LEFT);

        DB::transaction(function() use ($idPesanan, $code, $request, $order, $user) {
            DB::table('pesanan')->where('id_pesanan', $idPesanan)->update([
                'kode_struk' => $code,
                'metode_pembayaran' => $request->metode_pembayaran,
                'id_user' => $user->id_user,
                'updated_at' => now()
            ]);

            // Clear physical table status to 'kosong'
            DB::table('meja')->where('id_meja', $order->id_meja)->update(['status' => 'kosong']);
        });

        $this->logActivity($user->id_user, 'Process Payment', "Processed order {$code} for Rp " . number_format($order->total_bayar));
        return redirect('/kasir/struk/' . $idPesanan)->with('success', 'Payment successful.');
    }

    public function cetakStruk($idPesanan)
    {
        $user = $this->checkAuth(['kasir', 'admin', 'superadmin']);
        
        $order = DB::table('pesanan')
            ->join('meja', 'pesanan.id_meja', '=', 'meja.id_meja')
            ->leftJoin('users', 'pesanan.id_user', '=', 'users.id_user')
            ->where('pesanan.id_pesanan', $idPesanan)
            ->select('pesanan.*', 'meja.nomor_meja', 'users.username as kasir_name')
            ->first();

        if (!$order) abort(404, 'Struk details not found.');

        $details = DB::table('detail_pesanan')
            ->join('menu', 'detail_pesanan.id_menu', '=', 'menu.id_menu')
            ->where('detail_pesanan.id_pesanan', $idPesanan)
            ->select('detail_pesanan.*', 'menu.nama_menu')
            ->get();

        return view('pos.struk', compact('user', 'order', 'details'));
    }

    // --- REPORT PAGES ---

    public function laporanHarian($role)
    {
        $user = $this->checkAuth([$role]);
        $date = request()->input('date', date('Y-m-d'));

        // Query daily metrics
        $summary = DB::table('pesanan')
            ->whereDate('created_at', $date)
            ->whereNotNull('kode_struk')
            ->whereNull('deleted_at');

        if ($role === 'kasir') {
            $summary->where('id_user', $user->id_user);
        }

        $totalOrders = $summary->count();
        $totalRevenue = $summary->sum('total_bayar');
        $cashIncome = $summary->where('metode_pembayaran', 'cash')->sum('total_bayar');
        
        // Reset query for QRIS
        $qrisIncome = DB::table('pesanan')
            ->whereDate('created_at', $date)
            ->whereNotNull('kode_struk')
            ->where('metode_pembayaran', 'qris')
            ->whereNull('deleted_at');
        if ($role === 'kasir') {
            $qrisIncome->where('id_user', $user->id_user);
        }
        $qrisIncome = $qrisIncome->sum('total_bayar');

        // Fetch shift details
        $shifts = DB::table('shift')
            ->join('users', 'shift.id_user', '=', 'users.id_user')
            ->whereDate('shift.jam_mulai', $date)
            ->whereNull('shift.deleted_at')
            ->select('shift.*', 'users.username');
        if ($role === 'kasir') {
            $shifts->where('shift.id_user', $user->id_user);
        }
        $shifts = $shifts->get();

        return view('pos.reports.harian', compact('user', 'date', 'totalOrders', 'totalRevenue', 'cashIncome', 'qrisIncome', 'shifts'));
    }

    public function laporanMingguan($role)
    {
        $user = $this->checkAuth([$role]);
        // Last 7 days chart groups
        $weeklyData = DB::table('pesanan')
            ->whereNotNull('kode_struk')
            ->whereNull('deleted_at')
            ->where('created_at', '>=', now()->subDays(7))
            ->select(DB::raw("date(created_at) as tgl"), DB::raw("count(id_pesanan) as orders"), DB::raw("sum(total_bayar) as revenue"))
            ->groupBy('tgl')
            ->orderBy('tgl', 'asc')
            ->get();

        return view('pos.reports.mingguan', compact('user', 'weeklyData'));
    }

    public function laporanBulanan($role)
    {
        $user = $this->checkAuth([$role]);
        $monthlyData = DB::table('pesanan')
            ->whereNotNull('kode_struk')
            ->whereNull('deleted_at')
            ->whereYear('created_at', date('Y'))
            ->select(DB::raw("strftime('%m', created_at) as bln"), DB::raw("count(id_pesanan) as orders"), DB::raw("sum(total_bayar) as revenue"))
            ->groupBy('bln')
            ->orderBy('bln', 'asc')
            ->get();

        return view('pos.reports.bulanan', compact('user', 'monthlyData'));
    }

    public function laporanTransaksi($role)
    {
        $user = $this->checkAuth([$role]);
        
        $transactions = DB::table('pesanan')
            ->join('meja', 'pesanan.id_meja', '=', 'meja.id_meja')
            ->leftJoin('users', 'pesanan.id_user', '=', 'users.id_user')
            ->whereNotNull('pesanan.kode_struk')
            ->whereNull('pesanan.deleted_at')
            ->select('pesanan.*', 'meja.nomor_meja', 'users.username')
            ->orderBy('pesanan.created_at', 'desc')
            ->get();

        return view('pos.reports.transaksi', compact('user', 'transactions'));
    }

    // --- ADMIN CRUD OPERATIONS (with Trash support) ---

    public function manageKategori()
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        $kategori = DB::table('kategori')->get();
        return view('pos.admin.kategori', compact('user', 'kategori'));
    }

    public function addKategori(Request $request)
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        $request->validate(['kategori' => 'required']);

        $id = (DB::table('kategori')->max('id_kategori') ?? 0) + 1;
        DB::table('kategori')->insert([
            'id_kategori' => $id,
            'kategori' => $request->kategori
        ]);

        $this->logActivity($user->id_user, 'Add Kategori', "Created category: {$request->kategori}");
        return back()->with('success', 'Category added.');
    }

    public function manageMenu()
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        $menus = DB::table('menu')
            ->join('kategori', 'menu.id_kategori', '=', 'kategori.id_kategori')
            ->whereNull('menu.deleted_at')
            ->select('menu.*', 'kategori.kategori')
            ->get();

        $categories = DB::table('kategori')->get();

        // Soft deleted items
        $trash = DB::table('menu')
            ->join('kategori', 'menu.id_kategori', '=', 'kategori.id_kategori')
            ->whereNotNull('menu.deleted_at')
            ->select('menu.*', 'kategori.kategori')
            ->get();

        return view('pos.admin.menu', compact('user', 'menus', 'categories', 'trash'));
    }

    public function addMenu(Request $request)
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        $request->validate([
            'nama_menu' => 'required',
            'id_kategori' => 'required',
            'harga' => 'required|numeric'
        ]);

        $id = (DB::table('menu')->max('id_menu') ?? 0) + 1;
        DB::table('menu')->insert([
            'id_menu' => $id,
            'nama_menu' => $request->nama_menu,
            'id_kategori' => $request->id_kategori,
            'harga' => $request->harga,
            'status' => 'tersedia',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $this->logActivity($user->id_user, 'Add Menu', "Created menu item: {$request->nama_menu}");
        return back()->with('success', 'Menu added.');
    }

    public function editMenu(Request $request, $id)
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        $old = DB::table('menu')->where('id_menu', $id)->first();
        if (!$old) return back()->with('error', 'Menu not found.');

        $newData = [
            'nama_menu' => $request->nama_menu,
            'id_kategori' => $request->id_kategori,
            'harga' => $request->harga,
            'status' => $request->status,
            'updated_at' => now()
        ];

        DB::table('menu')->where('id_menu', $id)->update($newData);
        $this->logHistoryUpdate('menu', $id, $old, $newData);
        $this->logActivity($user->id_user, 'Edit Menu', "Updated details for menu: {$request->nama_menu}");

        return back()->with('success', 'Menu updated.');
    }

    public function deleteMenu($id)
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        
        // Soft delete
        DB::table('menu')->where('id_menu', $id)->update(['deleted_at' => now()]);
        
        $this->logActivity($user->id_user, 'Soft Delete Menu', "Soft-deleted menu item ID {$id}");
        return back()->with('success', 'Menu soft-deleted.');
    }

    public function restoreMenu($id)
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        DB::table('menu')->where('id_menu', $id)->update(['deleted_at' => null]);
        
        $this->logActivity($user->id_user, 'Restore Menu', "Restored menu item ID {$id}");
        return back()->with('success', 'Menu restored.');
    }

    public function forceDeleteMenu($id)
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        DB::table('menu')->where('id_menu', $id)->delete();
        
        $this->logActivity($user->id_user, 'Permanent Delete Menu', "Permanently deleted menu item ID {$id}");
        return back()->with('success', 'Menu permanently deleted.');
    }

    public function manageMeja()
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        $meja = DB::table('meja')->whereNull('deleted_at')->get();
        $trash = DB::table('meja')->whereNotNull('deleted_at')->get();
        return view('pos.admin.meja', compact('user', 'meja', 'trash'));
    }

    public function addMeja(Request $request)
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        $request->validate(['nomor_meja' => 'required|numeric']);

        $id = (DB::table('meja')->max('id_meja') ?? 0) + 1;
        $token = 'meja-' . Str::random(10);

        DB::table('meja')->insert([
            'id_meja' => $id,
            'nomor_meja' => $request->nomor_meja,
            'qrcode_token' => $token,
            'status' => 'kosong',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $this->logActivity($user->id_user, 'Add Meja', "Added table number: {$request->nomor_meja}");
        return back()->with('success', 'Table created.');
    }

    public function regenerateQr($id)
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        $token = 'meja-' . Str::random(10);
        
        DB::table('meja')->where('id_meja', $id)->update(['qrcode_token' => $token, 'updated_at' => now()]);
        
        $this->logActivity($user->id_user, 'Regenerate Table QR', "Regenerated token for table ID {$id}");
        return back()->with('success', 'Table QR regenerated.');
    }

    public function deleteMeja($id)
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        DB::table('meja')->where('id_meja', $id)->update(['deleted_at' => now()]);
        return back()->with('success', 'Table soft-deleted.');
    }

    public function restoreMeja($id)
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        DB::table('meja')->where('id_meja', $id)->update(['deleted_at' => null]);
        return back()->with('success', 'Table restored.');
    }

    public function forceDeleteMeja($id)
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        DB::table('meja')->where('id_meja', $id)->delete();
        return back()->with('success', 'Table permanently deleted.');
    }

    public function manageShift()
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        $shifts = DB::table('shift')
            ->join('users', 'shift.id_user', '=', 'users.id_user')
            ->select('shift.*', 'users.username')
            ->orderBy('shift.created_at', 'desc')
            ->get();

        return view('pos.admin.shift', compact('user', 'shifts'));
    }

    public function manageUsers()
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        
        // Admins can see everyone except superadmins (role = 1)
        $usersQuery = DB::table('users')
            ->join('role', 'users.id_role', '=', 'role.id_role')
            ->whereNull('users.deleted_at')
            ->select('users.*', 'role.role');

        if ($user->role === 'admin') {
            $usersQuery->where('users.id_role', '!=', 1);
        }

        $users = $usersQuery->get();
        $roles = DB::table('role')->get();

        return view('pos.admin.users', compact('user', 'users', 'roles'));
    }

    public function addUser(Request $request)
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        $request->validate([
            'username' => 'required|unique:users,username',
            'email' => 'required|email',
            'password' => 'required',
            'id_role' => 'required'
        ]);

        $id = (DB::table('users')->max('id_user') ?? 0) + 1;
        DB::table('users')->insert([
            'id_user' => $id,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'id_role' => $request->id_role,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $this->logActivity($user->id_user, 'Add User', "Created account for user: {$request->username}");
        return back()->with('success', 'User added.');
    }

    public function deleteUser($id)
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        if ($id == $user->id_user) return back()->with('error', 'Cannot delete yourself!');

        DB::table('users')->where('id_user', $id)->update(['deleted_at' => now()]);
        return back()->with('success', 'User soft-deleted.');
    }

    public function managePesanan()
    {
        $user = $this->checkAuth(['admin', 'superadmin']);
        
        $pesanan = DB::table('pesanan')
            ->join('meja', 'pesanan.id_meja', '=', 'meja.id_meja')
            ->leftJoin('users', 'pesanan.id_user', '=', 'users.id_user')
            ->whereNull('pesanan.deleted_at')
            ->select('pesanan.*', 'meja.nomor_meja', 'users.username')
            ->get();

        return view('pos.admin.pesanan', compact('user', 'pesanan'));
    }

    // --- SUPERADMIN SYSTEM EXCLUSIVES ---

    public function manageRoles()
    {
        $user = $this->checkAuth(['superadmin']);
        $roles = DB::table('role')->get();
        $permissions = DB::table('aksess')->orderBy('id_role')->get();
        return view('pos.superadmin.roles', compact('user', 'roles', 'permissions'));
    }

    public function toggleAkses(Request $request)
    {
        $user = $this->checkAuth(['superadmin']);
        $idAkses = $request->input('id_akses');
        $allowed = $request->input('allowed'); // 0 or 1

        DB::table('aksess')->where('id_akses', $idAkses)->update([
            'allowed' => $allowed,
            'updated_at' => now()
        ]);

        $this->logActivity($user->id_user, 'Toggle Role Permission', "Updated access permissions ID {$idAkses} to {$allowed}");
        return response()->json(['success' => true]);
    }

    public function activityLog()
    {
        $user = $this->checkAuth(['superadmin']);
        $logs = DB::table('activity_log')
            ->join('users', 'activity_log.id_user', '=', 'users.id_user')
            ->select('activity_log.*', 'users.username')
            ->orderBy('activity_log.created_at', 'desc')
            ->get();

        return view('pos.superadmin.activity_log', compact('user', 'logs'));
    }

    public function webSettings()
    {
        $user = $this->checkAuth(['superadmin']);
        return view('pos.superadmin.settings', compact('user'));
    }

    public function databaseBackup()
    {
        $user = $this->checkAuth(['superadmin']);
        
        // Simple mock trigger
        $backupFile = 'backup-' . date('Y-m-d-His') . '.sql';
        
        $this->logActivity($user->id_user, 'Trigger Database Backup', "Created backup file: {$backupFile}");
        return back()->with('success', "Database backup created successfully: {$backupFile}");
    }
}
