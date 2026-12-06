@extends('layouts.admin')

@section('heading', 'Menu Categories')

@section('content')
<div
    x-data="{
        addModalOpen: {{ $errors->any() ? 'true' : 'false' }},
        editModalOpen: false,
        editForm: {
            action: '',
            name: '',
            description: '',
            sort_order: 0,
            is_active: true,
        },
        openEdit(cat) {
            this.editForm = { ...cat };
            this.editModalOpen = true;
        }
    }"
    class="space-y-6"
>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-[#77717A]">Organize menu sections, display order, and category visibility.</p>
        <button type="button" @click="addModalOpen = true" class="admin-btn-accent">
            <x-admin.icon name="plus" class="h-4 w-4" />
            <span>Add Category</span>
        </button>
    </div>

    @if($categories->isEmpty())
        <x-admin.empty-state
            icon="layers"
            title="No categories created yet"
            description="Create categories such as Hot Beverages, Burgers, Momos, or Desserts to organize your menu."
        >
            <button type="button" @click="addModalOpen = true" class="admin-btn-accent">Create Category</button>
        </x-admin.empty-state>
    @else
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($categories as $category)
                @php
                    $catImageUrl = $category->image_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($category->image_path) : null;
                    $payload = [
                        'action' => route('admin.categories.update', $category),
                        'name' => $category->name,
                        'description' => (string) ($category->description ?? ''),
                        'sort_order' => (int) $category->sort_order,
                        'is_active' => (bool) $category->is_active,
                    ];
                @endphp
                <article class="admin-card flex flex-col justify-between p-5 transition hover:border-[#F6A9CA]">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                @if($catImageUrl)
                                    <img src="{{ $catImageUrl }}" alt="{{ $category->name }}" class="h-12 w-12 flex-shrink-0 rounded-xl border border-[#F1E3EA] object-cover">
                                @else
                                    <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-[#FFF0F6] text-[#85134B]">
                                        <x-admin.icon name="layers" class="h-5 w-5" />
                                    </span>
                                @endif
                                <div>
                                    <h2 class="text-base font-bold text-[#24212A]">{{ $category->name }}</h2>
                                    <p class="text-xs text-[#77717A]">{{ $category->items_count }} {{ \Illuminate\Support\Str::plural('item', $category->items_count) }} · Order #{{ $category->sort_order }}</p>
                                </div>
                            </div>
                            <x-admin.badge :variant="$category->is_active ? 'active' : 'inactive'" dot>
                                {{ $category->is_active ? 'Active' : 'Inactive' }}
                            </x-admin.badge>
                        </div>

                        @if($category->description)
                            <p class="mt-3 text-xs text-[#77717A]">{{ $category->description }}</p>
                        @endif
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-2 border-t border-[#F1E3EA] pt-3">
                        <button type="button" @click="openEdit(@js($payload))" class="admin-btn-secondary py-1.5 text-xs">
                            <x-admin.icon name="edit" class="h-3.5 w-3.5" />
                            <span>Edit Category</span>
                        </button>

                        @if($category->items_count === 0)
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this empty category?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-btn-danger py-1.5">
                                    <x-admin.icon name="trash-2" class="h-3.5 w-3.5" />
                                    <span>Delete</span>
                                </button>
                            </form>
                        @else
                            <span class="text-[11px] text-[#77717A]">In use</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{-- Add Category Modal --}}
    <x-admin.modal name="addModalOpen" title="Add New Category" maxWidth="max-w-lg">
        <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="admin-label">Category Name</label>
                <input type="text" name="name" required maxlength="120" placeholder="e.g., Signature Shakes" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Description (optional)</label>
                <textarea name="description" rows="2" maxlength="500" placeholder="Shown on menu section headers..." class="admin-input"></textarea>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="admin-label">Display Order</label>
                    <input type="number" name="sort_order" min="0" max="65535" value="0" class="admin-input">
                </div>
                <div class="flex items-end pb-2">
                    <label class="flex items-center gap-2 text-sm font-medium text-[#24212A]">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]">
                        <span>Active</span>
                    </label>
                </div>
            </div>
            <div>
                <label class="admin-label">Category Image (optional)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-xs text-[#77717A] file:mr-3 file:rounded-xl file:border-0 file:bg-[#FFF0F6] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-[#85134B]">
            </div>
            <div class="flex justify-end gap-2 border-t border-[#F1E3EA] pt-4">
                <button type="button" @click="addModalOpen = false" class="admin-btn-secondary">Cancel</button>
                <button type="submit" class="admin-btn-accent">Create Category</button>
            </div>
        </form>
    </x-admin.modal>

    {{-- Edit Category Modal --}}
    <x-admin.modal name="editModalOpen" title="Edit Category" maxWidth="max-w-lg">
        <form method="POST" :action="editForm.action" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="admin-label">Category Name</label>
                <input type="text" name="name" x-model="editForm.name" required maxlength="120" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Description (optional)</label>
                <textarea name="description" rows="2" maxlength="500" x-model="editForm.description" class="admin-input"></textarea>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="admin-label">Display Order</label>
                    <input type="number" name="sort_order" min="0" max="65535" x-model="editForm.sort_order" class="admin-input">
                </div>
                <div class="flex items-end pb-2">
                    <label class="flex items-center gap-2 text-sm font-medium text-[#24212A]">
                        <input type="checkbox" name="is_active" value="1" x-model="editForm.is_active" class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]">
                        <span>Active</span>
                    </label>
                </div>
            </div>
            <div>
                <label class="admin-label">Replace Image (optional)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-xs text-[#77717A] file:mr-3 file:rounded-xl file:border-0 file:bg-[#FFF0F6] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-[#85134B]">
            </div>
            <div class="flex justify-end gap-2 border-t border-[#F1E3EA] pt-4">
                <button type="button" @click="editModalOpen = false" class="admin-btn-secondary">Cancel</button>
                <button type="submit" class="admin-btn-primary">Save Changes</button>
            </div>
        </form>
    </x-admin.modal>
</div>
@endsection
