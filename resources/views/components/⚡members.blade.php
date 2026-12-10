<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithPagination;
    use WithFileUploads;

    public string $search = '';
    public int $perPage = 10;
    public string $sortField = 'name';
    public string $sortDirection = 'asc';
    public bool $showCreateModal = false;
    public bool $showViewModal = false;
    public bool $showEditModal = false;
    public bool $showDeleteModal = false;

    public ?int $memberId = null;

    public string $viewName = '';
    public string $viewEmail = '';
    public string $viewFitnessGoal = '';
    public string $viewWeight = '';
    public string $viewHeight = '';
    public string $viewLastLogin = '';
    public string $deleteName = '';

    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $fitness_goal = '';
    public string $weight = '';
    public string $height = '';
    public string $gender = '';
    public string $birth_date = '';
    public string $membership_status = 'member';

    public string $viewGender = '';
    public string $viewBirthDate = '';
    public string $viewMembershipStatus = 'member';

    public $profilePicture;

    public function mount(): void
    {
        $viewId = (int) request('view', 0);
        $editId = (int) request('edit', 0);
        $deleteId = (int) request('delete', 0);

        if ($viewId) {
            $this->viewMember($viewId);
        } elseif ($editId) {
            $this->editMember($editId);
        } elseif ($deleteId) {
            $this->confirmDelete($deleteId);
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if (! in_array($field, ['name', 'email', 'last_login'], true)) {
            return;
        }

        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }

    public function updatedSortField(): void
    {
        $this->resetPage();
    }

    public function updatedSortDirection(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->reset(['name', 'email', 'password', 'fitness_goal', 'weight', 'height', 'gender', 'birth_date', 'membership_status', 'profilePicture']);
        $this->membership_status = 'member';
        $this->showCreateModal = true;
    }

    public function createMember(): void
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:8',
            'fitness_goal' => 'nullable|string|max:255',
            'weight' => 'nullable|numeric|min:1|max:999',
            'height' => 'nullable|numeric|min:1|max:999',
            'gender' => 'nullable|in:male,female,other',
            'birth_date' => 'nullable|date|before_or_equal:today',
            'membership_status' => 'required|in:member,non_member',
            'profilePicture' => 'nullable|image|max:2048',
        ]);

        try {
            $profilePicturePath = $this->profilePicture ? $this->profilePicture->store('profile_pictures', 'public') : 'default.png';

            User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'role' => 'user',
                'goal' => 'General fitness',
                'fitness_goal' => $this->fitness_goal ?: null,
                'weight' => $this->weight ?: null,
                'height' => $this->height ?: null,
                'profile_picture' => $profilePicturePath,
                'coach_style' => 'balanced',
                'gender' => $this->gender ?: null,
                'birth_date' => $this->birth_date ?: null,
                'membership_status' => $this->membership_status,
            ]);
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to create member. Please try again.');
            return;
        }

        $this->showCreateModal = false;
        $this->reset(['memberId', 'name', 'email', 'password', 'fitness_goal', 'weight', 'height', 'gender', 'birth_date', 'membership_status', 'profilePicture']);
        session()->flash('success', 'Member created successfully.');
    }

    public function viewMember(int $id): void
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showDeleteModal = false;

        if (! User::where('id', $id)->where('role', 'user')->exists()) {
            session()->flash('error', 'Member not found.');
            $this->showViewModal = false;
            return;
        }

        $member = User::find($id);
        $this->memberId = $member->id;
        $this->viewName = $member->name;
        $this->viewEmail = $member->email;
        $this->viewFitnessGoal = $member->fitness_goal ?: $member->goal ?: 'General fitness';
        $this->viewWeight = $member->weight !== null ? (string) $member->weight : '';
        $this->viewHeight = $member->height !== null ? (string) $member->height : '';
        $this->viewGender = $member->gender ?: '';
        $this->viewBirthDate = $member->birth_date ? Carbon::parse($member->birth_date)->format('M d, Y') : '—';
        $this->viewMembershipStatus = $member->membership_status ?: 'member';
        $this->viewLastLogin = $member->last_login ? $member->last_login->format('M d, Y g:i A') : 'Never';
        $this->showViewModal = true;
    }

    public function editMember(int $id): void
    {
        $this->showCreateModal = false;
        $this->showViewModal = false;
        $this->showDeleteModal = false;

        $member = User::findOrFail($id);
        $this->memberId = $member->id;
        $this->name = $member->name;
        $this->email = $member->email;
        $this->fitness_goal = $member->fitness_goal ?: '';
        $this->weight = $member->weight !== null ? (string) $member->weight : '';
        $this->height = $member->height !== null ? (string) $member->height : '';
        $this->password = '';
        $this->gender = $member->gender ?: '';
        $this->birth_date = $member->birth_date ? Carbon::parse($member->birth_date)->toDateString() : '';
        $this->membership_status = $member->membership_status ?: 'member';
        $this->showEditModal = true;
    }

    public function updateMember(): void
    {
        $member = User::findOrFail($this->memberId);

        $this->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email,'.$member->id,
            'fitness_goal' => 'nullable|string|max:255',
            'weight' => 'nullable|numeric|min:1|max:999',
            'height' => 'nullable|numeric|min:1|max:999',
            'password' => 'nullable|string|min:8',
            'gender' => 'nullable|in:male,female,other',
            'birth_date' => 'nullable|date|before_or_equal:today',
            'membership_status' => 'required|in:member,non_member',
            'profilePicture' => 'nullable|image|max:2048',
        ]);

        try {
            $member->name = $this->name;
            $member->email = $this->email;
            $member->fitness_goal = $this->fitness_goal ?: null;
            $member->weight = $this->weight ?: null;
            $member->height = $this->height ?: null;
            $member->gender = $this->gender ?: null;
            $member->birth_date = $this->birth_date ?: null;
            $member->membership_status = $this->membership_status;
            if ($this->password !== '') {
                $member->password = Hash::make($this->password);
            }
            if ($this->profilePicture) {
                // Delete old profile picture if not the default one
                if ($member->profile_picture !== 'default.png') {
                    \Storage::disk('public')->delete($member->profile_picture);
                }
                $member->profile_picture = $this->profilePicture->store('profile_pictures', 'public');
            }
            $member->save();
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update member. Please try again.');
            return;
        }

        $this->showEditModal = false;
        $this->reset(['memberId', 'name', 'email', 'password', 'fitness_goal', 'weight', 'height', 'gender', 'birth_date', 'membership_status']);
        session()->flash('success', 'Member updated successfully.');
    }

    public function confirmDelete(int $id): void
    {
        $this->showCreateModal = false;
        $this->showViewModal = false;
        $this->showEditModal = false;

        $member = User::findOrFail($id);
        $this->memberId = $member->id;
        $this->deleteName = $member->name;
        $this->showDeleteModal = true;
    }

    public function deleteMember(): void
    {
        if ($this->memberId === auth()->id()) {
            session()->flash('error', 'You cannot delete the currently signed-in account.');
            $this->showDeleteModal = false;
            return;
        }

        try {
            User::where('id', $this->memberId)->where('role', 'user')->delete();
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to delete member. Please try again.');
            $this->showDeleteModal = false;
            return;
        }

        $this->showDeleteModal = false;
        $this->reset(['memberId', 'deleteName', 'gender', 'birth_date', 'membership_status']);
        session()->flash('success', 'Member deleted successfully.');
    }

    public function closeModals(): void
    {
        $this->showCreateModal = false;
        $this->showViewModal = false;
        $this->showEditModal = false;
        $this->showDeleteModal = false;
        $this->reset(['memberId', 'viewName', 'viewEmail', 'viewFitnessGoal', 'viewWeight', 'viewHeight', 'viewLastLogin', 'viewGender', 'viewBirthDate', 'viewMembershipStatus', 'deleteName', 'gender', 'birth_date', 'membership_status']);
        $this->resetErrorBag();
    }

    public function with(): array
    {
        $members = User::query()
            ->where('role', 'user')
            ->where(function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return ['members' => $members];
    }
};
?>

