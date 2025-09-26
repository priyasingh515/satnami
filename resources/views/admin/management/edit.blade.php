@extends('admin.layouts.app')

@section('content')
    <div class="row">
        <div class="col-10 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">{{translate('Update Team')}}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('manage.update',$Teams->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group row">
                            <label class="col-md-2 col-form-label">{{translate('Name')}}<span class="text-danger"> *</span></label>
                            <div class="col-md-9">
                                <input type="text" name="name" value="{{$Teams->name}}" class="form-control" placeholder="{{translate('Enter Name')}}" required>
                                @error('name')
                                    <small class="form-text text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-2 col-form-label">{{translate('Designation')}}<span class="text-danger"> *</span></label>
                            <div class="col-md-9">
                                <input type="text" name="designation" value="{{$Teams->designation}}" class="form-control" placeholder="{{translate('Enter Designation')}}" required>
                                @error('designation')
                                    <small class="form-text text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-2 col-form-label">{{translate('Upload Photo')}}<span class="text-danger"> *</span></label>
                            <div class="col-md-9">
                                <input type="file" name="photo" value="{{$Teams->photo}}" class="form-control" required>
                                @error('photo')
                                    <small class="form-text text-danger">{{ $message }}</small>
                                @enderror
                                @if(uploaded_asset($Teams->photo) != null)
                                    <img class="img-md" src="{{ uploaded_asset($Teams->photo) }}" height="100px" alt="{{translate('photo')}}">
                                @else
                                    <img class="img-md" src="{{ static_asset('assets/img/avatar-place.png') }}" height="45px" alt="{{translate('photo')}}">
                                @endif
                            </div>
                            
                        </div>
                        
                        <div class="form-group row text-right">
                            <div class="col-md-11">
                                <button type="submit" class="btn btn-primary" >{{translate('Update Team')}}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        function checkPasswordValidation(confirm_password) {
            var new_password = $('#new_password').val();
            var confirm_password = $('#confirm_password').val();
            $('#confirm_password_help').show();
            if(new_password === confirm_password) {
                $('#confirm_password_help').text('Password Matched');
                $('#passSaveBtn').prop("disabled", false);
            }else {
                $('#confirm_password_help').text('Mismatched Password');
                $('#passSaveBtn').prop("disabled", true);
            }
        }
    </script>
    @if(addon_activation('otp_system'))
        @include('partials.emailOrPhone')
    @endif

@endsection
