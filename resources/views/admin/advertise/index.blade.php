@extends('admin.layouts.app')
@section('content')
<div class="aiz-titlebar mt-2 mb-4">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{translate('Management Team')}}</h1>
        </div>
        @can('create_member')
            <div class="col-md-6 text-right">
                <a href="{{route('manage.create')}}" class="btn btn-circle btn-primary">{{translate('Add New')}}</a>
            </div>
        @endcan
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header row gutters-5">
  				<div class="col text-center text-md-left">
  					<h5 class="mb-md-0 h6 text-capitalize">{{ translate('All Team Members') }}</h5>
  				</div>
  				<div class="col-md-3">
  					<form class="" id="sort_members" action="" method="GET">
  						<div class="input-group input-group-sm">
  					  		<input type="text" class="form-control" id="search" name="search"@isset($sort_search) value="{{ $sort_search }}" @endisset placeholder="{{ translate('Type First name / Last name / Phone / ID & Enter') }}">
  						</div>
  					</form>
  				</div>
		    </div>
            <div class="card-body">
                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{translate('Image')}}</th>
                            <th>{{translate('Name')}}</th>
                            <th>{{translate('Post')}}</th>
                            <th>{{translate('Action')}}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $sn=1;?>
                        @foreach($teams as $key => $team)
                            <tr>
                                <td>{{ $sn++ }}</td>
                                <td>
                                    @if(uploaded_asset($team->photo) != null)
                                        <img class="img-md" src="{{ uploaded_asset($team->photo) }}" height="100px" alt="{{translate('photo')}}">
                                    @else
                                        <img class="img-md" src="{{ static_asset('assets/img/avatar-place.png') }}" height="45px" alt="{{translate('photo')}}">
                                    @endif
                                </td>
                                <td>{{ $team->name }}</td>
                                <td>{{ $team->designation }}</td>
                               
                                <td>
                                    <a href="{{ route('manage.edit', $team->id )}}" class="btn btn-soft-info btn-icon btn-circle btn-sm"><i class="las la-edit"></i></a>
                                    {{-- <a href="" class="btn btn-soft-danger btn-icon btn-circle btn-sm"><i class="las la-trash"></i></a> --}}
                                    <button class="btn btn-soft-danger btn-icon btn-circle btn-sm delete-btn" data-id="{{ $team->id }}"><i class="las la-trash"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="aiz-pagination">
                    {{-- {{ $members->appends(request()->input())->links() }} --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('modal')
  
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).on('click', '.delete-btn', function () {
            let id = $(this).data('id');
            let url = "{{ url('manageteam/destroy') }}/" + id;

            Swal.fire({
                title: 'Are you sure?',
                text: "This record will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function (response) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: response.success,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload(); // ✅ पूरा page reload
                            });
                        },
                        error: function () {
                            Swal.fire(
                                'Error!',
                                'Something went wrong.',
                                'error'
                            )
                        }
                    });
                }
            })
        });
    </script>
@endsection
