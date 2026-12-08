<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HasLogout;
use App\Livewire\Concerns\RequiresAdminRole;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Kelola Menu & Rasa - Admin NONGKRONG.id')]
class AdminMenu extends Component
{
    use HasLogout;
    use RequiresAdminRole;

    public string $search = '';

    public int $selectedCategoryId = 0;

    public bool $showCreateModal = false;

    public ?int $editingMenuId = null;

    // Form attributes
    public string $name = '';

    public int|string|null $categoryId = null;

    public string $description = '';

    public int|float|string $price = 20000;

    public string $tasteProfile = 'Nutty, Bold';

    public string $image = '';

    public ?string $toastMessage = null;

    public function mount(): void
    {
        $this->categoryId = Category::orderBy('id')->value('id');
    }

    public function toggleAvailability(int $menuId): void
    {
        $menu = Menu::find($menuId);
        if ($menu) {
            $menu->update([
                'is_available' => ! $menu->is_available,
            ]);
            $status = $menu->is_available ? 'Tersedia' : 'Habis';
            $this->triggerToast("Status {$menu->name} diubah menjadi {$status}!");
        }
    }

    public function openCreateModal(): void
    {
        $this->reset(['editingMenuId', 'name', 'description', 'price', 'tasteProfile', 'image']);
        $this->categoryId = Category::orderBy('id')->value('id');
        $this->resetValidation();
        $this->showCreateModal = true;
    }

    public function openEditModal(int $menuId): void
    {
        $menu = Menu::find($menuId);
        if (! $menu) {
            return;
        }

        $this->editingMenuId = $menu->id;
        $this->name = $menu->name;
        $this->categoryId = $menu->category_id;
        $this->description = $menu->description ?? '';
        $this->price = (int) $menu->price;
        $this->tasteProfile = implode(', ', $menu->taste_tags);
        $this->image = $menu->image ?? '';
        $this->resetValidation();
        $this->showCreateModal = true;
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
        $this->editingMenuId = null;
        $this->resetValidation();
    }

    public function saveMenu(): void
    {
        $this->validate([
            'name' => 'required|string|min:3|max:150',
            'categoryId' => 'required|integer|exists:categories,id',
            'price' => 'required|numeric|min:1000',
            'description' => 'nullable|string',
            'tasteProfile' => 'nullable|string|max:255',
            'image' => $this->editingMenuId ? 'nullable|string|max:255' : 'required|string|max:255',
        ], [
            'image.required' => 'Gambar menu wajib diisi (URL https://... atau path images/...).',
        ]);

        $tasteTags = array_values(array_filter(
            array_map('trim', explode(',', $this->tasteProfile)),
            fn (string $tag): bool => $tag !== ''
        ));

        $payload = [
            'category_id' => (int) $this->categoryId,
            'name' => trim($this->name),
            'description' => trim($this->description) !== '' ? trim($this->description) : null,
            'price' => (float) $this->price,
            'taste_profile' => $tasteTags,
            'image' => trim($this->image) !== '' ? trim($this->image) : null,
        ];

        if ($this->editingMenuId) {
            $menu = Menu::find($this->editingMenuId);
            if (! $menu) {
                $this->closeCreateModal();
                $this->triggerToast('Menu tidak ditemukan.');

                return;
            }

            $menu->update($payload);
            $this->closeCreateModal();
            $this->triggerToast("Menu {$menu->name} berhasil diperbarui!");

            return;
        }

        $menu = Menu::create([
            ...$payload,
            'slug' => Str::slug($this->name).'-'.Str::lower(Str::random(4)),
            'is_available' => true,
        ]);

        $this->closeCreateModal();
        $this->triggerToast("Menu {$menu->name} berhasil ditambahkan!");
    }

    public function deleteMenu(int $menuId): void
    {
        $menu = Menu::withCount('orderItems')->find($menuId);
        if (! $menu) {
            return;
        }

        $name = $menu->name;

        if ($menu->order_items_count > 0) {
            $menu->update(['is_available' => false]);
            $this->triggerToast("Menu '{$name}' memiliki riwayat pesanan sehingga tidak dapat dihapus fisik. Statusnya telah otomatis dinonaktifkan (Habis).");

            return;
        }

        $menu->delete();
        $this->triggerToast("Menu '{$name}' berhasil dihapus.");
    }

    protected function triggerToast(string $message): void
    {
        $this->toastMessage = $message;
        $this->dispatch('toast-notify');
    }

    public function render()
    {
        $categories = Category::all();

        $query = Menu::with('category')->latest();

        if ($this->selectedCategoryId > 0) {
            $query->where('category_id', $this->selectedCategoryId);
        }

        if (trim($this->search) !== '') {
            $query->where('name', 'like', '%'.trim($this->search).'%');
        }

        $menus = $query->paginate(15);

        return view('livewire.admin.AdminMenu', [
            'categories' => $categories,
            'menus' => $menus,
        ]);
    }
}
