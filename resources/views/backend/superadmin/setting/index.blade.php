@extends('backend.layouts.master')
@section('title', 'Settings')
@push('css')
    <link href="{{ asset('backend/assets/select2/css/select2.min.css') }}" rel="stylesheet" />
    <style>
        .select2-selection__choice {
            background-color: var(--bs-gray-200);
            border: none !important;
            font-size: 12px;
            font-size: 0.85rem !important;
        }

        /* Session Item Styles */
    .session-item {
        background: linear-gradient(135deg, #f5f7fa 0%, #f9fafb 100%);
        border-radius: 8px;
        padding: 1rem !important;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
        border: 1px solid #e9ecef !important;
    }

    .session-item:hover {
        background: linear-gradient(135deg, #eef2f7 0%, #f3f5f9 100%);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border-color: #dee2e6 !important;
    }

    .session-item:last-child {
        border-bottom: none !important;
        margin-bottom: 0;
    }

    /* Device Icon */
    .device-icon .icon-wrapper {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    /* Device Info */
    .device-info .device-name h6 {
        color: #2d3436;
        font-size: 15px;
    }

    .device-details small {
        display: inline-block;
        margin-right: 15px;
        font-size: 12px;
    }

    .device-details code {
        background: #f0f0f0;
        padding: 2px 6px;
        border-radius: 3px;
        font-family: 'Courier New', monospace;
        font-size: 11px;
    }

    /* Status Badge */
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 20px;
    }

    .badge-status.active {
        background: #d4edda;
        color: #155724;
    }

    .status-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        background: #28a745;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
            box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7);
        }
        50% {
            opacity: 0.8;
            box-shadow: 0 0 0 6px rgba(40, 167, 69, 0);
        }
    }

    /* Session Actions */
    .session-actions .btn-outline-danger {
        border: 1px solid #dc3545;
        color: #dc3545;
        transition: all 0.3s ease;
        font-size: 13px;
        padding: 6px 12px;
    }

    .session-actions .btn-outline-danger:hover {
        background: #dc3545;
        color: white;
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
    }

    /* Empty State */
    .empty-state {
        padding: 3rem 1rem;
    }

    .empty-icon {
        opacity: 0.5;
    }

    /* Modal Styles */
    .modal-content {
        border-radius: 10px;
        overflow: hidden;
    }

    .modal-header {
        padding: 1.5rem;
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-footer {
        padding: 1rem 1.5rem;
    }

    .alert-info {
        border-radius: 6px;
        padding: 1rem;
        font-size: 13px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .session-item {
            flex-wrap: wrap;
        }

        .session-status,
        .session-actions {
            width: 100%;
            margin-top: 1rem;
            text-align: center;
        }

        .device-details small {
            display: block;
            margin-right: 0;
            margin-bottom: 0.5rem;
        }

        .session-actions .btn {
            width: 100%;
        }
    }
    </style>
@endpush
@section('content')
<div class="container-fluid my-5 py-2">
    <div class="row mb-5">
        <div class="col-lg-3">
            <div class="card position-sticky top-1">
                <ul class="nav flex-column bg-white border-radius-lg p-3">
                    <li class="nav-item">
                        <a class="nav-link text-body d-flex align-items-center" data-scroll="" href="#profile">
                            <i class="ni ni-spaceship me-2 text-dark opacity-6"></i>
                            <span class="text-sm">Profile</span>
                        </a>
                    </li>
                    <li class="nav-item pt-2">
                        <a class="nav-link text-body d-flex align-items-center" data-scroll="" href="#basic-info">
                            <i class="ni ni-books me-2 text-dark opacity-6"></i>
                            <span class="text-sm">Basic Info</span>
                        </a>
                    </li>
                    <li class="nav-item pt-2">
                        <a class="nav-link text-body d-flex align-items-center" data-scroll="" href="#password">
                            <i class="ni ni-atom me-2 text-dark opacity-6"></i>
                            <span class="text-sm">Change Password</span>
                        </a>
                    </li>


                    <li class="nav-item pt-2">
                        <a class="nav-link text-body d-flex align-items-center" data-scroll="" href="#sessions">
                            <i class="ni ni-watch-time me-2 text-dark opacity-6"></i>
                            <span class="text-sm">Sessions</span>
                        </a>
                    </li>

                    <li class="nav-item pt-2">
                        <a class="nav-link text-body d-flex align-items-center" data-scroll="" href="#setting">
                            <i class="ni ni-settings-gear-65 me-2 text-dark opacity-6"></i>
                            <span class="text-sm">Setting</span>
                        </a>
                    </li>

                   

                </ul>
            </div>
        </div>
        <div class="col-lg-9 mt-lg-0 mt-4">

            <div class="card card-body" id="profile">
                <div class="row justify-content-center align-items-center">
                    <div class="col-sm-auto col-4">
                        <div class="avatar avatar-xl position-relative">

                            <img src="{{Storage::url($profileInfo->image)}}" alt="{{@$profileInfo->name}}"
                                class="w-100 border-radius-lg shadow-sm">
                        </div>
                    </div>
                    <div class="col-sm-auto col-8 my-auto">
                        <div class="h-100">
                            <h5 class="mb-1 font-weight-bolder">
                                {{@$profileInfo->name}}
                            </h5>
                            <p class="mb-0 font-weight-bold text-sm">
                                {{@$profileInfo->user_type}}
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-auto ms-sm-auto mt-sm-0 mt-3 d-flex">
                        <label class="form-check-label mb-0">
                            <small id="profileVisibility">Switch to visible</small>
                        </label>
                        <div class="form-check form-switch ms-2">
                            <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault23" checked=""
                                onchange="visible()">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-4" id="basic-info">
                @include('partial.formerror')
                {!! Form::model($profileInfo, [
                    'route' => [Request::segment(1) . '.profilesUpdate'],
                    'method' => 'POST',
                    'files' => true,
                ]) !!}

                <div class="card-header pb-4">
                    <h5>Basic Info</h5>
                </div>
                <div class="card-body pt-0">
                    <div class="row">
                        <div class="col-5">
                            <label class="form-label">Full Name</label>
                            <div class="input-group">
                                {!! Form::text('name', null, ['id' => 'name','class' => 'form-control','required',
                                ]) !!}
                              @if ($errors->has('name')) <span class="text-danger alert">{{ $errors->first('name') }}</span> @endif

                            </div>
                        </div>
                        <div class="col-4">
                            <label class="form-label">User Name</label>
                            <div class="input-group">
                                {!! Form::text('username', null, ['id' => 'username','class' => 'form-control','required',
                                ]) !!}
                              @if ($errors->has('username')) <span class="text-danger alert">{{ $errors->first('username') }}</span> @endif

                            </div>
                        </div>
                        <div class="col-3">
                            <label class="form-label">Position *</label>
                            <div class="input-group">
                                {!! Form::text('position', @$profileInfo->profile->position?:null, ['id' => 'position','class' => 'form-control','required',
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <label class="form-label mt-4">Phone *</label>
                            <div class="input-group">
                                {!! Form::tel('phone',null, ['id' => 'phone','class' => 'form-control','required']) !!}
                               @if ($errors->has('phone')) <span class="text-danger alert">{{ $errors->first('phone') }}</span> @endif
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label mt-4">Email *</label>
                            <div class="input-group">
                                {!! Form::email('email', null, ['id' => 'email','class' => 'form-control','required',
                                ]) !!}
                              @if ($errors->has('email')) <span class="text-danger alert">{{ $errors->first('email') }}</span> @endif
                            </div>
                        </div>
                    </div>
                    <div class="row">

                       

                        <div class="col-3">
                            <label class="form-label mt-4">Gender</label>
                            <div class="input-group">
                                {!! Form::select('gender',['Male'=>'Male','Female'=>'Female','Other'=>'Other'], @$profileInfo->profile->gender?:null, ['id' => 'gender','class' => 'form-control','required',]) !!}
                            </div>
                        </div>
                     <div class="col-3">
                            <label class="form-label mt-4">Notification Enable</label>  
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_notify" id="notification_enable" {{@$profileInfo->is_notify ? 'checked' : ''}}>
                                <label class="form-check-label" for="notification_enable">Enable Notifications</label>
                            </div>
                        </div>

                        <div class="col-6">
                            <label class="form-label mt-4">Upload Photo [150*150]</label>
                            <div class="input-group">
                                {!! Form::file('image', ['id' => 'example-text-input', 'class' => 'form-control']) !!}
                                @if ($errors->has('image')) <span class="text-danger alert">{{ $errors->first('image') }}</span> @endif
                            </div>
                             <img src="{{Storage::url($profileInfo->image)}}" class="img-fluid mt-1" style="max-width:150px; max-height:150px;">

                        </div>
                        <div class="col-12">
                            <label class="form-label mt-4" for="facebook_link">Your Facebook Link</label>
                            <div class="input-group">
                                {!! Form::text('facebook_link', @$profileInfo->profile->facebook_link?:null, ['class' => 'form-control','id' => 'facebook_link']) !!}
                            </div>
                        </div>
                       
                        <div class="col-12">
                            <label class="form-label mt-4" for="linkedin_link">Your LinkedIn Link</label>
                            <div class="input-group">
                                {!! Form::text('linkedin_link', @$profileInfo->profile->linkedin_link?:null, ['class' => 'form-control','id' => 'linkedin_link']) !!}
                            </div>
                        </div>
                       
                        <div class="col-12">
                            <label class="form-label mt-4" for="youtube_link">Your YouTube Link</label>
                            <div class="input-group">
                                {!! Form::text('youtube_link', @$profileInfo->profile->youtube_link?:null, ['class' => 'form-control','id' => 'youtube_link']) !!}
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label mt-4" for="github_link">Your GitHub Link</label>
                            <div class="input-group">
                                {!! Form::text('github_link', @$profileInfo->profile->github_link?:null, ['class' => 'form-control','id' => 'github_link']) !!}
                            </div>
                        </div>
                       
                        <div class="col-12">
                            <label class="form-label mt-4" for="upwork_link">Your Upwork Link</label>
                            <div class="input-group">
                                {!! Form::text('upwork_link', @$profileInfo->profile->upwork_link?:null, ['class' => 'form-control','id' => 'upwork_link']) !!}
                            </div>
                        </div>
                       
                        <div class="col-12">
                            <label class="form-label mt-4">Your Full Address</label>
                            <div class="input-group">
                                {!! Form::text('address', @$profileInfo->address?:null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label mt-4">Your Information</label>
                            <div class="input-group">
                                {!! Form::textarea('description', @$profileInfo->profile->description?:null, ['class' => 'form-control', 'rows' => 4]) !!}
                            </div>
                        </div>

                        <div class="mx-auto mt-2">
                        <button type="submit" class="btn btn-primary btn-sm ms-auto">Update your information</button>
                        </div>
                    </div>

                </div>
            </div>

                {!! Form::close() !!}

            </div>

            <div class="card mt-4" id="password">
                <div class="card-header pb-4">
                    <h5>Change Password</h5>
                </div>
               {!! Form::open(['route' => Request::segment(1) . '.passwordUpdate', 'method' => 'POST']) !!}
                <div class="card-body pt-0">
                    <label class="form-label">Current password</label>
                    <div class="form-group">
                      {!! Form::text('currentpassword',null, ['id' => 'currentpassword','class' => 'form-control'
                        ]) !!}
                      @if ($errors->has('currentpassword')) <span class="text-danger alert">{{ $errors->first('currentpassword') }}</span> @endif
                    </div>
                    <label class="form-label">New password</label>
                    <div class="form-group">
                        {!! Form::password('password', ['id' => 'password','class' => 'form-control']) !!}
                      @if ($errors->has('password')) <span class="text-danger alert">{{ $errors->first('password') }}</span> @endif
                    </div>
                    <label class="form-label">Confirm new password</label>
                    <div class="form-group">
                        {!! Form::password('confirm', ['id' => 'confirm','class' => 'form-control']) !!}
                      @if ($errors->has('confirm')) <span class="text-danger alert">{{ $errors->first('confirm') }}</span> @endif
                    </div>
                    <h5 class="mt-5">Password requirements</h5>
                    <p class="text-muted mb-2">
                        Please follow this guide for a strong password:
                    </p>
                    <ul class="text-muted ps-4 mb-0 float-start">
                        <li>
                            <span class="text-sm">One special characters</span>
                        </li>
                        <li>
                            <span class="text-sm">Min 6 characters</span>
                        </li>
                        <li>
                            <span class="text-sm">One number (2 are recommended)</span>
                        </li>
                        <li>
                            <span class="text-sm">Change it often</span>
                        </li>
                    </ul>
                    <button type="submit" class="btn bg-gradient-dark btn-sm float-end mt-6 mb-0">Update Password</button>
                </div>
                {!! Form::close() !!}
            </div>



            <div class="card mt-4" id="sessions">
                <div class="card-header pb-3">
                    <h5>Active Sessions</h5>
                    <p class="text-sm">This is a list of devices that have logged into your account. Remove those that you do not recognize.</p>
                </div>
                <div class="card-body pt-0">
                    @forelse($fcmTokens as $token)
                        <div class="session-item d-flex align-items-center py-4 border-bottom">
                            <!-- Device Icon -->
                            <div class="device-icon me-3">
                                <div class="icon-wrapper">
                                    @if(str_contains(strtolower($token->device_type ?? ''), 'mobile'))
                                        <i class="fas fa-mobile-alt"></i>
                                    @elseif(str_contains(strtolower($token->device_type ?? ''), 'tablet'))
                                        <i class="fas fa-tablet-alt"></i>
                                    @else
                                        <i class="fas fa-desktop"></i>
                                    @endif
                                </div>
                            </div>

                            <!-- Device Info -->
                            <div class="device-info flex-grow-1">
                                <div class="device-name mb-1">
                                    <h6 class="mb-0 font-weight-bold">
                                        {{ $token->device_type ?? 'Unknown Device' }}
                                        @if($currentIp === $token->ipaddress)
                                            <span class="badge bg-primary ms-2">Current Device</span>
                                        @endif
                                    </h6>
                                </div>
                                <div class="device-details">
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        IP: <code>{{ $token->ipaddress }}</code>
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        Last active: <span class="last-active">{{ $token->created_at?->diffForHumans() ?? 'Recently' }}</span>
                                    </small>
                                </div>
                            </div>

                            <!-- Status Badge -->
                            <div class="session-status me-3">
                                <span class="badge badge-status active">
                                    <span class="status-dot"></span>
                                    Active
                                </span>
                            </div>

                            <!-- Remove Button -->
                            <div class="session-actions">
                                <button type="button" 
                                    class="btn btn-sm btn-outline-danger remove-session-btn"
                                    data-token-id="{{ $token->id }}"
                                    data-url="{{ url('portal/delete-fcm', $token->id) }}"
                                    data-device="{{ $token->device_type ?? 'Unknown Device' }}"
                                    title="Remove this device"
                                    data-bs-toggle="modal" data-bs-target="#deleteSessionModal"
                                    data-modal-device="{{ $token->device_type ?? 'Unknown Device' }}"
                                    data-modal-ip="{{ $token->ipaddress }}">
                                    <i class="fas fa-trash-alt me-1"></i>
                                    Remove
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state text-center py-5">
                            <div class="empty-icon mb-3">
                                <i class="fas fa-inbox text-muted" style="font-size: 48px;"></i>
                            </div>
                            <p class="text-muted mb-0">No active sessions found</p>
                            <small class="text-secondary">You haven't logged in from any devices yet</small>
                        </div>
                    @endforelse
                </div>

                <!-- Confirmation Modal -->
<div class="modal fade" id="deleteSessionModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom bg-light">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                    Remove Device
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-4">
                <p class="mb-3">Are you sure you want to remove this device?</p>
                <div class="alert alert-info mb-0">
                    <strong>Device:</strong> <span id="modalDeviceName" class="fw-bold"></span>
                    <br>
                    <strong>IP Address:</strong> <code id="modalDeviceIp"></code>
                    <br>
                    <strong>Note:</strong> You'll need to log in again on this device.
                </div>
            </div>
            <div class="modal-footer border-top bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>
                    No, Cancel
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash-alt me-1"></i>
                    Yes, Remove
                </button>
            </div>
        </div>
    </div>
</div>

@push('js')
<script>
    // Handle the remove session button click
    document.querySelectorAll('.remove-session-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            var deviceName = button.getAttribute('data-modal-device');
            var deviceIp = button.getAttribute('data-modal-ip');

            // Set the device details in the modal
            document.getElementById('modalDeviceName').textContent = deviceName;
            document.getElementById('modalDeviceIp').textContent = deviceIp;
        });
    });

    // Handle the confirm delete button click in the modal
    document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
        var tokenId = document.querySelector('.remove-session-btn').getAttribute('data-token-id');
        var url = document.querySelector('.remove-session-btn').getAttribute('data-url');

        // Redirect to the delete URL
        window.location.href = url;
    });
</script>
@endpush
            </div>
@if(Auth::user()->user_type=='Superadmin')
            <div class="card mt-4" id="setting">
                <div class="card-header pb-4">
                    <h5>Website Setting</h5>
                    <p class="text-sm mb-0">You can Change Your global setting</p>
                </div>

                @include('partial.formerror')
                {!! Form::model($settingInfo, [
                    'route' => [Request::segment(1) . '.settingUpdate'],
                    'method' => 'POST',
                    'files' => true,
                ]) !!}

                <div class="card-body pt-0">
                    <!-- Basic Information -->
                    <h6 class="text-uppercase text-sm font-weight-bolder mb-3">Basic Information</h6>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Company Name *</label>
                            <div class="input-group">
                                {!! Form::text('company_name', null, ['class' => 'form-control', 'required']) !!}
                                @if ($errors->has('company_name')) <span class="text-danger alert">{{ $errors->first('company_name') }}</span> @endif
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Project Name *</label>
                            <div class="input-group">
                                {!! Form::text('project_name', null, ['class' => 'form-control', 'required']) !!}
                            </div>
                        </div>
                        <div class="col-6 mt-3">
                            <label class="form-label">Website Name *</label>
                            <div class="input-group">
                                {!! Form::text('website_name', null, ['class' => 'form-control', 'required']) !!}
                                @if ($errors->has('website_name')) <span class="text-danger alert">{{ $errors->first('website_name') }}</span> @endif
                            </div>
                        </div>
                        <div class="col-6 mt-3">
                            <label class="form-label">Website Title *</label>
                            <div class="input-group">
                                {!! Form::text('website_title', null, ['class' => 'form-control', 'required']) !!}
                            </div>
                        </div>
                        <div class="col-6 mt-3">
                            <label class="form-label">Prefix *</label>
                            <div class="input-group">
                                {!! Form::text('prefix', null, ['class' => 'form-control', 'maxlength' => '5', 'required']) !!}
                            </div>
                        </div>
                        <div class="col-6 mt-3">
                            <label class="form-label">Owner Name</label>
                            <div class="input-group">
                                {!! Form::text('owner_name', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                    </div>

                    <!-- SEO Settings -->
                    <h6 class="text-uppercase text-sm font-weight-bolder mt-4 mb-3">SEO Settings</h6>
                    <div class="row">
                        <div class="col-12">
                            <label class="form-label">Keywords</label>
                            <div class="input-group">
                                {!! Form::text('keyword', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Canonical Tag</label>
                            <div class="input-group">
                                {!! Form::text('canonical_tag', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Meta Description</label>
                            <div class="input-group">
                                {!! Form::textarea('meta_description', null, ['class' => 'form-control', 'rows' => 2]) !!}
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <h6 class="text-uppercase text-sm font-weight-bolder mt-4 mb-3">Contact Information</h6>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Phone *</label>
                            <div class="input-group">
                                {!! Form::tel('phone', null, ['class' => 'form-control', 'required']) !!}
                                @if ($errors->has('phone')) <span class="text-danger alert">{{ $errors->first('phone') }}</span> @endif
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Email *</label>
                            <div class="input-group">
                                {!! Form::email('email', null, ['class' => 'form-control', 'required']) !!}
                                @if ($errors->has('email')) <span class="text-danger alert">{{ $errors->first('email') }}</span> @endif
                            </div>
                        </div>
                        <div class="col-6 mt-3">
                            <label class="form-label">Office Phone</label>
                            <div class="input-group">
                                {!! Form::tel('office_phone', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-6 mt-3">
                            <label class="form-label">Office Email</label>
                            <div class="input-group">
                                {!! Form::email('office_email', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Company Address *</label>
                            <div class="input-group">
                                {!! Form::textarea('address', null, ['class' => 'form-control', 'rows' => 2, 'required']) !!}
                                @if ($errors->has('address')) <span class="text-danger alert">{{ $errors->first('address') }}</span> @endif
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Company Address (Alternative)</label>
                            <div class="input-group">
                                {!! Form::text('company_address', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Web Address</label>
                            <div class="input-group">
                                {!! Form::text('web_address', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                    </div>

                    <!-- Financial Information -->
                    <h6 class="text-uppercase text-sm font-weight-bolder mt-4 mb-3">Financial Information</h6>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">BIN Number *</label>
                            <div class="input-group">
                                {!! Form::text('bin_number', null, ['class' => 'form-control', 'required']) !!}
                                @if ($errors->has('bin_number')) <span class="text-danger alert">{{ $errors->first('bin_number') }}</span> @endif
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label">VAT Number *</label>
                            <div class="input-group">
                                {!! Form::text('vat_number', null, ['class' => 'form-control', 'required']) !!}
                                @if ($errors->has('vat_number')) <span class="text-danger alert">{{ $errors->first('vat_number') }}</span> @endif
                            </div>
                        </div>
                        <div class="col-4 mt-3">
                            <label class="form-label">Currency Name *</label>
                            <div class="input-group">
                                {!! Form::select('currency_name', ['BDT'=>'BDT', 'TK'=>'TK', 'USD'=>'USD'], null, ['class' => 'form-control select2', 'required']) !!}
                                @if ($errors->has('currency_name')) <span class="text-danger alert">{{ $errors->first('currency_name') }}</span> @endif
                            </div>
                        </div>
                       
                        <div class="col-4 mt-3">
                            <label class="form-label">Currency Icon *</label>
                            <div class="input-group">
                                {!! Form::select('currency_icon', ['৳'=>'৳', '৲'=>'৲', '$'=>'$'], null, ['class' => 'form-control select2', 'required']) !!}
                            </div>
                        </div>
                        <div class="col-3 mt-3">
                            <label class="form-label">Refer Bonus Amount *</label>
                            <div class="input-group">
                                {!! Form::number('refer_amount', null, ['class' => 'form-control', 'step' => '0.01', 'min' => '0', 'required']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Hot URL *</label>
                            <div class="input-group">
                                {!! Form::text('hot_url', null, ['class' => 'form-control', 'required']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">calendar *</label>
                            <div class="input-group">
                                {!! Form::text('calendar_url', null, ['class' => 'form-control', 'required']) !!}
                            </div>
                        </div>
                    </div>

                    <!-- Printing Settings -->
                    <h6 class="text-uppercase text-sm font-weight-bolder mt-4 mb-3">Printing Settings</h6>
                    <div class="row">
                        <div class="col-12">
                            <label class="form-label">Print Headline</label>
                            <div class="input-group">
                                {!! Form::text('print_headline', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Print Message</label>
                            <div class="input-group">
                                {!! Form::textarea('print_message', null, ['class' => 'form-control', 'rows' => 2]) !!}
                            </div>
                        </div>
                        <div class="col-6 mt-3">
                            <label class="form-label">Print First Note</label>
                            <div class="input-group">
                                {!! Form::text('print_first_note', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-6 mt-3">
                            <label class="form-label">Print Second Note</label>
                            <div class="input-group">
                                {!! Form::text('print_second_note', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Printing Logo</label>
                            <div class="input-group">
                                {!! Form::file('printing_logo', ['class' => 'form-control']) !!}
                                @if ($errors->has('printing_logo')) <span class="text-danger alert">{{ $errors->first('printing_logo') }}</span> @endif
                            </div>
                            @if(@$settingInfo->printing_logo)
                                <img src="{{Storage::url(@$settingInfo->printing_logo)}}" class="img-fluid mt-1" style="max-width:150px; max-height:150px;">
                            @endif
                        </div>
                    </div>

                    <!-- Fraud API Settings -->
                    <h6 class="text-uppercase text-sm font-weight-bolder mt-4 mb-3">Fraud API Settings</h6>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Fraud API Username</label>
                            <div class="input-group">
                                {!! Form::text('fraud_api_user_name', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Fraud API Password</label>
                            <div class="input-group">
                                {!! Form::text('fraud_api_user_password', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Fraud API Key</label>
                            <div class="input-group">
                                {!! Form::text('fraud_api_user_key', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                    </div>
                    <h6 class="text-uppercase text-sm font-weight-bolder mt-4 mb-3">Google API Settings</h6>
                    <div class="row">
                         <div class="col-12">
                                <label class="form-label" for="google_tag_script">Google Tag Script</label>
                                <div class="input-group">
                                    {!! Form::textarea('google_tag_script',null, ['id' => 'google_tag_script','class' => 'form-control','required','rows'=>4
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="google_tag_manager">Google Tag Manager</label>
                                <div class="input-group">
                                    {!! Form::textarea('google_tag_manager',null, ['id' => 'google_tag_manager','class' => 'form-control','required','rows'=>3
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-6 mt-3">
                            <label class="form-label" >Facebook Page ID
                            </label>
                            <div class="input-group">
                                {!! Form::number('fb_page_id', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                            <div class="col-6 mt-3">
                            <label class="form-label"> Google Map ID
                            </label>
                            <div class="input-group">
                                {!! Form::text('google_map_id', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Google Map Key</label>
                            <div class="input-group">
                                {!! Form::text('google_map_key', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Google Map Script(Embed Map)</label>
                            <div class="input-group">
                                {!! Form::textarea('google_map_script',null, ['id' => 'google_map_script','class' => 'form-control','required','rows'=>3
                                    ]) !!}
                            </div>
                        </div>
                        
                    </div>

                    <!-- SMS Settings -->
                    <h6 class="text-uppercase text-sm font-weight-bolder mt-4 mb-3">SMS Settings</h6>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">SMS User</label>
                            <div class="input-group">
                                {!! Form::text('sms_user', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label">SMS Password</label>
                            <div class="input-group">
                                {!! Form::text('sms_password', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-4 mt-3">
                            <label class="form-label">API Key</label>
                            <div class="input-group">
                                {!! Form::text('api_key', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-4 mt-3">
                            <label class="form-label">API Secret</label>
                            <div class="input-group">
                                {!! Form::text('api_secret', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-4 mt-3">
                            <label class="form-label">Sender ID</label>
                            <div class="input-group">
                                {!! Form::text('sender_id', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-4 mt-3">
                            <label class="form-label">SMS Rate</label>
                            <div class="input-group">
                                {!! Form::number('sms_rate', null, ['class' => 'form-control', 'step' => '0.01', 'min' => '0']) !!}
                            </div>
                        </div>
                        <div class="col-4 mt-3">
                            <label class="form-label">SMS Type</label>
                            <div class="input-group">
                                {!! Form::select('sms_type', ['Masking'=>'Masking', 'Non-Masking'=>'Non-Masking'], null, ['class' => 'form-control select2']) !!}
                            </div>
                        </div>
                        <div class="col-4 mt-3">
                            <label class="form-label">SMS Status</label>
                            <div class="input-group">
                                {!! Form::select('sms_status', ['0'=>'Inactive', '1'=>'Active'], null, ['class' => 'form-control select2']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">SMS Text Template</label>
                            <div class="input-group">
                                {!! Form::text('sms_text', null, ['class' => 'form-control']) !!}
                            </div>
                            <small class="text-muted">Use #CUSTOMER#, #AMOUNT#, #COMPANYNAME# as placeholders</small>
                        </div>
                    </div>

                    <!-- Social Media Links -->
                    <h6 class="text-uppercase text-sm font-weight-bolder mt-4 mb-3">Social Media</h6>
                    <div class="row">
                        <div class="col-12">
                            <label class="form-label">Facebook Link *</label>
                            <div class="input-group">
                                {!! Form::text('facebook', null, ['class' => 'form-control', 'required']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Youtube Link</label>
                            <div class="input-group">
                                {!! Form::text('youtube', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Twitter Link</label>
                            <div class="input-group">
                                {!! Form::text('twitter', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Instagram Link</label>
                            <div class="input-group">
                                {!! Form::text('instagram', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Linkdin Link</label>
                            <div class="input-group">
                                {!! Form::text('linkedin', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Github Link</label>
                            <div class="input-group">
                                {!! Form::text('github', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Whatsapp Link</label>
                            <div class="input-group">
                                {!! Form::text('whatsapp', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">Upwork Link</label>
                            <div class="input-group">
                                {!! Form::text('upwork', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                    </div>

                    <!-- Additional Settings -->
                    <h6 class="text-uppercase text-sm font-weight-bolder mt-4 mb-3">Additional Settings</h6>
                    <div class="row">
                        <div class="col-12">
                            <label class="form-label">Footer Information</label>
                            <div class="input-group">
                                {!! Form::text('footer_information', null, ['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label">JSON Schema</label>
                            <div class="input-group">
                                {!! Form::textarea('json_schema', null, ['class' => 'form-control', 'rows' => 4]) !!}
                            </div>
                        </div>
                    </div>

                    <!-- Media Files -->
                    <h6 class="text-uppercase text-sm font-weight-bolder mt-4 mb-3">Media Files</h6>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Website Favicon [20*20]</label>
                            <div class="input-group">
                                {!! Form::file('favicon', ['class' => 'form-control']) !!}
                                @if ($errors->has('favicon')) <span class="text-danger alert">{{ $errors->first('favicon') }}</span> @endif
                            </div>
                            @if(@$settingInfo->favicon)
                                <img src="{{Storage::url(@$settingInfo->favicon)}}" class="img-fluid mt-1" style="max-width:20px; max-height:20px;">
                            @endif
                        </div>
                        <div class="col-6">
                            <label class="form-label">Website Logo [150*150]</label>
                            <div class="input-group">
                                {!! Form::file('logo', ['class' => 'form-control']) !!}
                                @if ($errors->has('logo')) <span class="text-danger alert">{{ $errors->first('logo') }}</span> @endif
                            </div>
                            @if(@$settingInfo->logo)
                                <img src="{{Storage::url(@$settingInfo->logo)}}" class="img-fluid mt-1" style="max-width:150px; max-height:150px;">
                            @endif
                        </div>
                        <div class="col-6 mt-3">
                            <label class="form-label">Company Logo</label>
                            <div class="input-group">
                                {!! Form::file('company_logo', ['class' => 'form-control']) !!}
                                @if ($errors->has('company_logo')) <span class="text-danger alert">{{ $errors->first('company_logo') }}</span> @endif
                            </div>
                            @if(@$settingInfo->company_logo)
                                <img src="{{Storage::url(@$settingInfo->company_logo)}}" class="img-fluid mt-1" style="max-width:150px; max-height:150px;">
                            @endif
                        </div>
                        <div class="col-12 mt-3">
                            <div class="input-group">
                                <span class="input-group-btn">
                                    <a id="background_image" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                                        <i class="fa fa-picture-o"></i> Website Background Photo [1200*1800]
                                    </a>
                                </span>
                                {!! Form::text('background_image', null, ['id' => 'thumbnail', 'class' => 'form-control', 'readonly', 'required', 'style'=>'height:40px']) !!}
                                @if ($errors->has('background_image'))
                                <span class="text-danger alert">{{ $errors->first('background_image') }}</span>
                                @endif
                                <img id="holder" style="margin-top:15px;max-height:100px;">
                            </div>
                            @if(@$settingInfo->background_image)
                                <img src="{{@$settingInfo->background_image}}" class="img-fluid mt-1">
                            @endif
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 text-center my-4">
                            <button type="submit" class="btn btn-primary btn-sm ms-auto">Update Settings</button>
                        </div>
                    </div>
                </div>

                {!! Form::close() !!}
            </div>

            @endif
        </div>
    </div>

</div>
@endsection
@php
 use App\Models\User;
@endphp
@push('js')
<!-- CKEditor init -->
<script src="{{ asset('backend/assets/select2/js/select2.min.js') }}"></script>
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/ckeditor/4.5.11/ckeditor.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/ckeditor/4.5.11/adapters/jquery.js"></script>

<script>
    $('.select2').select2();
    $('#background_image').filemanager('filemanager');

    var route_prefix = "/image";
    $('textarea[name=description]').ckeditor({
        width: '100%',
        extraAllowedContent: 'a[rel]',
        extraPlugins: 'uicolor,colorbutton,colordialog,font',
        format_tags: 'p;h1;h2;h3;h4;h5;h6;pre;address;div',
        removePlugins: 'image,pwimage,about,blockquotes,link',
        allowedContent: true
    });

    $(document).ready(function () {
        $dynamicid = window.location.pathname.split("/").pop();
        if ($dynamicid == 'setting') {
            $('#companyname').focus();
        }

        // FCM Token Delete Confirmation
        let deleteModal = null;
        let selectedTokenId = null;
        let selectedUrl = null;

        // Initialize modal
        const modalElement = document.getElementById('deleteSessionModal');
        if (modalElement) {
            deleteModal = new bootstrap.Modal(modalElement);
        }

        // Open delete confirmation modal
        document.querySelectorAll('.remove-session-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                selectedTokenId = this.dataset.tokenId;
                selectedUrl = this.dataset.url;
                const deviceName = this.dataset.device;
                const deviceIp = this.closest('.session-item').querySelector('code').textContent;
                
                // Set modal content
                document.getElementById('modalDeviceName').textContent = deviceName;
                document.getElementById('modalDeviceIp').textContent = deviceIp;
                
                // Show modal
                if (deleteModal) {
                    deleteModal.show();
                }
            });
        });

        // Confirm delete
        const confirmBtn = document.getElementById('confirmDeleteBtn');
        if (confirmBtn) {
            confirmBtn.addEventListener('click', function() {
                if (selectedUrl) {
                    // Add loading state
                    this.disabled = true;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Removing...';
                    
                    // Show loading message
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-info mt-3 mb-0';
                    alertDiv.innerHTML = '<i class="fas fa-circle-notch fa-spin me-2"></i>Processing your request...';
                    document.querySelector('#deleteSessionModal .modal-body').appendChild(alertDiv);
                    
                    // Redirect after short delay
                    setTimeout(() => {
                        window.location.href = selectedUrl;
                    }, 1000);
                }
            });
        }

        // Reset on modal close
        if (modalElement) {
            modalElement.addEventListener('hidden.bs.modal', function() {
                selectedTokenId = null;
                selectedUrl = null;
                
                // Reset button state
                const confirmBtn = document.getElementById('confirmDeleteBtn');
                if (confirmBtn) {
                    confirmBtn.disabled = false;
                    confirmBtn.innerHTML = '<i class="fas fa-trash-alt me-1"></i>Yes, Remove';
                }
                
                // Remove loading message if exists
                const alertDiv = document.querySelector('#deleteSessionModal .alert-info');
                if (alertDiv && alertDiv.textContent.includes('Processing')) {
                    alertDiv.remove();
                }
            });
        }
    });
</script>
@endpush
