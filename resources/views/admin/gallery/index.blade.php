@extends('layouts.admin')

@section('heading', 'Café Gallery')

@section('content')
<div
    x-data="{
        addModalOpen: {{ $errors->any() ? 'true' : 'false' }},
        editModalOpen: false,
        editForm: {
            action: '',
            title: '',
            category: 'Ambience',
            caption: '',
            alt_text: '',
            sort_order: 1,
            is_active: true,
        },
        openEdit(photo) {
            this.editForm = { ...photo };
            this.editModalOpen = true;
        }
    }"
    class="space-y-6"
>
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm text-[#77717A]">Manage authentic café photographs displayed in the website gallery, control ordering, and toggle visibility.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('home') }}#gallery" target="_blank" class="admin-btn-secondary">
                <x-admin.icon name="external-link" class="h-4 w-4" />
                <span>View Public Gallery</span>
            </a>
            <button type="button" @click="addModalOpen = true" class="admin-btn-accent">
                <x-admin.icon name="plus" class="h-4 w-4" />
                <span>Add Photograph</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-admin.stat-card label="Total Photographs" :value="$totalCount" icon="image" tone="pink" />
        <x-admin.stat-card label="Published on Website" :value="$activeCount" icon="check-circle" tone="green" />
        <x-admin.stat-card label="Hidden from Public" :value="$hiddenCount" icon="eye" tone="amber" />
    </div>

    @if($errors->any())
        <div class="rounded-2xl border border-[#DC3545]/25 bg-[#DC3545]/10 px-4 py-3 text-sm text-[#DC3545]">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($photos->isEmpty())
        <x-admin.empty-state
            icon="image"
            title="No gallery photographs yet"
            description="Upload original café interior, decor, storefront, and food photographs to showcase The Kafé."
        >
            <button type="button" @click="addModalOpen = true" class="admin-btn-accent">Upload First Photo</button>
        </x-admin.empty-state>
    @else
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($photos as $index => $photo)
                @php
                    $payload = [
                        'action' => route('admin.gallery.update', $photo),
                        'title' => $photo->title,
                        'category' => $photo->category,
                        'caption' => (string) ($photo->caption ?? ''),
                        'alt_text' => $photo->alt_text,
                        'sort_order' => (int) $photo->sort_order,
                        'is_active' => (bool) $photo->is_active,
                    ];
                @endphp
                <article class="admin-card flex flex-col justify-between overflow-hidden transition hover:border-[#F6A9CA]">
                    <div>
                        <div class="relative aspect-[4/3] overflow-hidden bg-[#FFF5F8]">
                            <img
                                src="{{ $photo->imageUrl() }}"
                                alt="{{ $photo->alt_text }}"
                                loading="lazy"
                                class="h-full w-full object-cover object-center"
                            >
                            <div class="absolute left-3 top-3 flex items-center gap-1.5">
                                <span class="rounded-full bg-[#24212A]/80 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-white backdrop-blur-sm">
                                    #{{ $photo->sort_order }} · {{ $photo->category }}
                                </span>
                            </div>
                            <div class="absolute right-3 top-3">
                                <x-admin.badge :variant="$photo->is_active ? 'active' : 'inactive'" dot>
                                    {{ $photo->is_active ? 'Published' : 'Hidden' }}
                                </x-admin.badge>
                            </div>
                        </div>

                        <div class="p-4">
                            <h2 class="text-base font-bold text-[#24212A]">{{ $photo->title }}</h2>
                            @if($photo->caption)
                                <p class="mt-1 line-clamp-2 text-xs text-[#77717A]">{{ $photo->caption }}</p>
                            @endif
                            <p class="mt-2 text-[11px] text-[#77717A]/80">
                                @if($photo->width && $photo->height)
                                    {{ $photo->width }}×{{ $photo->height }}px ·
                                @endif
                                Alt: {{ \Illuminate\Support\Str::limit($photo->alt_text, 64) }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-[#F1E3EA] bg-[#FFF5F8]/50 px-4 py-3">
                        <div class="flex items-center gap-1.5">
                            @if(! $loop->first)
                                <form method="POST" action="{{ route('admin.gallery.reorder') }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="gallery_photo_id" value="{{ $photo->id }}">
                                    <input type="hidden" name="direction" value="up">
                                    <button type="submit" title="Move earlier" class="admin-btn-secondary px-2.5 py-1.5 text-xs">&uarr;</button>
                                </form>
                            @endif
                            @if(! $loop->last)
                                <form method="POST" action="{{ route('admin.gallery.reorder') }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="gallery_photo_id" value="{{ $photo->id }}">
                                    <input type="hidden" name="direction" value="down">
                                    <button type="submit" title="Move later" class="admin-btn-secondary px-2.5 py-1.5 text-xs">&darr;</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.gallery.toggle', $photo) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="admin-btn-secondary py-1.5 text-xs">
                                    {{ $photo->is_active ? 'Hide' : 'Publish' }}
                                </button>
                            </form>
                        </div>

                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="openEdit(@js($payload))" class="admin-btn-secondary py-1.5 text-xs">
                                <x-admin.icon name="edit" class="h-3.5 w-3.5" />
                                <span>Edit</span>
                            </button>
                            <form method="POST" action="{{ route('admin.gallery.destroy', $photo) }}" onsubmit="return confirm('Remove this gallery photograph?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-btn-danger py-1.5">
                                    <x-admin.icon name="trash-2" class="h-3.5 w-3.5" />
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{-- Add Gallery Photo Modal --}}
    <x-admin.modal name="addModalOpen" title="Add Café Photograph" maxWidth="max-w-lg">
        <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="admin-label">Photograph File</label>
                <input type="file" name="image" required accept=".jpg,.jpeg,.png,.webp,.avif" class="block w-full text-xs text-[#77717A] file:mr-3 file:rounded-xl file:border-0 file:bg-[#FFF0F6] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-[#85134B]">
                <p class="mt-1 text-[11px] text-[#77717A]">JPG, PNG, WebP, or AVIF up to 5 MB. WebP &amp; AVIF derivatives are generated automatically.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="admin-label">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" required maxlength="120" placeholder="e.g., Sunset Window Seating" class="admin-input">
                </div>
                <div>
                    <label class="admin-label">Section / Category</label>
                    <select name="category" class="admin-select">
                        @foreach($categories as $categoryOption)
                            <option value="{{ $categoryOption }}" @selected(old('category') === $categoryOption)>{{ $categoryOption }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="admin-label">Caption (optional)</label>
                <input type="text" name="caption" value="{{ old('caption') }}" maxlength="255" placeholder="Brief story shown beneath the photo..." class="admin-input">
            </div>
            <div>
                <label class="admin-label">Accessible Alt Text</label>
                <input type="text" name="alt_text" value="{{ old('alt_text') }}" required maxlength="255" placeholder="Describe what is shown in this photograph..." class="admin-input">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="admin-label">Display Order</label>
                    <input type="number" name="sort_order" min="0" max="65535" value="{{ old('sort_order', $totalCount + 1) }}" class="admin-input">
                </div>
                <div class="flex items-end pb-2">
                    <label class="flex items-center gap-2 text-sm font-medium text-[#24212A]">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]">
                        <span>Published on website</span>
                    </label>
                </div>
            </div>
            <div class="flex justify-end gap-2 border-t border-[#F1E3EA] pt-4">
                <button type="button" @click="addModalOpen = false" class="admin-btn-secondary">Cancel</button>
                <button type="submit" class="admin-btn-accent">Upload Photo</button>
            </div>
        </form>
    </x-admin.modal>

    {{-- Edit Gallery Photo Modal --}}
    <x-admin.modal name="editModalOpen" title="Edit Gallery Photograph" maxWidth="max-w-lg">
        <form method="POST" :action="editForm.action" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="admin-label">Title</label>
                    <input type="text" name="title" x-model="editForm.title" required maxlength="120" class="admin-input">
                </div>
                <div>
                    <label class="admin-label">Section / Category</label>
                    <select name="category" x-model="editForm.category" class="admin-select">
                        @foreach($categories as $categoryOption)
                            <option value="{{ $categoryOption }}">{{ $categoryOption }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="admin-label">Caption (optional)</label>
                <input type="text" name="caption" x-model="editForm.caption" maxlength="255" class="admin-input">
            </div>
            <div>
                <label class="admin-label">Accessible Alt Text</label>
                <input type="text" name="alt_text" x-model="editForm.alt_text" required maxlength="255" class="admin-input">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="admin-label">Display Order</label>
                    <input type="number" name="sort_order" min="0" max="65535" x-model="editForm.sort_order" class="admin-input">
                </div>
                <div class="flex items-end pb-2">
                    <label class="flex items-center gap-2 text-sm font-medium text-[#24212A]">
                        <input type="checkbox" name="is_active" value="1" x-model="editForm.is_active" class="rounded border-[#F1E3EA] text-[#E83287] focus:ring-[#E83287]">
                        <span>Published on website</span>
                    </label>
                </div>
            </div>
            <div>
                <label class="admin-label">Replace Photograph (optional)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.avif" class="block w-full text-xs text-[#77717A] file:mr-3 file:rounded-xl file:border-0 file:bg-[#FFF0F6] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-[#85134B]">
            </div>
            <div class="flex justify-end gap-2 border-t border-[#F1E3EA] pt-4">
                <button type="button" @click="editModalOpen = false" class="admin-btn-secondary">Cancel</button>
                <button type="submit" class="admin-btn-primary">Save Changes</button>
            </div>
        </form>
    </x-admin.modal>
</div>
@endsection
