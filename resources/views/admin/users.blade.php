<x-admin-layout>
    <x-slot:title>Akun Pengguna - Admin JelangPulang</x-slot:title>

    <div x-data="{
            createModal: {{ old('_admin_user_form') === 'create' ? 'true' : 'false' }},
            editModal: {{ old('_admin_user_form') === 'edit' ? 'true' : 'false' }},
            resetModal: {{ old('_admin_user_form') === 'reset' ? 'true' : 'false' }},
            editAction: @js(old('_edit_action', '')),
            editName: @js(old('name', '')),
            editEmail: @js(old('email', '')),
            editPhone: @js(old('phone', '')),
            editRole: @js(old('role', 'kasir')),
            resetAction: @js(old('_reset_action', '')),
            resetUserName: @js(old('_reset_user_name', '')),

            openEdit(actionUrl, user) {
                this.editAction = actionUrl;
                this.editName = user.name || '';
                this.editEmail = user.email || '';
                this.editPhone = user.phone || '';
                this.editRole = user.role || 'user';
                this.editModal = true;
            },

            openReset(actionUrl, userName) {
                this.resetAction = actionUrl;
                this.resetUserName = userName;
                this.resetModal = true;
            }
         }"
         @keydown.escape.window="createModal = false; editModal = false; resetModal = false"
         class="flex flex-col gap-6">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight">Manajemen Akun Pengguna</h1>
                <p class="text-sm text-ink-secondary mt-1">
                    Kelola akun Admin, Kasir, dan Pelanggan beserta status aktif serta reset kata sandi.
                </p>
            </div>
            <button type="button"
                    @click="createModal = true"
                    class="min-h-11 px-5 py-2.5 rounded-full bg-coffee-800 text-surface hover:bg-coffee-950 transition-colors inline-flex items-center justify-center gap-2 text-xs font-semibold shrink-0">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                </svg>
                <span>Tambah Akun</span>
            </button>
        </div>

        @if($errors->any() && old('_admin_user_form'))
            <div role="alert" class="p-4 rounded-card bg-danger text-surface text-xs space-y-1">
                <p class="font-semibold text-sm">Data akun belum valid</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-surface rounded-card border border-beige-200 shadow-card p-4 flex flex-col gap-3.5">
            <div class="flex flex-wrap items-center gap-2">
                @foreach([
                    'all' => 'Semua (' . $counts['all'] . ')',
                    'admin' => 'Admin (' . $counts['admin'] . ')',
                    'kasir' => 'Kasir (' . $counts['kasir'] . ')',
                    'user' => 'Pelanggan (' . $counts['user'] . ')',
                ] as $key => $label)
                    <a href="{{ route('admin.users', ['role' => $key, 'search' => $search]) }}"
                       class="min-h-11 inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition-colors tabular-nums {{ $role === $key ? 'bg-coffee-800 text-surface' : 'bg-cream-100 text-ink-secondary hover:bg-beige-200 hover:text-coffee-950' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('admin.users') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-3 pt-3.5 border-t border-beige-200">
                <input type="hidden" name="role" value="{{ $role }}">
                <div class="flex-1 min-w-0 relative flex items-center">
                    <label for="users-search" class="sr-only">Cari nama, email, atau nomor HP</label>
                    <svg class="w-4 h-4 absolute left-3.5 text-ink-secondary pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input id="users-search" type="text" name="search" value="{{ $search }}"
                           placeholder="Cari nama, email, atau nomor WhatsApp..."
                           class="w-full min-h-11 pl-10 pr-4 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="submit" class="min-h-11 px-6 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors">
                        Cari
                    </button>
                    @if($search !== '' || $role !== 'all')
                        <a href="{{ route('admin.users') }}" class="min-h-11 px-4 py-2.5 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950 hover:bg-beige-200 inline-flex items-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="bg-surface rounded-card border border-beige-200 shadow-card overflow-hidden">
            @if($users->isEmpty())
                <div class="p-10 text-center text-xs text-ink-secondary">
                    Tidak ada akun pengguna yang sesuai dengan filter saat ini.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-beige-200 bg-cream-100 text-ink-secondary font-semibold">
                            <tr>
                                <th class="p-3.5">Nama</th>
                                <th class="p-3.5">Email / WhatsApp</th>
                                <th class="p-3.5">Peran</th>
                                <th class="p-3.5 text-center">Status</th>
                                <th class="p-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-beige-200">
                            @foreach($users as $u)
                                @php
                                    $isSelf = $u->id === auth()->id();
                                @endphp
                                <tr class="hover:bg-cream-100/60">
                                    <td class="p-3.5">
                                        <div class="font-semibold text-ink flex items-center gap-2">
                                            <span>{{ $u->name }}</span>
                                            @if($isSelf)
                                                <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-medium text-coffee-800">Anda</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="p-3.5 text-ink-secondary">
                                        <span class="block text-ink">{{ $u->email }}</span>
                                        @if($u->phone)
                                            <span class="tabular-nums">{{ $u->phone }}</span>
                                        @endif
                                    </td>
                                    <td class="p-3.5">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {{ $u->role === 'admin' ? 'bg-coffee-800 text-surface' : ($u->role === 'kasir' ? 'bg-beige-200 text-coffee-950' : 'bg-cream-100 border border-beige-200 text-ink-secondary') }}">
                                            {{ $u->role }}
                                        </span>
                                    </td>
                                    <td class="p-3.5 text-center">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $u->is_active ? 'bg-success text-surface' : 'bg-danger text-surface' }}">
                                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="p-3.5">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button type="button"
                                                    @click="openEdit('{{ route('admin.users.update', $u) }}', {{ \Illuminate\Support\Js::encode(['name' => $u->name, 'email' => $u->email, 'phone' => $u->phone, 'role' => $u->role]) }})"
                                                    class="min-h-11 px-3 rounded-input bg-cream-100 border border-beige-200 text-coffee-950 hover:bg-beige-200 font-semibold transition-colors">
                                                Edit
                                            </button>
                                            <button type="button"
                                                    @click="openReset('{{ route('admin.users.reset_password', $u) }}', {{ \Illuminate\Support\Js::from($u->name) }})"
                                                    class="min-h-11 px-3 rounded-input bg-cream-100 border border-beige-200 text-coffee-950 hover:bg-beige-200 font-semibold transition-colors">
                                                Reset Sandi
                                            </button>
                                            @if(!$isSelf)
                                                <form action="{{ route('admin.users.toggle_status', $u) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="min-h-11 px-3 rounded-input border font-semibold transition-colors {{ $u->is_active ? 'bg-cream-100 border-beige-200 text-danger hover:bg-beige-200' : 'bg-success border-success text-surface hover:opacity-90' }}">
                                                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                    <div class="p-4 border-t border-beige-200">
                        {{ $users->links() }}
                    </div>
                @endif
            @endif
        </div>

        {{-- Modal Tambah Akun --}}
        <div x-cloak x-show="createModal" role="dialog" aria-modal="true" aria-labelledby="create-user-title" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-md w-full p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4" @click.away="createModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <h2 id="create-user-title" class="font-heading text-lg font-semibold text-coffee-950">Tambah Akun Baru</h2>
                    <button type="button" @click="createModal = false" aria-label="Tutup dialog" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>

                <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <input type="hidden" name="_admin_user_form" value="create">

                    <div>
                        <label for="create_name" class="block text-xs font-semibold text-coffee-950 mb-1">Nama Lengkap <span class="text-danger">*</span></label>
                        <input id="create_name" type="text" name="name" value="{{ old('_admin_user_form') === 'create' ? old('name') : '' }}" required
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="create_email" class="block text-xs font-semibold text-coffee-950 mb-1">Email <span class="text-danger">*</span></label>
                            <input id="create_email" type="email" name="email" value="{{ old('_admin_user_form') === 'create' ? old('email') : '' }}" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>
                        <div>
                            <label for="create_role" class="block text-xs font-semibold text-coffee-950 mb-1">Peran <span class="text-danger">*</span></label>
                            <select id="create_role" name="role" required class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                <option value="kasir" {{ old('role', 'kasir') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>Pelanggan (User)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="create_phone" class="block text-xs font-semibold text-coffee-950 mb-1">No. WhatsApp</label>
                        <input id="create_phone" type="text" name="phone" value="{{ old('_admin_user_form') === 'create' ? old('phone') : '' }}"
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="create_password" class="block text-xs font-semibold text-coffee-950 mb-1">Kata Sandi <span class="text-danger">*</span></label>
                            <input id="create_password" type="password" name="password" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>
                        <div>
                            <label for="create_password_confirmation" class="block text-xs font-semibold text-coffee-950 mb-1">Konfirmasi <span class="text-danger">*</span></label>
                            <input id="create_password_confirmation" type="password" name="password_confirmation" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                        <button type="button" @click="createModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                        <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Simpan Akun</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Akun --}}
        <div x-cloak x-show="editModal" role="dialog" aria-modal="true" aria-labelledby="edit-user-title" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-md w-full p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4" @click.away="editModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <h2 id="edit-user-title" class="font-heading text-lg font-semibold text-coffee-950">Edit Data Akun</h2>
                    <button type="button" @click="editModal = false" aria-label="Tutup dialog" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>

                <form :action="editAction" method="POST" class="space-y-3.5">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_admin_user_form" value="edit">
                    <input type="hidden" name="_edit_action" :value="editAction">

                    <div>
                        <label for="edit_name" class="block text-xs font-semibold text-coffee-950 mb-1">Nama Lengkap <span class="text-danger">*</span></label>
                        <input id="edit_name" type="text" name="name" x-model="editName" required
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="edit_email" class="block text-xs font-semibold text-coffee-950 mb-1">Email <span class="text-danger">*</span></label>
                            <input id="edit_email" type="email" name="email" x-model="editEmail" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>
                        <div>
                            <label for="edit_role" class="block text-xs font-semibold text-coffee-950 mb-1">Peran <span class="text-danger">*</span></label>
                            <select id="edit_role" name="role" x-model="editRole" required class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                <option value="kasir">Kasir</option>
                                <option value="admin">Admin</option>
                                <option value="user">Pelanggan (User)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="edit_phone" class="block text-xs font-semibold text-coffee-950 mb-1">No. WhatsApp</label>
                        <input id="edit_phone" type="text" name="phone" x-model="editPhone"
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                        <button type="button" @click="editModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                        <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Reset Sandi --}}
        <div x-cloak x-show="resetModal" role="dialog" aria-modal="true" aria-labelledby="reset-user-title" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-md w-full p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4" @click.away="resetModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <h2 id="reset-user-title" class="font-heading text-lg font-semibold text-coffee-950">Reset Kata Sandi</h2>
                    <button type="button" @click="resetModal = false" aria-label="Tutup dialog" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>

                <p class="text-xs text-ink-secondary">
                    Masukkan kata sandi baru untuk akun <strong class="text-coffee-950" x-text="resetUserName"></strong>.
                </p>

                <form :action="resetAction" method="POST" class="space-y-3.5">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="_admin_user_form" value="reset">
                    <input type="hidden" name="_reset_action" :value="resetAction">
                    <input type="hidden" name="_reset_user_name" :value="resetUserName">

                    <div>
                        <label for="reset_password" class="block text-xs font-semibold text-coffee-950 mb-1">Kata Sandi Baru <span class="text-danger">*</span></label>
                        <input id="reset_password" type="password" name="password" required
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <div>
                        <label for="reset_password_confirmation" class="block text-xs font-semibold text-coffee-950 mb-1">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                        <input id="reset_password_confirmation" type="password" name="password_confirmation" required
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                        <button type="button" @click="resetModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                        <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Reset Sandi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
