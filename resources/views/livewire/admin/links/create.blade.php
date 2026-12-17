<div>
    @if ($showModal)
        <div class="fixed inset-0 bg-charcoal/50 flex items-center justify-center z-50" x-data x-trap.noscroll="true">
            <div class="bg-white rounded-xl p-6 w-full max-w-lg">
                <h3 class="font-fraunces text-lg text-forest mb-4">Tambah Link</h3>

                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-charcoal mb-1">Teks</label>
                        <input type="text" wire:model="text" placeholder="mis. WhatsApp Official"
                            class="w-full rounded-lg border p-2 border-gray-300 focus:border-forest focus:ring-forest">
                        @error('text') <span class="text-blush text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-charcoal mb-1">URL</label>
                        <input type="url" wire:model.blur="url" placeholder="https://..."
                            class="w-full rounded-lg border p-2 border-gray-300 focus:border-forest focus:ring-forest">
                        @error('url') <span class="text-blush text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-charcoal mb-1">Icon</label>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 shrink-0 bg-gradient-to-br from-forest/10 to-gold/10 rounded-lg flex items-center justify-center text-forest/70">
                                <i class="{{ $icon ?: 'fa-solid fa-link' }}"></i>
                            </div>
                            <select wire:model.live="icon"
                                class="w-full rounded-lg border p-2 border-gray-300 focus:border-forest focus:ring-forest">
                                <option value="">Tanpa icon</option>
                                @foreach (\App\Models\Links::ICONS as $class => $label)
                                    <option value="{{ $class }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <span class="text-xs text-gray-400">Icon terisi otomatis dari URL jika dikenali, tetap bisa diubah.</span>
                        @error('icon') <span class="block text-blush text-xs">{{ $message }}</span> @enderror
                    </div>

                    <label class="flex items-center gap-2">
                        <input type="checkbox" wire:model="is_active" class="rounded border-gray-300 text-forest">
                        <span class="text-sm text-charcoal">Tampilkan di halaman kontak</span>
                    </label>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="close"
                            class="px-4 py-2 text-sm rounded-lg border border-charcoal/20">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 text-sm rounded-lg bg-forest text-ivory"
                            wire:loading.attr="disabled" wire:target="save">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>