<!-- resources/views/invoice.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title><?php echo e(__('message.invoice')); ?></title>
    <style>
        body {
            color: #555;
            margin: 0;
            padding: 0;
            font-family: "DejaVu Sans", sans-serif;
        }
        .invoice-container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            background-color: #ffffff`;
            font-size:13px;
        }
        .myheader {
           display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .mydetails h2 {
            margin: 0;

            font-size: 28px;
            color: #333;
        }
        .mydetails .invoice-details {
            vertical-align: text-top;
            text-align: right;

        }

        .addresspickupdetails  {
            text-align: left;
        }
        .addressdetails  {
            text-align: right;
        }
        .mydetails {
            width: 100%;
            margin-bottom: 20px;
        }
        .details, .items, .totals {
            width: 100%;
            margin-bottom: 0px;
        }
        .details td, .items td, .items th, .totals td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        .details td {
            width: 50%;
        }
        .items th {
            background-color: #f0f0f0;
        }
        .totals {
            text-align: right;
        }
        .totalsfinal {
            text-align: right;
            font-weight: bold;
            font-size: 20px;
        }
        .totals td:last-child {
            font-weight: bold;
        }
        .note {
            margin-top: 20px;
            font-size: 12px;
            color: #777;
        }
        .address {
            text-align: center;
            font-size: 12px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <table class="mydetails">
            <tr>
                <td>
                    <img src="<?php echo e(getSingleMediaSettingImage($invoice,'company_logo')); ?>" width="80px">
                    <h2> <?php echo e(optional($companyName)->value); ?>  </h2>
                    <strong><?php echo e(__('message.contact_number')); ?>:</strong> <?php echo e(optional($companynumber)->value); ?><br>
                </td>
                <td class="invoice-details">
                    <strong><?php echo e(__('message.invoice_no')); ?></strong> <?php echo e(optional($order)->id); ?><br>
                    <strong><?php echo e(__('message.invoice_date')); ?></strong> <?php echo e($today); ?><br>
                <strong><?php echo e(__('message.order_date')); ?></strong> <?php echo e(date('d/m/Y', strtotime($order->created_at))); ?>

                </td>
            </tr>
        </table>
         <table class="mydetails">
            <tr>
                <td class="addresspickupdetails">
                    <strong><?php echo e(__('message.pickup_from')); ?></strong><br>
                    <?php echo e($order->pickup_point['address']); ?>

                </td>
                <td class="addressdetails">
                    <strong><?php echo e(__('message.deliverd_to')); ?></strong><br>
                    <?php echo e($order->delivery_point['address']); ?>

                </td>
            </tr>
        </table>

        <table class="mydetails">
            <tr>
                <td class="addresspickupdetails"><strong><?php echo e(__('message.payment_via').''.':'); ?></strong> <?php echo e(ucfirst(optional($order->payment)->payment_type)); ?></td>
                <td class="addressdetails"><strong><?php echo e(__('message.payment_date').''.':'); ?></strong> <?php echo e(date('d/m/Y', strtotime($order->payment->created_at ?? null))); ?></td>
            </tr>
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th class="addresspickupdetails"><?php echo e(__('message.description')); ?> (<?php echo e(optional($order)->parcel_type); ?>)</th>
                    <th class="addressdetails"><?php echo e(__('message.price')); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->bid_type == 0): ?>
                    <tr>
                        <td><?php echo e(__('message.delivery_charges')); ?></td>
                        <td class="addressdetails"><?php echo e(getPriceFormat($order->fixed_charges)); ?></td>
                    </tr>
                    <tr>
                        <td><?php echo e(__('message.distance_charge')); ?></td>
                        <td class="addressdetails"><?php echo e(getPriceFormat($order->distance_charge)); ?></td>
                    </tr>
                    <tr>
                        <td><?php echo e(__('message.weight_charge')); ?></td>
                        <td class="addressdetails"> <?php echo e(getPriceFormat($order->weight_charge)); ?></td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!is_null($order->vehicle_charge) && $order->vehicle_charge > 0): ?>
                        <tr>
                            <td><?php echo e(__('message.vehicle_charge')); ?></td>
                            <td class="addressdetails"><?php echo e(getPriceFormat($order->vehicle_charge)); ?></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!is_null($order->insurance_charge) && $order->insurance_charge > 0): ?>
                    <tr>
                        <td><?php echo e(__('message.insurance_charge')); ?></td>
                        <td class="addressdetails"> <?php echo e(getPriceFormat($order->insurance_charge)); ?></td>
                    </tr> 
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php
                $extra_charges_values = [];
                $grand_total = 0;
                $service_class = 'd-none';
                $percentage = 0;
                $extra_charges_texts = [];
                if($order->bid_type == 0){
                    $sub_total = $order->fixed_charges + $order->distance_charge + $order->weight_charge + $order->vehicle_charge + $order->insurance_charge ;
                }else{
                    $sub_total = $order->total_amount;
                }
                if(is_array($order->extra_charges)){
                    foreach($order->extra_charges as $item){
                        if (isset($item['value_type'])) {
                            $formatted_value = ($item['value_type'] == 'percentage') ? $item['value'] . '%' : getPriceFormat($item['value']);
                            if ($item['value_type'] == 'percentage') {
                                $data_value = $sub_total * $item['value'] / 100;
                                $key = str_replace('_', ' ', ucfirst($item['key']));
                                $extra_charges_texts[] = $key . ' (' . $formatted_value . ')';
                                $extra_charges_values[] = getPriceFormat($data_value);
                            } else {
                                $key = str_replace('_', ' ', ucfirst($item['key']));
                                $extra_charges_texts[] = $key . ' (' . $formatted_value . ')';
                                $extra_charges_values[] = $formatted_value;
                            }
                        }
                    }
                    if(isset($item['value_type'])){
                        $values = [];
                        $countFixed = 0;
                        foreach ($order->extra_charges as $item) {
                            if (in_array($item['value_type'], ['percentage', 'fixed'])) {
                                if ($item['value_type'] == 'percentage') {
                                    $values[] = $sub_total * $item['value'] / 100;
                                } elseif ($item['value_type'] == 'fixed') {
                                    $values[] = $item['value'];
                                }
                            }
                        }
                        $percentage = array_sum($values);
                    }
                }
            ?>
            </tbody>
        </table>

        <table class="totals">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->extra_charges != null): ?>
                <tr>
                    <td><?php echo e(__('message.sub_total')); ?></td>
                    <td class="addressdetails"><?php echo e(getPriceFormat($sub_total)); ?></td>
                </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $extra_charges_texts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $text): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($text); ?></td>
                        <td class="addressdetails"><?php echo e($extra_charges_values[$index]); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php else: ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <tr class="totalsfinal">
                <td><?php echo e(__('message.total')); ?></td>
                <td><?php echo e(getPriceFormat($percentage + $sub_total) ?? getPriceFormat($sub_total)); ?></td>
            </tr>
        </table>
        <p class="address"><strong><?php echo e(__('message.address') . ':'); ?></strong></p>
        <p class="address"><?php echo e(optional($companyAddress)->value); ?></p>
        <p class="note"><strong> <?php echo e(__('message.notes') . ':'); ?></strong> <?php echo e(__('message.this_report_was_generated_by_a_computer_and_does_not_require_a_signature_or_company_stamp_to_be_considered_valid')); ?></p>
    </div>
</body>
</html>
<?php /**PATH C:\flutter\src\UiTMToGo_laravel_COMPLETE_20251226_172824\UiTMToGo_laravel\resources\views/order/invoice.blade.php ENDPATH**/ ?>