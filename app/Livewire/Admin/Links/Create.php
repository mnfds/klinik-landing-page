<?php

namespace App\Livewire\Admin\Links;

use App\Models\Links;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;

class Create extends Component
{
    public bool $showModal = false;
    public string $text = '';
    public string $url = '';
    public ?string $icon = null;
    public bool $is_active = true;

    #[On('open-create-link')]
    public function open()
    {
        $this->reset(['text', 'url', 'icon']);
        $this->is_active = true;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function close()
    {
        $this->showModal = false;
        $this->reset(['text', 'url', 'icon']);
        $this->is_active = true;
    }

    // Saat URL diisi dan icon masih kosong, sarankan icon dari domain
    public function updatedUrl()
    {
        if (! $this->icon) {
            $this->icon = Links::suggestIcon($this->url);
        }
    }

    public function save()
    {
        $this->validate([
            'text' => 'required|string|max:150',
            'url' => 'required|url|max:500',
            'icon' => ['nullable', Rule::in(array_keys(Links::ICONS))],
            'is_active' => 'boolean',
        ]);
        try {
            Links::create([
                'text' => $this->text,
                'url' => $this->url,
                'icon' => $this->icon ?: null,
                'sort_order' => (Links::max('sort_order') ?? 0) + 1,
                'is_active' => $this->is_active,
            ]);

            $this->close();
            $this->dispatch('link-saved');
            $this->dispatch('toast', type: 'success', message: 'Link berhasil disimpan.');
        } catch (\Throwable $th) {
            $this->dispatch('toast', type: 'error', message: 'Gagal menyimpan link. silahkan coba lagi.');
        }
    }

    public function render()
    {
        return view('livewire.admin.links.create');
    }
}