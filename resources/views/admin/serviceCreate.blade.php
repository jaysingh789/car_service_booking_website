@extends('admin.layouts.app')
@section('content')
    <div class="main mx-auto  p-4 w-full">
        <div class="section md:mt-8 mt-5 relative overflow-y-visible bg-white sm:rounded-lg ">
            <div class="flex justify-between p-4">
                <div class="flex gap-5">
                    <h2 class="text-3xl text-start font-semibold heading text-gray-800">Service <span
                            class=" text-logo-color-secondary opacity-90">update/create</span></h2>
                </div>
            </div>
            <div class="alert text-green-500 w-full text-start"> {{ session('success') ?? '' }} </div>
            <form action="{{ route('admin.service.store') }}" method="post" class="p-6" enctype="multipart/form-data">
                @csrf
                <div class="section">
                    <input type="hidden" name="id" value="{{ $service->id ?? null }}">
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
                            <label class="text-color-third font-medium text-md my-1" for="service_menu_id">Service Menu<sup
                                    class="text-red-500">*</sup> </label>
                            <select id="service_menu_id" type="text" required name="service_menu_id"
                                class="text-color-third my-1 outline-none  focus:outline-none focus:ring-0 bg-color-input  border  p-2 rounded-md border-[#C8D5E1]">
                                <option value="">Select Service Menu</option>
                                @foreach ($serviceMenus as $serviceMenu)
                                    <option value="{{ $serviceMenu->id }}"
                                        {{ old('service_menu_id', $service->service_menu_id ?? null) == $serviceMenu->id ? 'selected' : '' }}>
                                        {{ $serviceMenu->name }}</option>
                                @endforeach
                            </select>
                            @error('name')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>


                        <div class="flex flex-col">
                            <label class="text-color-third font-medium text-md my-1" for="service_submenu_id">Service
                                Sub-menu<sup class="text-red-500">*</sup> </label>
                            <select id="service_submenu_id" type="text" name="service_submenu_id"
                                class="text-color-third my-1 outline-none  focus:outline-none focus:ring-0 bg-color-input  border  p-2 rounded-md border-[#C8D5E1]">
                                <option value="">Select Service Menu</option>
                            </select>
                            @error('service_submenu_id')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>


                        <div class="flex flex-col">
                            <label class="text-color-third font-medium text-md my-1" for="name">Name<sup
                                    class="text-red-500">*</sup> </label>
                            <input id="name" type="text" value="{{ old('name', $service->name ?? null) }}" required
                                name="name"
                                class="text-color-third my-1 outline-none  focus:outline-none focus:ring-0 bg-color-input  border  p-2 rounded-md border-[#C8D5E1]">
                            @error('name')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>


                        <div class="flex flex-col">
                            <label class="text-color-third font-medium text-md my-1" for="description">Short Description<sup
                                    class="text-red-500">*</sup> </label>
                            <input id="description" type="text"
                                value="{{ old('description', $service->description ?? null) }}" required name="description"
                                class="text-color-third my-1 outline-none  focus:outline-none focus:ring-0 bg-color-input  border  p-2 rounded-md border-[#C8D5E1]">
                            @error('description')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>

                        <div class="flex flex-col">
                            <label class="text-color-third font-medium text-md my-1" for="time">Time (min) <sup
                                    class="text-red-500">*</sup> </label>
                            <input id="time" type="text" value="{{ old('time', $service->time ?? null) }}" required
                                name="time" placeholder="Enter time in minutes"
                                class="text-color-third my-1 outline-none  focus:outline-none focus:ring-0 bg-color-input  border  p-2 rounded-md border-[#C8D5E1]">
                            @error('time')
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


                <!-- Price by Size Section -->
                <div class="flex flex-col mt-6">
                    <label class="text-color-third font-medium text-md my-1">Prices by Size</label>

                    <div id="price-wrapper" class="space-y-3">
                        @php
                            $prices = old('price', isset($service->price) ? json_decode($service->price, true) : []);
                        @endphp

                        @if (!empty($prices))
                            @foreach ($prices as $index => $item)
                                <div class="price-row flex items-center gap-3">
                                    <input type="text" name="price[{{ $index }}][size]"
                                        placeholder="Size (e.g. S, M, L)" value="{{ $item['size'] ?? '' }}"
                                        class="bg-color-input border p-2 rounded-md border-[#C8D5E1] w-1/2" />

                                    <input type="number" step="0.01" name="price[{{ $index }}][amount]"
                                        placeholder="Price" value="{{ $item['amount'] ?? '' }}"
                                        class="bg-color-input border p-2 rounded-md border-[#C8D5E1] w-1/2" />

                                    <button type="button"
                                        class="remove-price text-red-500 hover:text-red-700 font-bold text-xl">&times;</button>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <button type="button" id="add-price"
                        class="mt-3 text-sm bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                        + Add Size & Price
                    </button>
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
        document.getElementById('image').addEventListener('change', function(event) {
            let reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImage').src = e.target.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        });
    </script>

    <script>
        $(document).ready(function() {
            let priceIndex = {{ isset($prices) ? count($prices) : 0 }};

            // Add new price row
            $('#add-price').click(function() {
                let row = `
                    <div class="price-row flex items-center gap-3">
                        <input type="text" name="price[${priceIndex}][size]" placeholder="Size (e.g. S, M, L)"
                            class="bg-color-input border p-2 rounded-md border-[#C8D5E1] w-1/2" />

                        <input type="number" step="0.01" name="price[${priceIndex}][amount]" placeholder="Price"
                            class="bg-color-input border p-2 rounded-md border-[#C8D5E1] w-1/2" />

                        <button type="button"
                            class="remove-price text-red-500 hover:text-red-700 font-bold text-xl">&times;</button>
                    </div>`;
                $('#price-wrapper').append(row);
                priceIndex++;
            });

            // Remove a row
            $(document).on('click', '.remove-price', function() {
                $(this).closest('.price-row').remove();
            });
        });

        // Image preview
        document.getElementById('image').addEventListener('change', function(event) {
            let reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImage').src = e.target.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        });
    </script>


    <script>
        $(document).ready(function() {

            function loadSubmenus(menuId, selectedId = null) {
                if (!menuId) {
                    $("#service_submenu_id").html('<option value="">Select Service Sub-menu</option>');
                    return;
                }

                $("#service_submenu_id").html('<option>Loading...</option>');

                $.ajax({
                    url: "{{ route('get.submenus', '') }}/" + menuId,
                    type: "GET",
                    success: function(res) {

                        let options = '<option value="">Select Service Sub-menu</option>';

                        res.forEach(function(item) {
                            options +=
                                `<option value="${item.id}" ${selectedId == item.id ? "selected" : ""}>${item.name}</option>`;
                        });

                        $("#service_submenu_id").html(options);
                    }
                });
            }

            // -------------------------
            // ⭐ 1. Fetch on page load
            // -------------------------
            let initialMenu = $("#service_menu_id").val();
            let selectedSubmenu = "{{ old('service_submenu_id', $service->service_submenu_id ?? '') }}";

            if (initialMenu) {
                loadSubmenus(initialMenu, selectedSubmenu);
            }

            // -------------------------
            // ⭐ 2. When user changes the menu
            // -------------------------
            $("#service_menu_id").on("change", function() {
                loadSubmenus($(this).val(), null);
            });

        });
    </script>



@endsection
