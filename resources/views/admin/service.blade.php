@extends('admin.layouts.app')
@section('content')
    <div class="main mx-auto  p-4 w-full">
        <div class="section md:mt-8 mt-5 relative overflow-y-visible bg-white sm:rounded-lg ">

            <form action="{{ route('admin.service') }}" method="get" class="flex justify-between p-4 py-8 flex-wrap gap-1">
                <div class="flex gap-5">
                    <h2 class="md:text-3xl text-xl text-start font-semibold heading text-gray-800">Your <span
                            class=" text-logo-color-secondary opacity-90">services</span></h2>
                    <select name="perPage" onchange="this.form.submit()" class="p-2 border sm:w-20 rounded-lg">
                        <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
                        <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('perPage') == 100 ? 'selected' : '' }}>100</option>
                        <option value="all" {{ request('perPage') == 'all' ? 'selected' : '' }}>All</option>
                    </select>
                </div>
                <div class="flex">
                    <a href="{{ route('admin.service.create') }}"
                        class="action-button rounded-lg border border-color-secondary p-2"><i
                            class="fa-light fa-square-plus"></i>&nbsp;&nbsp;Add new&nbsp;&nbsp;</a>
                </div>
            </form>
            <div class="w-full overflow-x-hidden">
                <div class="w-full overflow-x-auto">
                    <table class="min-w-[640px] w-full bg-white border border-[var(--fourth-color)] rounded-lg">
                        <!-- Table Header -->
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-start">No.</th>
                                <th class="py-3 px-6 text-start">Short order</th>
                                <th class="py-3 px-6 text-start">Image</th>
                                <th class="py-3 px-6 text-start">Name</th>
                                <th class="py-3 px-6 text-start">Menu</th>
                                <th class="py-3 px-6 text-start">Sub-menu</th>
                                <th class="py-3 px-6 text-start">Description</th>
                                <th class="py-3 px-6 text-start">Time(min)</th>
                                {{-- <th class="py-3 px-6 text-start">Price</th> --}}
                                <th class="py-3 px-6 text-center">Action</th>
                            </tr>
                        </thead>
                        <!-- Table Body -->
                        <tbody class="text-gray-600 text-sm font-light">
                            <!-- Row 1 -->
                            @forelse($services as $service)
                                <tr class="border-b border-[var(--fourth-color)] hover:bg-gray-50">
                                    <td class="py-3 px-6 text-start">
                                        <p class="line-clamp-1">
                                         {{ request('perPage') != 'all' ?( $loop->iteration + ($services->currentPage() - 1) * $services->perPage()): $loop->iteration }}
                                        </p>
                                    </td>

                                    <td class="py-3 px-6 text-start">
                                        <p class="line-clamp-1" data-tooltip-title=""
                                            title="{{ $service->short_order }}">
                                            {{ $service->short_order }}</p>
                                    </td>
                                    <td class="py-3 px-6 text-start">
                                        <p class="line-clamp-1"> <img
                                                src="{{ asset('images/services/' . $service->image) }}" alt=""
                                                class="w-10 h-10 rounded-md object-cover"> </p>
                                    </td>
                                    <td class="py-3 px-6 text-start">
                                        <p class="line-clamp-1" data-tooltip-title="" title="{{ $service->name }}">
                                            {{ $service->name }}</p>
                                    </td>
                                    <td class="py-3 px-6 text-start">
                                        <p class="line-clamp-1" data-tooltip-title=""
                                            title="{{ $service->serviceMenu->name ?? '---' }}">
                                            {{ $service->serviceMenu->name ?? '---' }}</p>
                                    </td>

                                     <td class="py-3 px-6 text-start">
                                        <p class="line-clamp-1" data-tooltip-title=""
                                            title="{{ $service->serviceSubmenu->name ?? '---' }}">
                                            {{ $service->serviceSubmenu->name ?? '---' }}</p>
                                    </td>
                                    
                                    <td class="py-3 px-6 text-start">
                                        <p class="line-clamp-1" data-tooltip-title="" title="{{ $service->description }}">
                                            {{ $service->description }}</p>
                                    </td>
                                    <td class="py-3 px-6 text-start">
                                        <p class="line-clamp-1" data-tooltip-title="" title="{{ $service->time }}">
                                            {{ $service->time }}</p>
                                    </td>
                                    {{--                                     
                                    <td class="py-3 px-6 text-start">
    @php
        $prices = json_decode($service->price, true);
    @endphp

    @if (!empty($prices))
        <div class="space-y-1">
            @foreach ($prices as $price)
                <p class="text-gray-700 text-sm">
                    <span class="font-medium">{{ $price['size'] ?? '-' }}:</span>
                    ${{ number_format($price['amount'] ?? 0, 2) }}
                </p>
            @endforeach
        </div>
    @else
        <p class="text-gray-400 text-sm">—</p>
    @endif
</td> --}}


                                    <td class="py-3 px-6 text-center">
                                        <div class="flex justify-center space-x-2">
                                            <a title="edit"
                                                href="{{ route('admin.service.create', ['id' => $service->id]) }}"
                                                id="{{ $service->id }}" class="text-gray-500 relative">
                                                <i class="fa-light fa-edit text-lg text-gray-600"></i>
                                            </a>
                                            <a title="Delete" href="javascript:void(0)" data-tooltip-title
                                                id="{{ $service->id }}"
                                                class="text-gray-500 delete-btn relative hover:text-red-700">
                                                <i class="fa-light fa-trash-alt text-lg text-gray-600"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="100%">
                                        <p
                                            class="w-full col-span-full  text-start text-md p-4 mb-10 text-gray-400 uppercase">
                                            No services found</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @if (request('perPage') != 'all')
                        <div class="mt-4 p-2">
                            {{ $services->links() }}
                        </div>
                    @endif
                </div>
            </div>
            <!-- Link to Font Awesome (Use CDN) -->
        </div>
    </div>
    <!-- Delete Confirmation Modal -->
    <div class="delete-modal modal fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center hidden">
        <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
            <!-- Modal Header -->
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Confirm Delete</h3>
                <button class="text-gray-400 hover:text-gray-600 close-modal">
                    <i class="fas fa-times"></i> <!-- Close Icon -->
                </button>
            </div>
            <!-- Modal Body -->
            <div class="mt-4 text-gray-600">
                <p>Are you sure you want to delete? This action cannot be undone.</p>
            </div>
            <!-- Modal Footer -->
            <div class="mt-6 flex justify-end gap-4">
                <button class="cancel-btn bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300">
                    Cancel
                </button>
                <form id="delete-form" method="POST" action="" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="confirm-btn bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                        Confirm
                    </button>
                </form>
            </div>
        </div>
    </div>
    <script>
        // Open the modal when "Delete" button is clicked
        $('.delete-btn').on('click', function(e) {
            e.preventDefault();
            var id = $(this).attr('id');

            // Update the action attribute of the delete form
            var url = "{{ route('admin.service.delete', ':data') }}";
            url = url.replace(':data', id);
            $('#delete-form').attr('action', url);

            $('.delete-modal').removeClass('hidden'); // Show modal
        });
        // Close the modal when "Cancel" or close icon is clicked
        $('.close-modal, .cancel-btn').on('click', function() {
            $(this).closest('.modal').addClass('hidden'); // Hide modal
            $('#categoryForm')[0].reset();
        });
        // Optional: Close modal when clicking outside of the modal content
        $('.delete-modal').on('click', function(e) {
            if ($(e.target).is('.delete-modal')) {
                $('.delete-modal').addClass('hidden');
            }
        });
    </script>
@endsection
