@extends('backend.layouts.master')
@section('title', 'Update Role')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header pb-4">
                    <div class="d-flex align-items-center">
                        <p class="mb-0">Role Create</p>
                        <a href="{{route(Request::segment(1).'.role.index')}}"
                            class="btn btn-primary btn-sm ms-auto"><i class="fa fa-backward"> </i> Back</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <h5> @include('partial.formerror')</h5>
                       <form role="form" action="{{route(Request::segment(1).'.role.update', encrypt($role->id))}}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="name">Role Name</label>
                                    <input type="text" class="form-control" name="name" id="name"
                                        placeholder="Enter Role Name" value="{{$role->name}}" required autofocus>
                                </div>

                                    <table class="table table-responsive w-100 d-block d-md-table table-bordered">
                                <thead>
                                    <tr>
                                        <th rowspan="2" colspan="1" class="align-middle text-center">#</th>
                                        <th rowspan="2" colspan="1" class="align-middle">Module</th>
                                        <th rowspan="2" colspan="1" class="align-middle">Feature</th>
                                        <th rowspan="1" colspan="4" class="align-middle text-center">Permissions</th>
                                   </tr>
                                    <th rowspan="1" colspan="1" class="align-middle text-center">
                                        <label class="">
                                            <span class="d-block">List</span>
                                            <input class="" type="checkbox" onclick="toggleCheckboxes(event, 'list')">
                                        </label>
                                    </th>
                                    <th rowspan="1" colspan="1" class="align-middle text-center">
                                        <label class="">
                                            <span class="d-block">Add</span>
                                            <input class="" type="checkbox" onclick="toggleCheckboxes(event, 'create')">
                                        </label>
                                    </th>
                                    <th rowspan="1" colspan="1" class="align-middle text-center">
                                        <label class="">
                                            <span class="d-block">Edit</span>
                                            <input class="" type="checkbox" onclick="toggleCheckboxes(event, 'edit')">
                                        </label>
                                    </th>
                                    <th rowspan="1" colspan="1" class="align-middle text-center">
                                        <label class="">
                                            <span class="d-block">Delete</span>
                                            <input class="" type="checkbox" onclick="toggleCheckboxes(event, 'delete')">
                                        </label>
                                    </th>
                                </tr>
                                </thead>



                                <tbody>
                                @foreach (\App\Service\PermissionService::menuPermissionNames() as $permission)
                                    @foreach ($permission['children'] as $ciKey => $child)
                                        <tr>
                                            @if($ciKey === 0)
                                                <th rowspan="{{ count($permission['children']) }}" class="align-middle text-center">{{ $loop->parent->iteration }}</th>
                                                <th rowspan="{{ count($permission['children']) }}" class="align-middle g-w-500">
                                                <label class="form-check form-check-inline">
                                                <input name="permissions[]" value="{{ $child['meta'] }}" class="form-check-input {{ $child['meta'] }}" type="checkbox" onclick="toggleModuleCheckboxes(event, '{{ $child['meta'] }}')" {{ in_array($child['meta'], $rolePermissions) ? 'checked' : '' }}>
                                                <span class="form-check-label">  {{ $permission['name'] }}</span>

                                            </th>
                                            @endif
                                            <th class="align-middle g-w-500"> <label class="form-check form-check-inline">
                                                    <input name="permissions[]" value="{{ $child['meta'] }}" class="form-check-input {{ $permission['meta'] }} {{ $child['meta'] }}"  type="checkbox" onclick="toggleFeatureCheckboxes(event, '{{ $child['meta'] }}')" {{ in_array($child['meta'], $rolePermissions) ? 'checked' : '' }}>
                                                    <span class="form-check-label">{{ $child['name'] }}</span>
                                                </label>

                                                </th>
                                            @foreach ($child['permissions'] as $pr)
                                            @can($pr)
                                                <th class="text-center align-middle g-w-100">
                                                    <label class="form-check">
                                                <input type="checkbox" name="permissions[]" value="{{ $pr }}" class="form-check-input {{ $permission['meta'] }} {{ $child['meta'] }} {{ Str::replace('-',' ', $pr) }}" {{ in_array($pr, $rolePermissions) ? 'checked' : '' }}>

                                                    {{ Str::ucfirst($pr) }}
                                                </label>
                                                </th>
                                                @endcan
                                            @endforeach
                                        </tr>
                                    @endforeach
                                @endforeach
                                </tbody>
                            </table>

                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer text-center">
                                <a href="{{route(Request::segment(1).'.role.index')}}" class="btn btn-danger">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
  toggleCheckboxes = (event, type) => {
        const checkboxes = document.querySelectorAll(`input.${type}`);
        console.log(type);
        checkboxes.forEach(checkbox => {
            checkbox.checked = event.target.checked;
        });
    };
    toggleModuleCheckboxes = (event, type) => {
        const checkboxes = document.querySelectorAll(`input.${type}`);

        checkboxes.forEach(checkbox => {
            checkbox.checked = event.target.checked;
        });
    };
    // Toggle checkboxes for all permissions of a specific feature
toggleFeatureCheckboxes = (event, type) => {
    const checkboxes = document.querySelectorAll(`input.${type}`);

      checkboxes.forEach(checkbox => {
          checkbox.checked = event.target.checked;
      });
};


    $(document).ready(function () {

    });


</script>
@endpush