<x-layouts.app>
    <div>
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div><h1 class="text-2xl font-bold text-slate-900">Members</h1><p class="mt-1 text-sm text-slate-500">Manage customer profiles and membership records.</p></div>
            @if(auth()->user()->isAdmin())<button wire:click="openCreate" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-bold text-white">Add member</button>@endif
        </div>

        @if(session('success'))<div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">{{ session('error') }}</div>@endif

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white">
            <div class="border-b border-slate-200 p-4">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div class="relative max-w-md flex-1">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input wire:model.live.debounce.300ms="search" placeholder="Search name or email" class="w-full rounded-lg border border-slate-300 py-2.5 pl-9 pr-3 text-sm">
                    </div>
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-slate-500">Show</span>
                            <select wire:model="perPage" class="rounded-lg border border-slate-300 text-sm">
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                            <span class="text-sm text-slate-500">entries</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-slate-500">Sort by</span>
                            <select wire:model="sortField" class="rounded-lg border border-slate-300 text-sm">
                                <option value="name">Name</option>
                                <option value="email">Email</option>
                                <option value="last_login">Last login</option>
                            </select>
                            <select wire:model="sortDirection" class="rounded-lg border border-slate-300 text-sm">
                                <option value="asc">Ascending</option>
                                <option value="desc">Descending</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3"><button type="button" wire:click="sortBy('name')" class="flex items-center gap-1">Member @if($sortField === 'name')<i class="fa-solid {{ $sortDirection === 'asc' ? 'fa-arrow-up' : 'fa-arrow-down' }} text-[10px]"></i>@endif</button></th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($members as $member)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($member->profile_picture && $member->profile_picture !== 'default.png')
                                            <img src="{{ asset('storage/'.$member->profile_picture) }}" class="h-10 w-10 rounded-full object-cover" alt="{{ $member->name }}">
                                        @else
                                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-sm font-bold text-slate-600">{{ strtoupper(substr($member->name, 0, 1)) }}</div>
                                        @endif
                                        <div><p class="font-semibold text-slate-900">{{ $member->name }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $member->email }}</p></div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Active</span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-1">
                                        <a href="{{ route('members') }}?view={{ $member->id }}" class="rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100" title="View"><i class="fa-solid fa-eye mr-1"></i>View</a>
                                        <a href="{{ route('members') }}?edit={{ $member->id }}" class="rounded-lg px-3 py-2 text-xs font-semibold text-blue-600 hover:bg-blue-50" title="Edit"><i class="fa-solid fa-pen mr-1"></i>Edit</a>
                                        <a href="{{ route('members') }}?delete={{ $member->id }}" class="rounded-lg px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50" title="Delete"><i class="fa-solid fa-trash mr-1"></i>Delete</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-12 text-center text-slate-400">No members found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 p-4">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div class="text-sm text-slate-500">
                        Showing <span class="font-semibold">{{ $members->firstItem() }}</span> to <span class="font-semibold">{{ $members->lastItem() }}</span> of <span class="font-semibold">{{ $members->total() }}</span> entries
                    </div>
                    <div>
                        {{ $members->links() }}
                    </div>
                </div>
            </div>
        </section>

        @if($showCreateModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/40 p-4">
                <div class="w-full max-w-lg rounded-xl bg-white shadow-2xl">
                    <div class="flex items-center justify-between border-b px-6 py-4">
                        <h2 class="font-bold">Add member</h2>
                        <a href="{{ route('members') }}" class="text-slate-400 hover:text-slate-700">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                    </div>
                    <form wire:submit="createMember" class="space-y-4 p-6" enctype="multipart/form-data">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Name</label>
                                <input wire:model="name" class="w-full rounded-lg border px-3 py-2.5">
                                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Email</label>
                                <input type="email" wire:model="email" class="w-full rounded-lg border px-3 py-2.5">
                                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Password</label>
                                <input type="password" wire:model="password" class="w-full rounded-lg border px-3 py-2.5">
                                @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Fitness goal</label>
                                <input wire:model="fitness_goal" class="w-full rounded-lg border px-3 py-2.5">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Weight (kg)</label>
                                <input type="number" wire:model="weight" class="w-full rounded-lg border px-3 py-2.5">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Height (cm)</label>
                                <input type="number" wire:model="height" class="w-full rounded-lg border px-3 py-2.5">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Gender</label>
                                <select wire:model="gender" class="w-full rounded-lg border px-3 py-2.5"><option value="">Select gender</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Birth date</label>
                                <input type="date" wire:model="birth_date" class="w-full rounded-lg border px-3 py-2.5">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Membership status</label>
                                <select wire:model="membership_status" class="w-full rounded-lg border px-3 py-2.5"><option value="member">Member</option><option value="non_member">Non-member</option></select>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Profile picture</label>
                                <input type="file" wire:model="profilePicture" class="w-full rounded-lg border px-3 py-2.5">
                                @error('profilePicture')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="flex justify-end gap-2 border-t pt-4">
                            <a href="{{ route('members') }}" class="rounded-lg border px-4 py-2.5 text-sm font-semibold">Cancel</a>
                            <button type="submit" wire:loading.attr="disabled" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-bold text-white">Create member</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        @if($showViewModal && $memberId)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/40 p-4">
                <div class="w-full max-w-md rounded-xl bg-white shadow-2xl">
                    <div class="flex items-center justify-between border-b px-6 py-4">
                        <h2 class="font-bold">Member details</h2>
                        <a href="{{ route('members') }}" class="text-slate-400 hover:text-slate-700">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                    </div>
                    <div class="space-y-4 p-6">
                        <div class="flex items-center gap-3 rounded-lg bg-slate-50 p-4">
                            @php $viewProfile = User::find($memberId)?->profile_picture; @endphp
                            @if($viewProfile && $viewProfile !== 'default.png')
                                <img src="{{ asset('storage/'.$viewProfile) }}" class="h-14 w-14 rounded-full object-cover" alt="{{ $viewName }}">
                            @else
                                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-200 text-lg font-bold text-slate-600">{{ strtoupper(substr($viewName, 0, 1)) }}</div>
                            @endif
                            <div><p class="font-bold text-slate-900">{{ $viewName }}</p><p class="text-sm text-slate-500">{{ $viewEmail }}</p></div>
                        </div>
                        <dl class="grid grid-cols-2 gap-4 text-sm">
                            <div><dt class="text-slate-500">Fitness goal</dt><dd class="mt-1 font-semibold">{{ $viewFitnessGoal ?: 'General fitness' }}</dd></div>
                            <div><dt class="text-slate-500">Weight</dt><dd class="mt-1 font-semibold">{{ $viewWeight ? $viewWeight.' kg' : '—' }}</dd></div>
                            <div><dt class="text-slate-500">Height</dt><dd class="mt-1 font-semibold">{{ $viewHeight ? $viewHeight.' cm' : '—' }}</dd></div>
                            <div><dt class="text-slate-500">Gender</dt><dd class="mt-1 font-semibold">{{ $viewGender ? ucfirst($viewGender) : '—' }}</dd></div>
                            <div><dt class="text-slate-500">Birth date</dt><dd class="mt-1 font-semibold">{{ $viewBirthDate ?: '—' }}</dd></div>
                            <div><dt class="text-slate-500">Membership</dt><dd class="mt-1 font-semibold">{{ str_replace('_', '-', ucfirst($viewMembershipStatus)) }}</dd></div>
                            <div><dt class="text-slate-500">Last login</dt><dd class="mt-1 font-semibold">{{ $viewLastLogin }}</dd></div>
                        </dl>
                    </div>
                    <div class="flex justify-end border-t px-6 py-4"><a href="{{ route('members') }}" class="rounded-lg border px-4 py-2 text-sm font-semibold">Close</a></div>
                </div>
            </div>
        @endif

        @if($showEditModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/40 p-4">
                <div class="w-full max-w-lg rounded-xl bg-white shadow-2xl">
                    <div class="flex items-center justify-between border-b px-6 py-4">
                        <h2 class="font-bold">Edit member</h2>
                        <a href="{{ route('members') }}"><i class="fa-solid fa-xmark"></i></a>
                    </div>
                    <form method="POST" action="{{ route('members.update', $memberId) }}" enctype="multipart/form-data" class="space-y-4 p-6">
                        @csrf
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Name</label>
                                <input name="name" wire:model="name" class="w-full rounded-lg border px-3 py-2.5">
                                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Email</label>
                                <input name="email" type="email" wire:model="email" class="w-full rounded-lg border px-3 py-2.5">
                                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">New password</label>
                                <input name="password" type="password" wire:model="password" class="w-full rounded-lg border px-3 py-2.5">
                                <p class="mt-1 text-xs text-slate-400">Leave blank to keep current password.</p>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Fitness goal</label>
                                <input name="fitness_goal" wire:model="fitness_goal" class="w-full rounded-lg border px-3 py-2.5">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Weight (kg)</label>
                                <input name="weight" type="number" wire:model="weight" class="w-full rounded-lg border px-3 py-2.5">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Height (cm)</label>
                                <input name="height" type="number" wire:model="height" class="w-full rounded-lg border px-3 py-2.5">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Gender</label>
                                <select name="gender" wire:model="gender" class="w-full rounded-lg border px-3 py-2.5"><option value="">Select gender</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Birth date</label>
                                <input name="birth_date" type="date" wire:model="birth_date" class="w-full rounded-lg border px-3 py-2.5">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Membership status</label>
                                <select name="membership_status" wire:model="membership_status" class="w-full rounded-lg border px-3 py-2.5"><option value="member">Member</option><option value="non_member">Non-member</option></select>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold">Profile picture</label>
                                <input type="file" name="profile_picture" accept="image/*" wire:model="profilePicture" class="w-full rounded-lg border px-3 py-2.5">
                                @error('profilePicture')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="flex justify-end gap-2 border-t pt-4">
                            <a href="{{ route('members') }}" class="rounded-lg border px-4 py-2.5 text-sm font-semibold">Cancel</a>
                            <button type="submit" wire:loading.attr="disabled" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-bold text-white">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        @if($showDeleteModal && $memberId)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/40 p-4">
                <div class="w-full max-w-sm rounded-xl bg-white shadow-2xl">
                    <div class="p-6">
                        <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-full bg-red-50 text-red-600">
                            <i class="fa-solid fa-trash"></i>
                        </div>
                        <h2 class="text-lg font-bold">Delete member?</h2>
                        <p class="mt-2 text-sm text-slate-500">Move <strong>{{ $deleteName }}</strong> to the Recycle Bin? You can restore this member later.</p>
                    </div>
                    <div class="flex justify-end gap-2 border-t px-6 py-4">
                        <a href="{{ route('members') }}" class="rounded-lg border px-4 py-2 text-sm font-semibold">Cancel</a>
                        <button wire:click="deleteMember" wire:loading.attr="disabled" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-white">Delete</button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-layouts.app>