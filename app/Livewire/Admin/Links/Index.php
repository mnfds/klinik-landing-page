<?php

namespace App\Livewire\Admin\Links;

use App\Models\Links;
use App\Livewire\Concerns\WithCustomPagination;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Kelola Link')]
class Index extends Component
{
    use WithPagination, WithCustomPagination;

    public string $search = '';
    public string $filterStatus = ''; // '', 'active', 'inactive'
    public ?int $deleteId = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    #[On('link-saved')]
    #[On('link-updated')]
    public function refreshList()
    {
        // no-op, render() query ulang tiap request
    }

    public function toggleActive(int $id)
    {
        $link = Links::findOrFail($id);
        $link->update(['is_active' => ! $link->is_active]);

        $this->dispatch('toast', type: 'success', message: $link->is_active ? 'Link diaktifkan.' : 'Link dinonaktifkan.');
    }

    // Tukar urutan dengan item di atas/bawahnya (berlaku ke seluruh daftar, lintas halaman)
    public function move(int $id, string $direction)
    {
        $items = Links::ordered()->get()->values()->all();

        $i = collect($items)->search(fn ($l) => $l->id === $id);
        if ($i === false) {
            return;
        }

        $j = $direction === 'up' ? $i - 1 : $i + 1;
        if (! isset($items[$j])) {
            return;
        }

        [$items[$i], $items[$j]] = [$items[$j], $items[$i]];

        foreach ($items as $k => $item) {
            $item->update(['sort_order' => $k]);
        }
    }

    public function confirmDelete(int $id)
    {
        $this->deleteId = $id;
    }

    public function cancelDelete()
    {
        $this->deleteId = null;
    }

    public function delete()
    {
        try {
            if ($this->deleteId) {
                Links::find($this->deleteId)?->delete();
            }
            $this->deleteId = null;
            $this->dispatch('toast', type: 'success', message: 'Link berhasil dihapus.');
        } catch (\Throwable $th) {
            $this->dispatch('toast', type: 'error', message: 'Gagal menghapus link. silahkan coba lagi.');
        }
    }

    public function render()
    {
        $query = Links::query()
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('text', 'like', '%' . $this->search . '%')
                  ->orWhere('url', 'like', '%' . $this->search . '%');
            }))
            ->when($this->filterStatus === 'active', fn ($q) => $q->where('is_active', true))
            ->when($this->filterStatus === 'inactive', fn ($q) => $q->where('is_active', false))
            ->ordered();

        return view('livewire.admin.links.index', [
            'links' => $query->paginate($this->perPage ?? 10),
            'totalLinks' => Links::count(),
            'totalActive' => Links::where('is_active', true)->count(),
            'totalInactive' => Links::where('is_active', false)->count(),
            // tombol urutan hanya muncul saat daftar tidak sedang difilter
            'canReorder' => $this->search === '' && $this->filterStatus === '',
        ]);
    }
}