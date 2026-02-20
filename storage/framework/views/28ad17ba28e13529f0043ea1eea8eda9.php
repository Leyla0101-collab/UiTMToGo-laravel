<?php if (isset($component)) { $__componentOriginal09258b082cb7feea5c3a304d0211a36c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal09258b082cb7feea5c3a304d0211a36c = $attributes; } ?>
<?php $component = App\View\Components\MasterLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('master-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\MasterLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-block card-stretch">
                    <div class="card-body p-0">
                        <div class="d-flex justify-content-between align-items-center p-3">
                            <h5 class="font-weight-bold"><?php echo e($pageTitle); ?></h5>

                            <a href="<?php echo e(route('deliveryman.index')); ?>" class="float-right btn btn-sm btn-primary"><i class="fa fa-angle-double-left"></i> <?php echo e(__('message.back')); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a href="<?php echo e(route('deliveryman-view.show', $data->id)); ?>" class="nav-link <?php echo e($type == 'detail' ? 'active': ''); ?>"> <?php echo e(__('message.profile')); ?> </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('deliveryman-view.show', [ 'id' => $data->id, 'type' => 'wallethistory'])); ?>" class="nav-link <?php echo e($type == 'wallethistory' ? 'active': ''); ?>"> <?php echo e(__('message.wallet')); ?> </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('deliveryman-view.show', [ 'id' => $data->id, 'type' => 'orderhistory'])); ?>" class="nav-link <?php echo e($type == 'orderhistory' ? 'active': ''); ?>"> <?php echo e(__('message.order')); ?> </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('deliveryman-view.show', [ 'id' => $data->id, 'type' => 'withdrawrequest'])); ?>" class="nav-link <?php echo e($type == 'withdrawrequest' ? 'active': ''); ?>"> <?php echo e(__('message.withdrawrequest')); ?> </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('deliveryman-view.show', [ 'id' => $data->id, 'type' => 'document'])); ?>" class="nav-link <?php echo e($type == 'document' ? 'active': ''); ?>"> <?php echo e(__('message.document')); ?> </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('deliveryman-view.show', [ 'id' => $data->id, 'type' => 'vehicle_information'])); ?>" class="nav-link <?php echo e($type == 'vehicle_information' ? 'active': ''); ?>"> <?php echo e(__('message.vehicle_information')); ?> </a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="row">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if( $type == 'detail' ): ?>
                                    <div class="col-lg-4">
                                        <div class="card card-block p-card">
                                            <div class="profile-box">
                                                <div class="profile-card rounded">
                                                    <img class="rounded-circle avatar-100 d-block mx-auto image-fluid mb-3 profile_image_preview" src="<?php echo e(getSingleMedia($data,'profile_image', null)); ?>" alt="profile-pic">
                                                    <h3 class="font-600 text-white text-center mb-0"><?php echo e(optional($data)->name); ?></h3>
                                                    <p class="text-white text-center mb-5">
                                                        <?php
                                                            $status = 'warning';
                                                            $status_name = 'inactive';
                                                            switch ($data->status) {
                                                                case 0:
                                                                    $status = 'warning';
                                                                    $status_name = __('message.inactive');
                                                                    break;
                                                                case 1:
                                                                    $status = 'success';
                                                                    $status_name = __('message.active');
                                                                    break;
                                                            }
                                                        ?>
                                                        <span class="text-capitalize badge bg-<?php echo e($status); ?>"><?php echo e($status_name); ?></span>
                                                    </p>
                                                </div>
                                                <div class="pro-content rounded">
                                                    <div class="d-flex align-items-center mb-3">
                                                        <div class="p-icon mr-3">
                                                            <i class="fas fa-envelope"></i>
                                                        </div>
                                                        <p class="mb-0 eml"><?php echo e(auth()->user()->hasRole('admin') ? maskSensitiveInfo('email',$data->email) : maskSensitiveInfo('email',$data->email)); ?></p>
                                                    </div>
                                                    <div class="d-flex align-items-center mb-3">
                                                        <div class="p-icon mr-3">
                                                            <i class="fas fa-phone-alt"></i>
                                                        </div>
                                                        <p class="mb-0"><?php echo e(auth()->user()->hasRole('admin') ? maskSensitiveInfo('contact_number',$data->contact_number) : maskSensitiveInfo('contact_number',$data->contact_number)); ?></p>
                                                    </div>
                                                    <div class="d-flex align-items-center mb-3">
                                                        <div class="p-icon mr-3">
                                                            <i class="fas fa-map"></i>
                                                        </div>
                                                        <p class="mb-0"><?php echo e(auth()->user()->hasRole('admin') ? optional($data->city)->name : maskSensitiveInfo('city',optional($data->city)->name)); ?></p> , <p class="mb-0"><?php echo e(auth()->user()->hasRole('admin') ? optional($data->country)->name : maskSensitiveInfo('country',optional($data->country)->name)); ?></p>
                                                    </div>
                                                    <div class="d-flex align-items-center mb-3">
                                                        <div class="p-icon mr-3">
                                                            <i class="fa fa-code-branch"></i>
                                                        </div>
                                                        <p class="mb-0"><?php echo e(__('message.app_version') . ' : ' . (auth()->user()->hasRole('admin') ? ($data->app_version ? : '0') : '0')); ?></p>
                                                    </div>
                                                    <div class="d-flex align-items-center mb-3">
                                                        <div class="p-icon mr-3">
                                                            <i class="fas fa-osi"></i>
                                                        </div>
                                                        <p class="mb-0"><?php echo e(__('message.app_source') . '  : ' . (auth()->user()->hasRole('admin') ? ($data->app_source ? : 'N/A') : 'N/A')); ?></p>
                                                    </div>
                                                    <div class="d-flex align-items-center mb-3">
                                                        <div class="p-icon mr-3">
                                                            <i class="fa-solid fa-clock-rotate-left"></i>
                                                        </div>
                                                        <p class="mb-0"><?php echo e(__('message.last_active') . '  : ' . (auth()->user()->hasRole('admin') ? (dateAgoFormate($data->last_actived_at) ? : 'N/A') : 'N/A')); ?></p>
                                                    </div>
                                                    <div class="d-flex align-items-center mb-3">
                                                        <div class="p-icon mr-3">
                                                            <i class="fa-solid fa-truck"></i>
                                                        </div>
                                                        <p class="mb-0"><?php echo e(__('message.vehicle') . ' : ' . (auth()->user()->hasRole('admin') ? (optional($data->vehicle)->title ? : 'N/A') : 'N/A')); ?></p>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="card card-block mr-3">
                                                <div class="header-title ml-3 mt-3 d-flex justify-content-between align-items-center">
                                                    <h4 class="card-title mb-0"><?php echo e(__('message.verification_detail')); ?></h4>
                                                </div>
                                                <hr>
                                                <div class="row col-md-12">
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive">
                                                            <table id="verification-table" class="table mb-0 table-bordered text-center mb-2 ml-1" role="grid">
                                                                <thead>
                                                                    <tr>
                                                                        <th scope='col'><?php echo e(__('message.type')); ?></th>
                                                                        <th scope='col'><?php echo e(__('message.is_auto_verified')); ?></th>
                                                                        <th scope='col'><?php echo e(__('message.verified_date')); ?></th>
                                                                        <th scope='col'><?php echo e(__('message.action')); ?></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td><?php echo e(__('message.email')); ?></td>
                                                                        <td><?php echo e(($user->is_autoverified_email == 1 ? 'yes' :'no')); ?></td>
                                                                        <td><?php echo e(dateAgoFormate($user->email_verified_at)); ?></td>
                                                                        <td>
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->email_verified_at !=null): ?>
                                                                                <button type="button" class="btn btn-sm btn-primary update-verification" data-type="email" data-id="<?php echo e($user->id); ?>"><?php echo e(__('message.re_verification')); ?></button>
                                                                            <?php else: ?>
                                                                                <?php echo e('-'); ?>

                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><?php echo e(__('message.mobile')); ?></td>
                                                                        <td><?php echo e(($user->is_autoverified_mobile == 1 ? 'yes' :'no')); ?></td>
                                                                        <td><?php echo e(dateAgoFormate($user->otp_verify_at)); ?></td>
                                                                        <td>
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->otp_verify_at !=null): ?>
                                                                                <button type="button" class="btn btn-sm btn-primary update-verification" data-type="mobile" data-id="<?php echo e($user->id); ?>"><?php echo e(__('message.re_verification')); ?></button>
                                                                            <?php else: ?>
                                                                                <?php echo e('-'); ?>

                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><?php echo e(__('message.document')); ?></td>
                                                                        <td><?php echo e(($user->is_autoverified_document == 1 ? 'yes' :'no')); ?></td>
                                                                        <td><?php echo e(dateAgoFormate($user->document_verified_at)); ?></td>
                                                                        <td>
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($requiredDocumentIds): ?>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->document_verified_at !=null): ?>
                                                                                    <button type="button" class="btn btn-sm btn-primary update-verification" data-type="document" data-id="<?php echo e($user->id); ?>"><?php echo e(__('message.re_verification')); ?></button>
                                                                                <?php else: ?>
                                                                                    <?php echo e('-'); ?>

                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                            <?php else: ?>
                                                                             <?php echo e(__('message.document_not_req')); ?>

                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                            <form id="update-form" action="<?php echo e(route('update-verification', ['user' => $user])); ?>" method="POST" style="display: none;">
                                                                <?php echo csrf_field(); ?>
                                                                <input type="hidden" name="type" id="update-type">
                                                                <input type="hidden" name="id" id="update-id">
                                                                <input type="hidden" name="confirm" id="update-confirm">
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="card card-block mr-3">
                                                <div class="header-title ml-3 mt-3 d-flex justify-content-between align-items-center">
                                                    <h4 class="card-title mb-0"><?php echo e(__('message.last_location')); ?></h4>
                                                    <a href="https://www.google.com/maps/search/?api=1&query=<?php echo e($data->latitude); ?>,<?php echo e($data->longitude); ?>" target="_blank" class="location-link">
                                                      <div class="mr-2">
                                                        <?php echo e(__('message.view_map')); ?>

                                                      </div>
                                                    </a>
                                                </div>
                                                <hr>
                                                <div class="row col-md-12">
                                                    <div class="col-md-4">
                                                        <div class="card card-block">
                                                            <div class="card-body">
                                                                <div class="top-block-one">
                                                                    <p class="mb-1"><?php echo e(__('message.latitude')); ?></p>
                                                                    <h5><?php echo e(($data->latitude ? : '0')); ?></h5>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="card card-block">
                                                            <div class="card-body">
                                                                <div class="top-block-one">
                                                                    <p class="mb-1"><?php echo e(__('message.longitude')); ?></p>
                                                                    <h5><?php echo e(($data->longitude ? : '0')); ?></h5>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="card card-block">
                                                            <div class="card-body">
                                                                <div class="top-block-one">
                                                                    <p class="mb-1"><?php echo e(__('message.last_active')); ?></p>
                                                                    <p><?php echo e(dateAgoFormate($data->last_actived_at) ? : null); ?></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="card card-block mr-3">
                                                <div class="header-title ml-3 mt-3">
                                                    <h4 class="card-title"><?php echo e(__('message.bank_details')); ?></h4>
                                                </div>
                                                <hr>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $bank_detail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <div class="row">
                                                        <div class="form-group col-md-3 ">
                                                            <?php echo e(html()->label(__('message.bank_name'))->for('bank_name')->class('form-control-label text-secondary ml-2')); ?>

                                                            <h6 class="ml-2"><?php echo e(optional($value)->bank_name); ?></h6>
                                                        </div>

                                                        <div class="form-group col-md-3">
                                                            <?php echo e(html()->label(__('message.bank_account_holder_name'))->for('bank_account_holder_name')->class('form-control-label text-secondary ml-2')); ?>


                                                            <h6 class="ml-2"> <?php echo e(optional($value)->account_holder_name); ?></h6>
                                                        </div>

                                                        <div class="form-group col-md-3">
                                                            <?php echo e(html()->label(__('message.account_number'))->for('account_number')->class('form-control-label text-secondary ml-2')); ?>


                                                            <h6 class="ml-2"> <?php echo e(optional($value)->account_number); ?></h6>
                                                        </div>

                                                        <div class="form-group col-md-3">
                                                            <?php echo e(html()->label(__('message.bank_ifsc_code'))->for('bank_ifsc_code')->class('form-control-label text-secondary ml-2')); ?>


                                                            <h6 class="ml-2"> <?php echo e(optional($value)->bank_code); ?></h6>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <div class="row">
                                                        <div class="row col-md-12">
                                                            <div class="form-group col-md-3">
                                                                <?php echo e(html()->label(__('message.bank_address'))->for('bank_address')->class('form-control-label text-secondary ml-2')); ?>


                                                                <h6 class="ml-2"><?php echo e(optional($value)->bank_address); ?></h6>
                                                            </div>

                                                            <div class="form-group col-md-3">
                                                                <?php echo e(html()->label(__('message.routing_number'))->for('routing_number')->class('form-control-label text-secondary ml-2')); ?>


                                                                <h6 class="ml-2"> <?php echo e(optional($value)->routing_number); ?></h6>
                                                            </div>

                                                            <div class="form-group col-md-3">
                                                                <?php echo e(html()->label(__('message.bank_iban'))->for('bank_iban')->class('form-control-label text-secondary ml-2')); ?>


                                                                <h6 class="ml-2"> <?php echo e(optional($value)->bank_iban); ?></h6>
                                                            </div>

                                                            <div class="form-group col-md-3">
                                                                <?php echo e(html()->label(__('message.bank_swift'))->for('bank_swift')->class('form-control-label text-secondary ml-2')); ?>


                                                                <h6 class="ml-2"> <?php echo e(optional($value)->bank_swift); ?></h6>
                                                            </div>
                                                                <hr>
                                                        </div>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="row">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if( $type == 'wallethistory' ): ?>
                                    <div class="row col-md-8">
                                        <div class="col-md-4">
                                            <div class="card card-block">
                                                <div class="card-body">
                                                    <div class="top-block-one">
                                                        <p class="mb-1"><?php echo e(__('message.wallet_total_balance')); ?></p>
                                                        <h5><?php echo e(getPriceFormat($earning_detail->user_wallet_sum_total_amount) ?? 0); ?> </h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card card-block">
                                                <div class="card-body">
                                                    <div class="top-block-one">
                                                        <p class="mb-1"><?php echo e(__('message.total_withdrawal')); ?></p>
                                                        <p></p>
                                                        <h5><?php echo e(getPriceFormat($earning_detail->user_wallet_sum_total_withdrawn) ?? 0); ?></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card card-block">
                                                <div class="card-body">
                                                    <div class="top-block-one">
                                                        <p class="mb-1"><?php echo e(__('message.admin_commision')); ?></p>
                                                        <p></p>
                                                        <h5><?php echo e(getPriceFormat ($earning_detail->get_payment_sum_admin_commission)  ?? 0); ?> </h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card card-block">
                                                <div class="card-body">
                                                    <div class="top-block-one">
                                                        <p class="mb-1"><?php echo e(__('message.earning_balance')); ?></p>
                                                        <p></p>
                                                        <h5><?php echo e(getPriceFormat ($earning_detail->delivery_man_commission)  ?? 0); ?> </h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card card-block">
                                                <div class="card-body">
                                                    <div class="top-block-one">
                                                        <p class="mb-1"><?php echo e(__('message.total_order')); ?></p>
                                                        <p></p>
                                                        <h5> <?php echo e(optional($earning_detail)->total_order); ?> </h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card card-block">
                                                <div class="card-body">
                                                    <div class="top-block-one">
                                                        <p class="mb-1"><?php echo e(__('message.paid_order')); ?></p>
                                                        <p></p>
                                                        <h5><?php echo e(optional($earning_detail)->paid_order); ?> </h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row col-md-4 ml-4 mb-3">
                                        <div class="card card-block">
                                            <div class="card-header d-flex justify-content-between">
                                                <div class="header-title">
                                                    <h4 class="card-title mb-0"><?php echo e(__('message.add_form_title', [ 'form' => __('message.wallet') ])); ?></h4>
                                                </div>
                                            </div>
                                            <div class="card-body mr-4">
                                                <?php echo e(html()->form('POST', route('savewallet-save', $data->id))->open()); ?>

                                                    <div class="row">
                                                        <div class="form-group col-md-6">
                                                            <?php echo e(html()->label(__('message.type').' <span class="text-danger">*</span>')->class('form-control-label')); ?>

                                                            <?php echo e(html()->select('type', ['credit' => __('message.credit'), 'debit' => __('message.debit')], old('type'))
                                                                ->class('form-control select2js')
                                                                ->attribute('required', true)); ?>

                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <?php echo e(html()->label(__('message.amount').' <span class="text-danger">*</span>')->class('form-control-label')); ?>

                                                            <?php echo e(html()->number('amount', old('amount'))
                                                                ->class('form-control')
                                                                ->attribute('min', 0)
                                                                ->attribute('step', 'any')
                                                                ->attribute('required', true)
                                                                ->placeholder(__('message.amount'))); ?>

                                                        </div>
                                                    </div>
                                                    <?php echo e(html()->submit(__('message.save'))->class('btn btn-md btn-primary float-right')); ?>

                                                <?php echo e(html()->form()->close()); ?>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="card card-block ml-1 mr-2">
                                                    <div class="card-header d-flex justify-content-between flex-wrap">
                                                        <div class="header-title">
                                                            <h4 class="card-title"><?php echo e(__('message.wallethistory')); ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive mt-4">
                                                            <table id="" class="table mb-0 table-bordered text-center" role="grid">
                                                                <thead>
                                                                    <tr>
                                                                        <th scope='col'><?php echo e(__('message.order_id')); ?></th>
                                                                        <th scope='col'><?php echo e(__('message.transaction_type')); ?></th>
                                                                        <th scope='col'><?php echo e(__('message.amount')); ?></th>
                                                                        <th scope='col'><?php echo e(__('message.date')); ?></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($wallet_history) > 0): ?>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $wallet_history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <tr>
                                                                                <td><a href="<?php echo e(route('order-view.show', $value->order_id)); ?>"><?php echo e(optional($value)->order_id ?? null); ?></a></td>
                                                                                <?php
                                                                                    $key = str_replace('_', ' ', ucwords($value->transaction_type ?? '-', '_'));
                                                                                ?>
                                                                                <td><?php echo e($key); ?></td>
                                                                                <td>
                                                                                    <span class="
                                                                                        <?php if(optional($value)->type == 'credit'): ?>
                                                                                            text-success
                                                                                        <?php elseif(optional($value)->type == 'debit'): ?>
                                                                                            text-danger
                                                                                        <?php endif; ?>
                                                                                    "><?php echo e(getPriceFormat($value->amount) ?? '-'); ?></span>
                                                                                </td>
                                                                                <td><?php echo e(dateAgoFormate($value->created_at) ?? '-'); ?></td>
                                                                            </tr>
                                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                    <?php else: ?>
                                                                        <tr>
                                                                            <td colspan="9"><?php echo e(__('message.no_record_found')); ?></td>
                                                                        </tr>
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="card card-block ml-2 mr-2">
                                                    <div class="card-header d-flex justify-content-between flex-wrap">
                                                        <div class="header-title">
                                                            <h4 class="card-title"><?php echo e(__('message.earning_history')); ?></h4>
                                                        </div>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive mt-4">
                                                            <table id="" class="table mb-0 table-bordered text-center" role="grid">
                                                                <thead>
                                                                    <tr>
                                                                        <th scope='col'><?php echo e(__('message.order_id')); ?></th>
                                                                        <th scope='col'><?php echo e(__('message.earning')); ?></th>
                                                                        <th scope='col'><?php echo e(__('message.admin_commission')); ?></th>
                                                                        <th scope='col'><?php echo e(__('message.payment_type')); ?></th>
                                                                        <th scope='col'><?php echo e(__('message.date')); ?></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if( count($earning_detail_items) > 0): ?>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $earning_detail_items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <tr>
                                                                                <td><a href="<?php echo e(route('order.show', $value->order_id)); ?>"><?php echo e(optional($value)->order_id); ?></a></td>
                                                                                <td><?php echo e(getPriceFormat($value->delivery_man_commission) ?? '-'); ?></td>
                                                                                <td><?php echo e(getPriceFormat($value->admin_commission) ?? '-'); ?></td>
                                                                                <td><?php echo e($value->payment_type ?? '-'); ?></td>
                                                                                <td><?php echo e(dateAgoFormate($value->created_at) ?? '-'); ?></td>
                                                                            </tr>
                                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                    <?php else: ?>
                                                                        <tr>
                                                                            <td colspan="9"><?php echo e(__('message.no_record_found')); ?></td>
                                                                        </tr>
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if( $type == 'orderhistory'): ?>
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="card card-block mr-1 ml-1">
                                                    <div class="card-body p-2 mr-2">
                                                        <table id="basic-table" class="table mb-3  text-center">
                                                            <thead>
                                                                <tr>
                                                                    <th scope='col'><?php echo e(__('message.order_id')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.pickup_address')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.delivery_address')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.pickup_date')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.delivery_date')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.invoice')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.created_at')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.status')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.is_return')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.assign')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.action')); ?></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->count() > 0): ?>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $order; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $orders): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <?php
                                                                            $status = 'primary';
                                                                                $order_status = $orders->status;
                                                                            switch ($order_status) {
                                                                                case 'draft':
                                                                                $status = 'light';
                                                                                $status_name = __('message.draft');
                                                                                break;
                                                                            case 'create':
                                                                                $status = 'primary';
                                                                                $status_name = __('message.create');
                                                                                break;
                                                                            case 'completed':
                                                                                $status = 'success';
                                                                                $status_name = __('message.completed');
                                                                                break;
                                                                            case 'courier_assigned':
                                                                                $status = 'warning';
                                                                                $status_name = __('message.courier_assigned');
                                                                                break;
                                                                            case 'active':
                                                                                $status = 'info';
                                                                                $status_name = __('message.active');
                                                                                break;
                                                                            case 'courier_departed':
                                                                                $status = 'info';
                                                                                $status_name = __('message.courier_departed');
                                                                                break;
                                                                            case 'courier_picked_up':
                                                                                $status = 'warning';
                                                                                $status_name = __('message.pickup');
                                                                                break;
                                                                            case 'courier_arrived':
                                                                                $status = 'warning';
                                                                                $status_name = __('message.arrived');
                                                                                break;
                                                                            case 'cancellled':
                                                                                $status = 'danger';
                                                                                $status_name = __('message.cancellled');
                                                                                break;
                                                                            case 'delayed':
                                                                                $status = 'secondary';
                                                                                $status_name = __('message.delayed');
                                                                                break;
                                                                            case 'failed':
                                                                                $status = 'danger';
                                                                                $status_name = __('message.failed');
                                                                                break;
                                                                            }
                                                                        ?>

                                                                        <tr>
                                                                            <td><a href="<?php echo e(route('order.show', $orders)); ?>"><?php echo e(optional($orders)->id); ?></a></td>
                                                                            <td>
                                                                                <?php
                                                                                    $pickup_address = $orders->pickup_point['address'];
                                                                                    echo (isset($pickup_address)) ?'<span data-toggle="tooltip" title="'.$pickup_address.'">'.stringLong($pickup_address, 'title',20).'</span>' : '-';
                                                                                ?>
                                                                            </td>
                                                                            <td>
                                                                                <?php
                                                                                    $delivery_address = $orders->delivery_point['address'];
                                                                                    echo (isset($delivery_address)) ?'<span data-toggle="tooltip" title="'.$delivery_address.'">'.stringLong($delivery_address, 'title',20).'</span>' : '-';
                                                                                ?>
                                                                            </td>
                                                                            <td><?php echo e(dateAgoFormate($orders->pickup_datetime) ?? '-'); ?></td>
                                                                            <td><?php echo e(dateAgoFormate($orders->delivery_datetime) ?? '-'); ?></td>
                                                                            <td>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(optional($orders)->status == 'completed'): ?>
                                                                                    <a href="<?php echo e(route('order-invoice', $orders->id)); ?>"><i class="fa fa-download"></i></a>
                                                                                <?php else: ?>
                                                                                N/A
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                            </td>
                                                                            <td><?php echo e(dateAgoFormate($orders->created_at) ?? '-'); ?></td>
                                                                            <td><span class="badge bg-<?php echo e($status); ?>"><?php echo e(__('message.'.$order_status)); ?></span></td>
                                                                            <td>
                                                                                <?php
                                                                                $parentOrderIds = $orders->pluck('parent_order_id')->toArray();
                                                                                ?>
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($orders->id, $parentOrderIds)): ?>
                                                                                        <i class="fa-solid fa-right-left text-primary"></i>
                                                                                    <?php else: ?>
                                                                                       <?php echo e('-'); ?>

                                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                            </td>
                                                                            <td>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($orders->deleted_at): ?>
                                                                                    <span style="color: red"><?php echo e(__('message.order_deleted')); ?></span>
                                                                                <?php elseif($orders->status === 'cancelled'): ?>
                                                                                    <span class='text-primary'><?php echo e(__('message.order_cancelled')); ?></span>
                                                                                <?php elseif($orders->status === 'draft'): ?>
                                                                                    <span class='text-primary'><?php echo e(__('message.order_draft')); ?></span>
                                                                                <?php elseif($orders->status === 'completed'): ?>
                                                                                    <span class='text-primary'><?php echo e(__('message.order_completed')); ?></span>
                                                                                <?php elseif($orders->delivery_man_id === null): ?>
                                                                                    <a href="<?php echo e(route('order-assign', ['id' => $orders->id])); ?>" class="btn btn-sm btn-outline-primary loadRemoteModel"><?php echo e(__('message.assign')); ?></a>
                                                                                <?php else: ?>
                                                                                    <a href="<?php echo e(route('order-assign', ['id' => $orders->id])); ?>" class="btn btn-sm btn-outline-primary loadRemoteModel"><?php echo e(__('message.transfer')); ?></a>
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                            </td>
                                                                            <td>
                                                                                <div class="d-flex justify-content-end align-items-center">
                                                                                    <?php echo e(html()->form('DELETE', route('order.destroy', $orders->id))->attribute('data--submit', 'order' . $orders->id)->open()); ?>

                                                                                        <a class="mr-2 text-danger" href="javascript:void(0)" data--submit="order<?php echo e($orders->id); ?>"
                                                                                            data--confirmation='true' data-title="<?php echo e(__('message.delete_form_title',['form'=> __('message.order') ])); ?>"
                                                                                            title="<?php echo e(__('message.delete_form_title',['form'=>  __('message.order') ])); ?>"
                                                                                            data-message='<?php echo e(__("message.delete_msg")); ?>'>
                                                                                            <i class="fas fa-trash-alt"></i>
                                                                                        </a>
                                                                                    <?php echo e(html()->form()->close()); ?>

                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if( auth()->user()->hasRole('admin') && $orders->status != 'draft' ): ?>
                                                                                        <a class="mr-2" href="<?php echo e(route('order.show',$orders->id)); ?>"><i class="fas fa-eye text-secondary"></i></a>
                                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                <?php else: ?>
                                                                    <tr>
                                                                        <td colspan="9"><?php echo e(__('message.no_record_found')); ?></td>
                                                                    </tr>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type == 'withdrawrequest'): ?>
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="card card-block mr-1 ml-1">
                                                    <div class="card-body p-2 mr-2">
                                                        <table id="basic-table" class="table mb-3  text-center">
                                                            <thead>
                                                                <tr>
                                                                    <th scope='col'><?php echo e(__('message.no')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.amount')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.available_balnce')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.request_at')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.action_at')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.bank_details')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.status')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.action')); ?></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($withdraw->count() > 0): ?>
                                                                    <?php
                                                                        $counter = 1;
                                                                    ?>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $withdraw; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <tr>
                                                                            <td><?php echo e($counter); ?></td>
                                                                            <td><?php echo e(getPriceFormat($value->amount) ?? 0); ?></td>
                                                                            <td>
                                                                                <?php echo e($value->status == 'requested' ? ($wallte ? getPriceFormat($wallte->total_amount) : 0) : '-'); ?>

                                                                            </td>
                                                                            <td><?php echo e(dateAgoFormate($value->created_at) ?? '-'); ?></td>
                                                                            <td><?php echo e(dateAgoFormate($value->updated_at) ?? '-'); ?></td>
                                                                            <td>
                                                                                <a class="mr-2 loadRemoteModel" href="<?php echo e(route('withdrawrequest.show',$value->user_id)); ?>"><i class="fas fa-eye text-secondary"></i></a>
                                                                            </td>
                                                                            <td>
                                                                                <?php
                                                                                    $status = 'danger';
                                                                                    $status_name = 'requested';
                                                                                    switch ($value->status) {
                                                                                        case 'requested':
                                                                                            $status = 'indigo';
                                                                                            $status_name = __('message.pending');
                                                                                            break;
                                                                                        case 'decline':
                                                                                            $status = 'danger';
                                                                                            $status_name = __('message.declined');
                                                                                            break;
                                                                                        case 'approved':
                                                                                            $status = 'success';
                                                                                            $status_name = __('message.approved');
                                                                                            break;
                                                                                    }
                                                                                ?>
                                                                                <span class="text-capitalize badge bg-<?php echo e($status); ?>"><?php echo e($status_name  ?? ''); ?> </span>
                                                                            </td>
                                                                            <td>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($value->status == 'requested'): ?>
                                                                                    <a class="mr-2" href="<?php echo e(route('approvedWithdrawRequest', ['id' => $value->id])); ?>"><i class="fas fa-check"></i></a>
                                                                                    <a class="mr-2" href="<?php echo e(route('declineWithdrawRequest', ['id' => $value->id])); ?>"><i class="fa fa-times text icon-color"></i></a>
                                                                                <?php else: ?>
                                                                                    <?php echo e('-'); ?>

                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                            </td>
                                                                        </tr>
                                                                        <?php
                                                                            $counter++;
                                                                        ?>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                <?php else: ?>
                                                                    <tr>
                                                                        <td colspan="9"><?php echo e(__('message.no_record_found')); ?></td>
                                                                    </tr>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type == 'document'): ?>
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="card card-block mr-1 ml-1">
                                                    <div class="card-body p-2 mr-2">
                                                        <table id="basic-table" class="table mb-3  text-center">
                                                            <thead>
                                                                <tr>
                                                                    <th scope='col'><?php echo e(__('message.no')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.document_name')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.document')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.status')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.created_at')); ?></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($documents->count() > 0): ?>
                                                                    <?php
                                                                        $counter = 1;
                                                                    ?>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <tr>
                                                                            <td><?php echo e($counter); ?></td>
                                                                            <td><?php echo e($value->document->name ?? ''); ?></td>
                                                                            <td>
                                                                                <a href="javascript:void(0)" class="image-popup-vertical-fit">
                                                                                    <img src="<?php echo e(getSingleMedia($value,'delivery_man_document', null)); ?>" alt="delivery_man_document" width="40" height="40">
                                                                                </a>
                                                                            </td>
                                                                            <?php
                                                                                $status_name = '';
                                                                                switch ($value->is_verified) {
                                                                                    case 1:
                                                                                        $status_name = __("message.approve");
                                                                                        break;
                                                                                    case 2:
                                                                                        $status_name = __("message.reject");
                                                                                        break;
                                                                                    case 0:
                                                                                        $status_name = __("message.pending");
                                                                                        break;
                                                                                }
                                                                            ?>
                                                                            <td><?php echo e($status_name); ?></td>
                                                                            <td><?php echo e(dateAgoFormate($value->created_at) ?? '-'); ?></td>
                                                                        </tr>
                                                                        <?php
                                                                            $counter++;
                                                                        ?>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                <?php else: ?>
                                                                    <tr>
                                                                        <td colspan="9"><?php echo e(__('message.no_record_found')); ?></td>
                                                                    </tr>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type == 'vehicle_information'): ?>
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="card card-block mr-1 ml-1">
                                                    <div class="card-body p-2 mr-2">
                                                        <table id="basic-table" class="table mb-3  text-center">
                                                            <thead>
                                                                <tr>
                                                                    <th scope='col'><?php echo e(__('message.id')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.start_date')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.end_date')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.is_active')); ?></th>
                                                                    <th scope='col'><?php echo e(__('message.vehicle_info')); ?></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $deliverymanvehicle; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <?php
                                                                        $status = 'primary';
                                                                        $status_name = '';
                                                                        switch ($value->is_active) {
                                                                            case 0:
                                                                                $status = 'warning';
                                                                                $status_name = __('message.inactive');
                                                                                break;
                                                                            case 1:
                                                                                $status = 'primary';
                                                                                $status_name = __('message.active');
                                                                                break;
                                                                        }
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo e($value->id ?? '-'); ?></td>
                                                                        <td><?php echo e(dateAgoFormate($value->start_datetime) ?? '-'); ?></td>
                                                                        <td><?php echo e(dateAgoFormate($value->end_datetime) ?? '-'); ?></td>
                                                                        <td><span class="badge bg-<?php echo e($status); ?>"><?php echo e($status_name); ?></span></td>

                                                                            <td><a href="<?php echo e(route('vehicleinfo-vehicle', $value->id)); ?>" class="btn btn-sm btn-outline-primary loadRemoteModel"><?php echo e(__('message.vehicle_info')); ?></a></td>

                                                                    </tr>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $__env->startSection('bottom_script'); ?>
        <script>
             $("#basic-table").DataTable({
                "dom": '<"row align-items-center"<"col-md-2"><"col-md-6" B><"col-md-4" f>><"table-responsive my-3" rt><"d-flex"<"flex-grow-1" l><"" i><"" p>><"clear">',
                "order": [[0, "desc"]]
            });
            $(document).ready(function() {
                $('.update-verification').click(function() {
                    var type = $(this).data('type');
                    var id = $(this).data('id');
                    var message = 'Are you sure you want to re-verify ' + type + '?';
                    Swal.fire({
                        title: message,
                        showDenyButton: true,
                        confirmButtonText: 'Yes',
                        denyButtonText: 'No'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#update-type').val(type);
                            $('#update-id').val(id);
                            $('#update-confirm').val('yes');
                            $('#update-form').submit();
                        } else if (result.isDenied) {
                            $('#update-confirm').val('no');
                        }
                    });
                });
            });
        </script>
    <?php $__env->stopSection(); ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal09258b082cb7feea5c3a304d0211a36c)): ?>
<?php $attributes = $__attributesOriginal09258b082cb7feea5c3a304d0211a36c; ?>
<?php unset($__attributesOriginal09258b082cb7feea5c3a304d0211a36c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal09258b082cb7feea5c3a304d0211a36c)): ?>
<?php $component = $__componentOriginal09258b082cb7feea5c3a304d0211a36c; ?>
<?php unset($__componentOriginal09258b082cb7feea5c3a304d0211a36c); ?>
<?php endif; ?>
<?php /**PATH C:\flutter\src\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/deliveryman/show.blade.php ENDPATH**/ ?>