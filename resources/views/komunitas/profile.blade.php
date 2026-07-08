@extends('layouts.komunitas')

@section('title', 'Community Profile')
@section('page-title', 'Community Profile')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-gray-150 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-100 bg-gray-50/50">
        <h3 class="text-sm font-extrabold text-gray-900">Manage Profile</h3>
        <p class="text-xs text-gray-500 mt-0.5">Customize your community information, logo, and banner shown on the marketplace portal</p>
    </div>

    <form action="{{ route('komunitas.profile.update') }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-6">
        @csrf
        @method('PUT')

        <!-- Banner Preview / Upload -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Community Banner</label>
            <div class="relative w-full h-44 rounded-xl border border-gray-200 bg-gray-50 flex items-center justify-center overflow-hidden group shadow-inner">
                @if($komunitas->banner)
                    <img id="banner-preview" src="{{ asset('storage/' . $komunitas->banner) }}" alt="Banner" class="w-full h-full object-cover">
                @else
                    <img id="banner-preview" src="https://images.unsplash.com/photo-1557683316-973673baf926?auto=format&fit=crop&w=800&q=80" alt="Placeholder Banner" class="w-full h-full object-cover opacity-60">
                @endif
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center cursor-pointer">
                    <label for="banner" class="text-white text-xs font-semibold bg-red-600 hover:bg-red-700 px-3 py-2 rounded-lg cursor-pointer flex items-center gap-1.5 shadow">
                        <i class="fas fa-camera"></i> Change Banner
                    </label>
                </div>
            </div>
            <input type="file" id="banner" name="banner" class="hidden" accept="image/*" onchange="previewImage(this, 'banner-preview')">
            @error('banner') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
            <!-- Logo Preview / Upload -->
            <div class="flex flex-col items-center">
                <label class="block text-sm font-bold text-gray-700 mb-2 w-full text-left md:text-center">Community Logo</label>
                <div class="relative w-32 h-32 rounded-2xl border border-gray-200 bg-white flex items-center justify-center overflow-hidden group shadow-md">
                    @if($komunitas->logo)
                        <img id="logo-preview" src="{{ asset('storage/' . $komunitas->logo) }}" alt="Logo" class="w-full h-full object-cover">
                    @else
                        <div id="logo-placeholder" class="text-4xl font-extrabold text-red-600">
                            {{ substr($komunitas->nama_komunitas, 0, 1) }}
                        </div>
                        <img id="logo-preview" class="w-full h-full object-cover hidden">
                    @endif
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center cursor-pointer">
                        <label for="logo" class="text-white text-[10px] font-semibold bg-red-600 hover:bg-red-700 px-2 py-1.5 rounded-lg cursor-pointer flex items-center gap-1 shadow">
                            <i class="fas fa-camera"></i> Change
                        </label>
                    </div>
                </div>
                <input type="file" id="logo" name="logo" class="hidden" accept="image/*" onchange="previewImage(this, 'logo-preview')">
                @error('logo') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
            </div>

            <!-- Profile Info Fields -->
            <div class="md:col-span-2 space-y-6">
                <!-- Community Name -->
                <div>
                    <label for="nama_komunitas" class="block text-sm font-bold text-gray-700 mb-2">Community Name</label>
                    <input type="text" id="nama_komunitas" name="nama_komunitas" value="{{ old('nama_komunitas', $komunitas->nama_komunitas) }}" required
                        class="w-full px-4 py-2.5 border border-gray-250 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none text-sm transition-all shadow-sm"
                        placeholder="Enter community name">
                    @error('nama_komunitas') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <!-- Description -->
                <div>
                    <label for="deskripsi" class="block text-sm font-bold text-gray-700 mb-2">Description</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4"
                        class="w-full px-4 py-2.5 border border-gray-250 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none text-sm transition-all shadow-sm"
                        placeholder="Tell about your community, activities, and campus projects...">{{ old('deskripsi', $komunitas->deskripsi) }}</textarea>
                    @error('deskripsi') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center gap-3 pt-6 border-t border-gray-100">
            <button type="submit" class="bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-red-600/10 hover:shadow-red-600/20 transition-all flex items-center gap-2">
                <i class="fas fa-floppy-disk text-xs"></i>
                <span>Save Profile Changes</span>
            </button>
            <a href="{{ route('komunitas.overview') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = document.getElementById(previewId);
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                var placeholder = document.getElementById('logo-placeholder');
                if (placeholder && previewId === 'logo-preview') {
                    placeholder.classList.add('hidden');
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
