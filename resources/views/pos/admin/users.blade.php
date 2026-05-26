@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Manage Users</h1>
        <p class="text-xs text-brand-500">Configure system user credentials and roles access authorization.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Add User Form -->
        <div class="lg:col-span-1 glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
            <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider">Add New User</h3>
            <form action="/admin/users/add" method="POST" class="space-y-3">
                @csrf
                <div class="space-y-1">
                    <label for="username" class="text-xs font-bold text-brand-500 uppercase">Username</label>
                    <input type="text" name="username" id="username" required placeholder="e.g. chef_koki"
                        class="w-full px-3.5 py-2 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-xs focus:outline-none">
                </div>

                <div class="space-y-1">
                    <label for="email" class="text-xs font-bold text-brand-500 uppercase">Email</label>
                    <input type="email" name="email" id="email" required placeholder="e.g. chef@pos.com"
                        class="w-full px-3.5 py-2 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-xs focus:outline-none">
                </div>

                <div class="space-y-1">
                    <label for="password" class="text-xs font-bold text-brand-500 uppercase">Password</label>
                    <input type="password" name="password" id="password" required placeholder="••••••••"
                        class="w-full px-3.5 py-2 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-xs focus:outline-none">
                </div>

                <div class="space-y-1">
                    <label for="id_role" class="text-xs font-bold text-brand-500 uppercase">User Role</label>
                    <select name="id_role" id="id_role" required
                        class="w-full px-3.5 py-2 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-xs focus:outline-none">
                        @foreach($roles as $rl)
                            @if(Session::get('role') === 'admin' && $rl->id_role == 1)
                                @continue
                            @endif
                            <option value="{{ $rl->id_role }}">{{ $rl->role }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full py-2 bg-accent-500 hover:bg-accent-600 text-white font-bold text-xs rounded-xl transition shadow">
                    Create User Account
                </button>
            </form>
        </div>

        <!-- Users List -->
        <div class="lg:col-span-2 glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
            <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider">Active System Accounts</h3>
            <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 text-brand-650 font-bold uppercase">
                            <th class="p-3">User ID</th>
                            <th class="p-3">Username</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Role</th>
                            <th class="p-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $us)
                            <tr class="border-b border-brand-200/40 hover:bg-brand-100/10">
                                <td class="p-3 font-mono">#{{ $us->id_user }}</td>
                                <td class="p-3 font-bold">{{ $us->username }}</td>
                                <td class="p-3">{{ $us->email }}</td>
                                <td class="p-3 uppercase font-bold text-accent-500">{{ $us->role }}</td>
                                <td class="p-3 text-center">
                                    @if($us->id_user != Session::get('user_id'))
                                        <a href="/admin/users/delete/{{ $us->id_user }}" onclick="return confirm('Soft-delete this user account?')"
                                            class="px-2 py-1 bg-red-650 hover:bg-red-700 text-white rounded font-bold text-[10px]">
                                            Delete
                                        </a>
                                    @else
                                        <span class="text-brand-400 italic text-[10px]">You</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
