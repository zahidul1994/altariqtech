<div class="row g-3">

    {{-- Language --}}
    <div class="form-group col-md-12">
        {!!Form::label('language','Select Language * ', ['class' => 'form-control-label'])!!}
        {!!Form::select('language[]',Helper::Language(),null, ['id'=>'language','required','class'=>'form-select select2', 'multiple' => 'multiple'])!!}
        @if ($errors->has('language')) <span class="text-danger small">{{ $errors->first('language') }}</span> @endif
    </div>

    {{-- Employee Name --}}
    <div class="form-group col-md-6">
        <label for="name" class="form-control-label">Employee Name *</label>
        {!! Form::text('name', null, ['id' => 'name','class' => 'form-control','required','placeholder'=>'Enter employee name']) !!}
        @if ($errors->has('name')) <span class="text-danger small">{{ $errors->first('name') }}</span> @endif
    </div>

    {{-- User Type --}}
    <div class="form-group col-md-6">
        <label for="user_type" class="form-control-label">User Type *</label>
        {!! Form::select('user_type',['Admin'=>'Admin','Staff'=>'Staff','User'=>'User'],null, ['id' => 'user_type','class' => 'form-control select2','required','placeholder'=>'Select user type']) !!}
        @if ($errors->has('user_type')) <span class="text-danger small">{{ $errors->first('user_type') }}</span> @endif
    </div>

    {{-- Gender --}}
    <div class="form-group col-md-4">
        <label for="gender" class="form-control-label">Gender *</label>
        {!! Form::select('gender',['Male'=>'Male','Female'=>'Female','Other'=>'Other'], null, ['id' => 'gender','class' => 'form-control select2','required','placeholder'=>'Select gender']) !!}
        @if ($errors->has('gender')) <span class="text-danger small">{{ $errors->first('gender') }}</span> @endif
    </div>

    {{-- Phone --}}
    <div class="form-group col-md-4">
        <label for="phone" class="form-control-label">Phone *</label>
        {!! Form::tel('phone', null, ['id' => 'phone','class' => 'form-control','required','placeholder'=>'Enter phone number']) !!}
        @if ($errors->has('phone')) <span class="text-danger small">{{ $errors->first('phone') }}</span> @endif
    </div>

    {{-- Hide Number --}}
    <div class="form-group col-md-4">
        <label class="form-control-label d-block mb-2">Hide Number *</label>
        <div class="d-flex gap-4 mt-1">
            <div class="form-check">
                {!! Form::radio('hide_number', '1', null, ['id' => 'hide_number_yes', 'class' => 'form-check-input', 'required']) !!}
                <label class="form-check-label" for="hide_number_yes">Yes</label>
            </div>
            <div class="form-check">
                {!! Form::radio('hide_number', '0', null, ['id' => 'hide_number_no', 'class' => 'form-check-input']) !!}
                <label class="form-check-label" for="hide_number_no">No</label>
            </div>
        </div>
        @if ($errors->has('hide_number')) <span class="text-danger small">{{ $errors->first('hide_number') }}</span> @endif
    </div>

    {{-- Email --}}
    <div class="form-group col-md-6">
        <label for="email" class="form-control-label">Email *</label>
        {!! Form::email('email', null, ['id' => 'email','class' => 'form-control','required','placeholder'=>'Enter email address']) !!}
        @if ($errors->has('email')) <span class="text-danger small">{{ $errors->first('email') }}</span> @endif
    </div>

    {{-- Password --}}
    <div class="form-group col-md-6">
        <label for="password" class="form-control-label">Password *</label>
        {!! Form::password('password', ['id' => 'password','class' => 'form-control','placeholder'=>'Enter password']) !!}
        @if ($errors->has('password')) <span class="text-danger small">{{ $errors->first('password') }}</span> @endif
    </div>

    {{-- Status --}}
    <div class="form-group col-md-6">
        <label for="status" class="form-control-label">Status *</label>
        {!! Form::select('status',[1=>'Active',0=>'In-Active'],null, ['id' => 'status','class' => 'form-control select2','required']) !!}
        @if ($errors->has('status')) <span class="text-danger small">{{ $errors->first('status') }}</span> @endif
    </div>

    {{-- Role --}}
    <div class="form-group col-md-6">
        <label for="roles" class="form-control-label">
            {{ Request::segment(3) == 'create' ? 'Select Role *' : 'Update Role *' }}
        </label>
        @if (Request::segment(3) == 'create')
            {!! Form::select('roles',$roles,null, ['id' => 'roles','class' => 'form-control select2','placeholder'=>'Select Role','required']) !!}
        @else
            {!! Form::select('roles',$roles, $userRole, ['id' => 'roles','class' => 'form-control select2','placeholder'=>'Select Role','required']) !!}
        @endif
        @if ($errors->has('roles')) <span class="text-danger small">{{ $errors->first('roles') }}</span> @endif
    </div>

    {{-- Image Upload --}}
    <div class="form-group col-md-8">
        <label for="image" class="form-control-label">Image [300X300] *</label>
        {!! Form::file('image', ['id' => 'image','class' => 'form-control','accept'=>".jpg,.jpeg,.png"]) !!}
        @if ($errors->has('image')) <span class="text-danger small">{{ $errors->first('image') }}</span> @endif
    </div>

    {{-- Image Preview --}}
    <div class="col-md-4 d-flex align-items-end justify-content-center">
        <img id="imageShow"
            src="{{ Request::segment(3) == 'create' ? url('backend/assets/img/uploadphoto.png') : Storage::url($user->image) }}"
            alt="Preview"
            class="img-thumbnail"
            width="160px" />
    </div>

</div>