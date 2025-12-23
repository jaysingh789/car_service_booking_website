@extends('admin.layouts.app')
@section('content')
    <div class="main mx-auto  p-4 w-full">
        <div class="section md:mt-8 mt-5 relative overflow-y-visible bg-white sm:rounded-lg ">
            <div class="flex justify-between p-4">
                <div class="flex gap-5">
                    <h2 class="text-3xl text-start font-semibold heading text-gray-800">Service sub-menu <span
                            class=" text-logo-color-secondary opacity-90">update/create</span></h2>
                </div>
            </div>
            <div class="alert text-green-500 w-full text-start"> {{ session('success') ?? '' }} </div>
            <form action="{{ route('admin.serviceSubMenu.store') }}" method="post" class="p-6" enctype="multipart/form-data">
                @csrf
                <div class="section">
                    <input type="hidden" name="id" value="{{$service->id ?? null }}">
                    <div class="grid md:grid-cols-2 grid-cols-1 gap-4">


                        <div class="flex flex-col">
                            <label class="text-color-third font-medium text-md my-1" for="short_order">Short order<sup
                                    class="text-red-500">*</sup> </label>
                            <input id="short_order" type="number"
                                value="{{ old('short_order', $service->short_order ?? null) }}" required name="short_order"
                                class="text-color-third my-1 outline-none  focus:outline-none focus:ring-0 bg-color-input  border  p-2 rounded-md border-[#C8D5E1]">
                            @error('short_order')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>


                        

                         <div class="flex flex-col">
                            <label class="text-color-third font-medium text-md my-1" for="service_menu_id">Service menu<sup
                                    class="text-red-500">*</sup> </label>
                            <select id="service_menu_id" type="text" value="{{ old('service_menu_id', $service->service_menu_id ?? null) }}" required name="service_menu_id"
                                class="text-color-third my-1 outline-none  focus:outline-none focus:ring-0 bg-color-input  border  p-2 rounded-md border-[#C8D5E1]">
                                <option value="" disabled>-- Select Service Menu --</option>
                                @foreach($menus as $menu)
                                    <option value="{{ $menu->id }}" {{ (old('service_menu_id', $service->service_menu_id ?? null) == $menu->id) ? 'selected' : '' }}>{{ $menu->name }}</option>
                                @endforeach
                            </select>
                            @error('service_menu_id')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>


                        <div class="flex flex-col">
                            <label class="text-color-third font-medium text-md my-1" for="name">Name<sup
                                    class="text-red-500">*</sup> </label>
                            <input id="name" type="text" value="{{ old('name', $service->name ?? null) }}" required name="name"
                                class="text-color-third my-1 outline-none  focus:outline-none focus:ring-0 bg-color-input  border  p-2 rounded-md border-[#C8D5E1]">
                            @error('name')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium text-md my-1" for="image">
                                Select Image <sup class="text-red-500">*</sup>
                            </label>
                            <!-- Image Upload -->
                            <input id="image" type="file" accept="image/*" name="image"
                                class="text-color-third my-1 outline-none focus:outline-none focus:ring-0 bg-color-input border p-2 rounded-md border-[#C8D5E1]">

                            @error('image')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror

                            <!-- Preview Box -->
                            <div class="mt-3">
                                <p class="text-xs text-gray-500 mb-1">Preview:</p>
                                <!-- If editing, show old image -->
                                <img id="previewImage"
                                    src="{{ isset($service) && $service->image ? asset('images/services/' . $service->image) : 'https://via.placeholder.com/150?text=No+Image' }}"
                                    class="w-32 h-32 object-cover rounded-md border" />
                            </div>
                        </div>


                    </div>
                </div>

                <div class="w-full flex justify-end my-3">
                    <button type="submit" class="action-button px-4 py-2 rounded">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('image').addEventListener('change', function (event) {
            let reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('previewImage').src = e.target.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        });
    </script>
@endsection