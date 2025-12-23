@extends('admin.layouts.app')
@section('content')
    <div class="main mx-auto  p-4 w-full bg-color-primary text-color-primary">
        <div class="section bg-[var(--first)]  relative overflow-y-visible rounded-lg  p-4 py-8 ">
           
            <form action="{{ route('admin.admins') }}" method="get" class="ajay flex items-center flex-wrap gap-3 justify-between">
                <div class="flex gap-5">
                    <h2 class="md:text-3xl text-2xl text-center font-bold heading text-logo-color-primary">Admin <span class=" text-logo-color-secondary">accounts</span></h2>
                    <select name="perPage" onchange="this.form.submit()" class=" form-select border-transparent p-2  sm:w-20 rounded-lg min-w-[80px]">
                        <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
                        <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('perPage') == 100 ? 'selected' : '' }}>100</option>
                        <option value="all" {{ request('perPage') == 'all' ? 'selected' : '' }}>All</option>
                    </select>
                </div>
                <div class="flex flex-col w-full sm:w-auto gap-2 sm:gap-0 sm:flex-row">
                    <select class="form-select border-transparent rounded-lg sm:rounded-r-none  p-2" onchange="this.form.submit()"
                        name="status" id="">
                        <option {{ request('status') == null ? 'selected' : '' }} value="">&nbsp;&nbsp;All&nbsp;&nbsp;</option>
                        <option {{ request('status') == '1' ? 'selected' : '' }} value="1">&nbsp;&nbsp;Active&nbsp;&nbsp;</option>
                        <option {{ request('status') == '0' ? 'selected' : '' }} value="0">&nbsp;&nbsp;Inactive&nbsp;&nbsp;</option>
                    </select>
                    <input name="search" class="form-input border-transparent rounded-lg sm:rounded-none p-2" type="search"  onkeyup="if (event.key === 'Enter') this.form.submit()" 
                        value="{{ request('search') }}" placeholder="Search name">
                    
                        <a href="javascript:void(0)" class="add-admin-btn action-button rounded-lg sm:rounded-l-none   w-max p-2">
                            <i class="fa-light fa-square-plus"></i>&nbsp;&nbsp;Add new&nbsp;&nbsp;</a>
                    
                            
                </div>
            </form>
            <div class="w-full overflow-x-hidden mt-8">
                <div class="w-full overflow-x-auto">
                    <table class="min-w-[640px] w-full bg-white border border-gray-200 rounded-lg">
                        <!-- Table Header -->
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-start">No.</th>
                                <th class="py-3 px-6 text-start">Name</th>
                                <th class="py-3 px-6 text-start">Email</th>
                                <th class="py-3 px-6 text-start">Last login</th>
                                <th class="py-3 px-6 text-start">Status</th>
                                <th class="py-3 px-6 text-start">Action</th> <!-- Actions column -->
                            </tr>
                        </thead>
                        <!-- Table Body -->
                        <tbody class="text-gray-600 text-sm font-light">
                            <!-- Row 1 -->
                            @forelse($admins as $admin)
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="py-3 px-6 text-start">{{$loop->iteration}}</td>
                                    <td class="py-3 px-6 text-start"><p class="line-clamp-1">{{$admin->name}}</p></td>
                                    <td class="py-3 px-6 text-start"><p class="line-clamp-1">{{$admin->email}}</p></td>
                                    <td class="py-3 px-6 text-start"><p class="line-clamp-1">
                                        {{ $admin->login_at ? \Carbon\Carbon::parse($admin->login_at)->format('d-m-Y H:i') : 'Never logged in' }}
                                    </p></td>
                                    <td class="py-3 px-6 text-start">
                                        @if ($admin->status)
                                          
                                               @if($admin->is_super_admin)
                                                <span
                                                href="{{ route('admin.admins.change.status', ['id' => $admin->id, 'status' => $admin->status]) }}"
                                                  class="text-color-primary bg-[--first] p-2 py-1 rounded-md">Active</span>

                                                @else

                                                  <a data-tooltip-title="" title="Click to deactivate"
                                                href="{{ route('admin.admins.change.status', ['id' => $admin->id, 'status' => $admin->status]) }}"
                                                  class="text-white bg-green-500 p-2 py-1 rounded-md">Active</a>
                                                @endif
                                            @else
                                                @if($admin->is_super_admin)
                                                    <span class="text-color-primary bg-[--first] p-2 py-1 rounded-md">Inactive</span>

                                                @else
                                            <a data-tooltip-title="" title="Click to activate"
                                                href="{{ route('admin.admins.change.status', ['id' => $admin->id, 'status' => $admin->status]) }}"
                                                class="text-white bg-red-500 p-2 py-1 rounded-md">Inactive</a>
                                                  @endif
                                        @endif
                                    </td>
                                    <td class="py-3 px-6 text-start">
                                        <div class="flex justify-start space-x-2">
                                              @if(!$admin->is_super_admin)
                                            <button type="button"  data-id="{{ $admin->id }}" data-name="{{ $admin->name }}"
                                                data-email="{{ $admin->email }}"
                                                 title="Edit"
                                                data-tooltip-title 
                                                class="text-color-third  hover:text-blue-700 edit-admin-btn">
                                                <i class="fa-light fa-edit text-lg text-gray-600"></i>
                                            </button>
                                          
                                            <a title="Delete" href="javascript:void(0)" data-tooltip-title
                                                id="{{ $admin->id }}"
                                                class="text-color-third  delete-btn  relative  hover:text-red-700 ">
                                                <i class="fa-light fa-trash-alt text-lg text-gray-600"></i>
                                            </a>
                                            @else
                                                <span class="text-gray-400 italic">Super admin</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="100%">
                                        <p class="w-full col-span-full  text-center text-md p-4 mb-10 text-gray-400 uppercase">
                                            No admins found
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    @if(request('perPage')!='all')
                    <div class="mt-4 p-2">
                        {{ $admins->links() }}
                    </div>
                    @endif
                </div>
            </div>
            <!-- Link to Font Awesome (Use CDN) -->
        </div>
    </div>
    <!--add Category modal  -->
    <div class="admin-modal modal fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center hidden z-[99]">
        <form id="adminForm" action="{{ route('admin.admins.store') }}" method="post"
            class="bg-[var(--first)] rounded-xl shadow-lg p-6 w-full overflow-auto max-w-[calc(100%-20px)] lg:max-w-md  max-h-[calc(100%-20px)] md:max-h-full">
            @csrf
            <input type="hidden" id="adminId" name="adminId" value="{{ old('adminId') }}">
            <!-- Modal Header -->
            <div class="flex justify-between items-center">
                <h3  id="modalTitle" class="text-lg font-semibold text-gray-800">Add new admin</h3>
                <button type="button" class="text-gray-400 hover:text-gray-600 close-modal">
                    <i class="fas fa-times"></i> <!-- Close Icon -->
                </button>
            </div>
            <!-- Modal Body -->
            <div class="flex flex-col gap-3 mt-5">
                <div class="form-group flex flex-col space-y-1">
                    <label for="name" class="text-md text-color-third ">Name <sup class="text-red-500">*</sup>
                    </label>
                    <input name="name" id="name" required value="{{ old('name') }}" type="text"
                        class="form-input border-transparent  my-1 p-2 rounded-md ">
                    @error('name')
                        <div class="alert text-red-500"> {{ $message }} </div>
                    @enderror
                </div>
                
                <div class="form-group flex flex-col space-y-1">
                    <label for="title" class="text-md text-color-third ">Email <sup class="text-red-500">*</sup>
                    </label>
                   <input name="email" id="email" required value="{{ old('email') }}" type="text"
                        class="form-input border-transparent  my-1 p-2 rounded-md ">
                    @error('email')
                        <div class="alert text-red-500"> {{ $message }} </div>
                    @enderror
                </div>
                <div class="form-group flex flex-col space-y-1">
                    <label for="title" class="text-md text-color-third ">Password <sup class="text-red-500">*</sup>
                    </label>
                    <p id="passwordHelp"  class="text-gray-400 text-sm"> you can leave it blank if you don't want to update password </p>
                  <input name="password" id="password" value="{{ old('password') }}" type="text"
                        class="form-input border-transparent  my-1 p-2 rounded-md ">
                    @error('password')
                        <div class="alert text-red-500"> {{ $message }} </div>
                    @enderror
                </div>
                
            </div>
            <!-- Modal Footer -->
            <div class="mt-6 flex justify-end gap-4">
                <button type="button" class="cancel-btn cancel-button px-4 py-2 rounded-md ">
                    Cancel
                </button>
                <button type="submit" class="confirm-btn action-button  px-4 py-2 rounded-md">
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
                <p>Are you sure you want to delete this admin? This action cannot be undone.</p>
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
            var url = "{{ route('admin.admins.delete', ':data') }}";
            url = url.replace(':data', id);
            $('#delete-form').attr('action', url);
            $('.delete-modal').removeClass('hidden'); // Show modal
        });
        // Close the modal when "Cancel" or close icon is clicked
        $('.close-modal, .cancel-btn').on('click', function() {
            $(this).closest('.modal').addClass('hidden'); // Hide modal
            $('#adminForm')[0].reset();
        });
        // Optional: Close modal when clicking outside of the modal content
        $('.delete-modal').on('click', function(e) {
            if ($(e.target).is('.delete-modal')) {
                $('.delete-modal').addClass('hidden');
            }
        });
        // $('.admin-modal').on('click', function(e) {
        //     if ($(e.target).is('.admin-modal')) {
        //         $('.admin-modal').addClass('hidden');
        //     }
        // });
        $(document).ready(function() {
            // Open Add Modal
            $('.add-admin-btn').on('click', function() {
                $('#modalTitle').text('Add New Admin');
                // $('#adminForm').attr('action',
               
                $('#adminForm').find('input:not([name="_token"]), textarea').val('');
                $('.admin-modal').removeClass('hidden'); // Show modal
                  $('#passwordHelp').hide();
                  $('#password').attr('required', true);
            });

            // Open Edit Modal
            $('.edit-admin-btn').on('click', function() {
                $('#modalTitle').text('Edit Admin');
                const id = $(this).data('id');
                const name = $(this).data('name');
                const email = $(this).data('email');
                const password = $(this).data('password');

                $('#passwordHelp').show();
                $('#adminId').val(id); // Set hidden input
                $('#name').val(name);
                $('#email').val(email);
                $('#password').val(password);
                $('#password').attr('required', false);
              
                $('.admin-modal').removeClass('hidden'); // Show modal
            });
        });
        @if ($errors->any())
            $('.admin-modal').removeClass('hidden'); // Show modal
        @endif
       
    </script>
@endsection