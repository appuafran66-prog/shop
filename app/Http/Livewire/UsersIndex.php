<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Livewire\Attributes\Url;
use Illuminate\Support\Facades\Hash;

class UsersIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public $search = '';

    #[Url(except: '')]
    public $roleFilter = '';

    public $perPage = 15;

    // Modal state
    public $showModal = false;
    public $editingUserId;
    public $name;
    public $email;
    public $role;
    public $password;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function filterByRole(string $role): void
    {
        $this->roleFilter = $role;
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->reset(['editingUserId', 'name', 'email', 'role', 'password']);
        $this->showModal = true;
    }

    public function openEditModal($userId)
    {
        $user = User::findOrFail($userId);
        $this->editingUserId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->editingUserId,
            'role' => 'required|in:admin,cashier,vendor,customer',
            'password' => $this->editingUserId ? 'nullable|min:8' : 'required|min:8',
        ]);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->editingUserId) {
            $user = User::findOrFail($this->editingUserId);
            $user->update($data);
            session()->flash('success', 'User updated successfully!');
        } else {
            User::create($data);
            session()->flash('success', 'User created successfully!');
        }

        $this->showModal = false;
        $this->reset(['editingUserId', 'name', 'email', 'role', 'password']);
    }

    public function deleteUser($userId)
    {
        $user = User::findOrFail($userId);
        $user->delete();
        session()->flash('success', 'User deleted successfully!');
    }

    public function render()
    {
        $query = User::query()->orderBy('created_at', 'desc');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('email', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->roleFilter) {
            $query->where('role', $this->roleFilter);
        }

        $users = $query->paginate($this->perPage);

        // Stats
        $totalUsers = User::count();
        $adminCount = User::where('role', 'admin')->count();
        $cashierCount = User::where('role', 'cashier')->count();
        $vendorCount = User::where('role', 'vendor')->count();

        return view('livewire.users-index', compact(
            'users',
            'totalUsers',
            'adminCount',
            'cashierCount',
            'vendorCount'
        ));
    }
}
