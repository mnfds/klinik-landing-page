<?php

namespace App\Livewire\Admin\Links;

use App\Models\Links;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;

class Edit extends Component
{
    public bool $showModal = false;
    public ?int $linkId = null;
    public string $text = '';
    public string $url = '';
    public ?string $icon = null;
    public bool $is_active = true;

    #[On('open-edit-link')]
    public function open(int $id)
    {
        $link = Links::findOrFail($id);

        $this->linkId = $link->id;
        $this->text = $link->text;
        $this->url = $link->url;
        $this->icon = $link->icon;
        $this->is_active = $link->is_active;

        $this->resetValidation();
        $this->showModal = true;
    }

    public function close()
    {
        $this->showModal = false;
        $this->reset(['linkId', 'text', 'url', 'icon']);
        $this->is_active = true;
    }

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
            Links::findOrFail($this->linkId)->update([
                'text' => $this->text,
                'url' => $this->url,
                'icon' => $this->icon ?: null,
                'is_active' => $this->is_active,
            ]);

            $this->close();
            $this->dispatch('link-updated');
            $this->dispatch('toast', type: 'success', message: 'Link berhasil diperbarui.');
        } catch (\Throwable $th) {
            $this->dispatch('toast', type: 'error', message: 'Gagal memperbarui link. Silahkan coba lagi');
        }
    }

    public function render()
    {
        return view('livewire.admin.links.edit');
    }
}