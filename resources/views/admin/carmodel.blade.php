@extends('admin.layouts.app')
@section('content')
    <div class="main mx-auto  p-4 w-full bg-color-primary text-color-primary">
        <div class="section relative overflow-y-visible  sm:rounded-lg  bg-[--first]">
            <form action="{{ route('admin.carmodel') }}" method="get" class="flex justify-between p-4 py-8 flex-wrap gap-1 ">
                <div class="flex gap-5">
                    <h2 class="md:text-3xl text-xl text-start font-semibold heading text-gray-800">Car <span class=" text-logo-color-secondary opacity-90">model</span></h2>
                    <select name="perPage" onchange="this.form.submit()" class="p-2 border sm:w-20 rounded-lg">
                        <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
                        <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('perPage') == 100 ? 'selected' : '' }}>100</option>
                        <option value="all" {{ request('perPage') == 'all' ? 'selected' : '' }}>All</option>
                    </select>
                </div>
                <div class="flex flex-wrap">
                    <select class="text-gray-500 rounded-lg rounded-r-none p-2  border-color-secondary" onchange="this.form.submit()"
                        name="status" id="">
                        <option {{ request('status') == null ? 'selected' : '' }} value="">&nbsp;&nbsp;All&nbsp;&nbsp;</option>
                        <option {{ request('status') == '1' ? 'selected' : '' }} value="1">&nbsp;&nbsp;Active&nbsp;&nbsp;</option>
                        <option {{ request('status') == '0' ? 'selected' : '' }} value="0">&nbsp;&nbsp;Inactive&nbsp;&nbsp;</option>
                    </select>
                    <input name="search" class="text-black rounded-none p-2 border-color-secondary" type="search" onkeyup="if (event.key === 'Enter') this.form.submit()" 
                        value="{{ request('search') }}" placeholder="Search name">
                        <input name="maker" class="text-black rounded-none p-2 border-color-secondary" type="search" onkeyup="if (event.key === 'Enter') this.form.submit()" 
                        value="{{ request('maker') }}" placeholder="Search maker">
                    <a href="javascript:void(0)" class="add-category-btn text-white rounded-lg rounded-l-none p-2 bg-logo-color-secondary"><i
                            class="fa-light fa-square-plus"></i>&nbsp;&nbsp;Add new&nbsp;&nbsp;</a>
                </div>
            </form>
            <div class="w-full overflow-x-hidden">
                <div class="w-full overflow-x-auto">
                    <table class="min-w-[640px] w-full bg-white border border-[var(--fourth-color)] rounded-lg">
                        <!-- Table Header -->
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-start">Model Name</th>
                                <th class="py-3 px-6 text-start">Maker</th>
                                  <th class="py-3 px-6 text-start">Size</th>
                                <th class="py-3 px-6 text-start">Status</th>
                                <th class="py-3 px-6 text-start">Action</th> 
                            </tr>
                        </thead>
                        <!-- Table Body -->
                        <tbody class="text-gray-600 text-sm font-light">
                            <!-- Row 1 -->
                            @forelse($models as $model)
                                <tr class="border-b border-[var(--fourth-color)] hover:bg-gray-50">
                              
                                    <td class="py-3 px-6 text-start">
                                        <p class="line-clamp-3">
                                            {{ $model->name }}</p>
                                    </td>
                                    <td class="py-3 px-6 text-start">
                                        <p class="line-clamp-3">
                                            {{ $model->maker->name ?? '--' }}</p>
                                    </td>
                                      <td class="py-3 px-6 text-start">
                                        <p class="line-clamp-3">
                                            {{ $model->size }}</p>
                                    </td>
                                    <td class="py-3 px-6 text-start">
                                        @if ($model->status)
                                            <a data-tooltip-title="" title="Click to deactivate"
                                                href="{{ route('admin.carmodel.change.status', ['id' => $model->id, 'status' => $model->status]) }}"
                                                class="text-white bg-green-500 p-2 py-1 rounded-md">Active</a>
                                        @else
                                            <a data-tooltip-title="" title="Click to activate"
                                                href="{{ route('admin.carmodel.change.status', ['id' => $model->id, 'status' => $model->status]) }}"
                                                class="text-white bg-red-500 p-2 py-1 rounded-md">Inactive</a>
                                        @endif
                                    </td>
                                    <td class="py-3 px-6 text-start">
                                        <div class="flex justify-start space-x-2">
                                            <button type="button"  data-id="{{ $model->id }}" data-maker="{{ $model->car_maker_id }}"  data-name="{{ $model->name }}"  data-size="{{ $model->size }}"
                                                 title="Edit"
                                                data-tooltip-title 
                                                class="text-gray-500 hover:text-blue-700 edit-category-btn">
                                                <i class="fa-light fa-edit text-lg text-gray-600"></i>
                                            </button>
                                            <a title="Delete" href="javascript:void(0)" data-tooltip-title
                                                id="{{ $model->id }}"
                                                class="text-gray-500 delete-btn  relative  hover:text-red-700 ">
                                                <i class="fa-light fa-trash-alt text-lg text-gray-600"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="100%">
                                        <p class="w-full col-span-full  text-center text-md p-4 mb-10 text-gray-400 uppercase">
                                            No subcategories found</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @if(request('perPage')!='all')
                    <div class="mt-4 p-2">
                        {{ $models->links() }}
                    </div>
                    @endif
                </div>
            </div>
            <!-- Link to Font Awesome (Use CDN) -->
        </div>
    </div>
    <!--add Category modal  -->
    <div class="category-modal modal fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center hidden">
        <form id="categoryForm" action="{{ route('admin.carmodel.store') }}" method="post"
            class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
            @csrf
            <input type="hidden" id="modelId" name="modelId" value="{{ old('modelId') }}">
            <!-- Modal Header -->
            <div class="flex justify-between items-center">
                <h3  id="modalTitle" class="text-lg font-semibold text-gray-800">Add new model</h3>
                <button type="button" class="text-gray-400 hover:text-gray-600 close-modal">
                    <i class="fas fa-times"></i> <!-- Close Icon -->
                </button>
            </div>
            <!-- Modal Body -->
            <div class="flex flex-col gap-3 mt-5">
                <div class="form-group flex flex-col space-y-1">
                    <label for="name" class="text-md text-gray-500">Name <sup class="text-red-500">*</sup>
                    </label>
                    <input name="name" id="name" required value="{{ old('name') }}" type="text"
                        class="form-control p-2 outline-none bg-transparent  border-1 border-gray-400 rounded-md">
                    @error('name')
                        <div class="alert text-red-500"> {{ $message }} </div>
                    @enderror
                </div>
                <div class="form-group flex flex-col space-y-1">
                    <label for="makerId" class="text-md text-gray-500">Maker <sup class="text-red-500">*</sup>
                    </label>
                    <select name="makerId" id="makerId" required value="{{ old('makerId') }}" type="text"
                        class="form-control p-2 outline-none bg-transparent  border-1 border-gray-400 rounded-md">
                        <option value=" " disabled selected>Select maker</option>
                        @foreach ($makers as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                    @error('makerId')
                        <div class="alert text-red-500"> {{ $message }} </div>
                    @enderror
                </div>

                <div class="form-group flex flex-col space-y-1">
                    <label for="size" class="text-md text-gray-500">Size <sup class="text-red-500">*</sup>
                    </label>
                    <input name="size" id="size" required value="{{ old('size') }}" type="text"
                        class="form-control p-2 outline-none bg-transparent  border-1 border-gray-400 rounded-md">
                    @error('size')
                        <div class="alert text-red-500"> {{ $message }} </div>
                    @enderror
                </div>
             
            </div>
            <!-- Modal Footer -->
            <div class="mt-6 flex justify-end gap-4">
                <button type="button" class="cancel-btn bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300">
                    Cancel
                </button>
                <button type="submit" class="confirm-btn bg-logo-color-secondary text-white px-4 py-2 rounded">
                    Save
                </button>
            </div>
        </form>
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
                <p>Are you sure you want to delete this model ? This action cannot be undone.</p>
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
            var url = "{{ route('admin.carmodel.delete', ':data') }}";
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

        $(document).ready(function() {
            // Open Add Modal
            $('.add-category-btn').on('click', function() {
                $('#modalTitle').text('Add New car model');
                $('#categoryForm').find('input:not([name="_token"]), textarea,select').val('');
                $('.category-modal').removeClass('hidden'); // Show modal
            });
            // Open Edit Modal
            $('.edit-category-btn').on('click', function() {
                $('#modalTitle').text('Edit car model');
                const id = $(this).data('id');
                const makerId = $(this).data('maker');
                const name = $(this).data('name');
                const size = $(this).data('size');
                $('#modelId').val(id); // Set hidden input
                $('#name').val(name);
                $('#makerId').val(makerId);
                $('#size').val(size);
                // $('#categoryForm').attr('action', `/admin/category/${id}`); // Update action for edit
                $('.category-modal').removeClass('hidden'); // Show modal
            });
        });
        @if ($errors->any())
            // Open the modal if there are validation errors
            $('.category-modal').removeClass('hidden'); // Show modal
        @endif

    </script>
@endsection