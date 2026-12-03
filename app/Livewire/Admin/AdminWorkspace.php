<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HasLogout;
use App\Livewire\Concerns\RequiresAdminRole;
use App\Models\Table;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Mini Window Operasional - Admin NONGKRONG.id')]
class AdminWorkspace extends Component
{
    use HasLogout;
    use RequiresAdminRole;

    /**
     * Supported embedded role workspaces inside Admin Mini Window.
     *
     * @var array<string, array{title: string, badge: string, icon: string, route: string, params: array<string, mixed>, path: string}>
     */
    public const ROLE_VIEWS = [
        'kitchen' => [
            'title' => 'Kitchen Kanban KDS',
            'badge' => 'Barista & Dapur',
            'icon' => 'kanban',
            'route' => 'staff.kitchen-board',
            'params' => [],
            'path' => '/staff/pos/kitchen-board',
        ],
        'cashier' => [
            'title' => 'Kasir Walk-in POS',
            'badge' => 'Kasir POS',
            'icon' => 'monitor',
            'route' => 'staff.cashier-tables',
            'params' => [],
            'path' => '/staff/pos/tables',
        ],
        'cleaner' => [
            'title' => 'Tim Kebersihan',
            'badge' => 'Cleaning Board',
            'icon' => 'brush',
            'route' => 'staff.cleaning-board',
            'params' => [],
            'path' => '/staff/cleaning-board',
        ],
        'customer' => [
            'title' => 'Katalog Tamu (Meja)',
            'badge' => 'Pelanggan',
            'icon' => 'smartphone',
            'route' => 'customer.order',
            'params' => ['admin_preview' => 1],
            'path' => '/order',
        ],
    ];

    public string $role = 'kitchen';

    /**
     * Initialize selected role view and prepare preview table session for customer catalog.
     */
    public function mount(?string $role = 'kitchen'): void
    {
        $key = strtolower(trim((string) $role));
        $this->role = array_key_exists($key, self::ROLE_VIEWS) ? $key : 'kitchen';

        if ($this->role === 'customer') {
            $this->ensurePreviewTableSession();
        }
    }

    /**
     * Bind a default table in session so Admin can preview CustomerOrder directly without losing Admin auth.
     */
    protected function ensurePreviewTableSession(): void
    {
        if (session()->has('table_id')) {
            return;
        }

        $table = Table::where('status', 'available')->orderBy('table_number')->first()
            ?? Table::orderBy('table_number')->first();

        if ($table) {
            session([
                'table_id' => $table->id,
                'table_number' => $table->table_number,
                'access_code' => $table->access_code,
                'customer_name' => session('customer_name') ?: 'Pratinjau Admin',
            ]);
        }
    }

    public function render()
    {
        $activeMeta = self::ROLE_VIEWS[$this->role];
        $iframeUrl = route($activeMeta['route'], $activeMeta['params']);
        $standaloneUrl = route($activeMeta['route'], $activeMeta['params']);

        return view('livewire.admin.AdminWorkspace', [
            'roles' => self::ROLE_VIEWS,
            'activeMeta' => $activeMeta,
            'iframeUrl' => $iframeUrl,
            'standaloneUrl' => $standaloneUrl,
        ]);
    }
}
