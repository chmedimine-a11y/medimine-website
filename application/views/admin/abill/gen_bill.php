<!DOCTYPE html>
<html>
<head>
    
    <style type="text/css">
       @media print {
            .no-print, .no-print * {
                display: none !important;
            }
        }
        
        .modal-media-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px;
            border-radius: 8px 8px 0 0;
        }
        
        .modalbtnpatient {
            background: #fff;
            color: #667eea;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .modalbtnpatient:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        .bill-summary {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .payment-row {
            background: #fff;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
            border: 1px solid #e0e0e0;
        }
        
        .remove-payment {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
        }
        
        .add-payment {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        
        .invoice-a5 {
            width: 148mm;
            min-height: 210mm;
            padding: 10mm;
            margin: 0 auto;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        .invoice-header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .invoice-details {
            margin: 15px 0;
        }
        
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        
        .invoice-table th, .invoice-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        .invoice-table th {
            background-color: #f2f2f2;
        }
        
        .invoice-footer {
            margin-top: 20px;
            border-top: 2px solid #333;
            padding-top: 10px;
        }
        
        @media print {
            .invoice-a5 {
                box-shadow: none;
            }
        }
        
        .paid-due-display {
            background: #e7f3ff;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }
        
        .paid-due-display h4 {
            margin: 5px 0;
            color: #333;
        }
        
        .discount-type-select {
            width: 100px;
            float: right;
            margin-right: 10px;
        }
        
        .additional-discount-section {
            background: #fff8e1;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            border: 1px solid #ffd54f;
        }
        
        .additional-discount-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .additional-discount-row input,
        .additional-discount-row select {
            flex: 1;
        }
        
        .transparentbg-border {
            background: transparent;
            border: 1px solid #ddd;
            padding: 5px;
            border-radius: 4px;
        }
        
        .divider {
            border-top: 2px dashed #ddd;
            margin: 20px 0;
        }

        .discount-eligible {
            background-color: #f1f8e9 !important;
        }

        .discount-ineligible {
            background-color: #ffebee !important;
        }

        .discount-eligible td {
            background-color: #f1f8e9 !important;
        }

        .discount-ineligible td {
            background-color: #ffebee !important;
        }

        .discount-eligible-badge {
            background: #4caf50;
            color: white;
            padding: 1px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            margin-left: 5px;
        }

        .discount-ineligible-badge {
            background: #f44336;
            color: white;
            padding: 1px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            margin-left: 5px;
        }

        .text-danger {
            color: #f44336;
            font-size: 11px;
            display: block;
            margin-top: 2px;
        }

        .text-danger i {
            margin-right: 3px;
        }

        .d-none {
            display: none !important;
        }
        
        /* Coupon/Token styles */
        .coupon-input-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .coupon-input-group input {
            flex: 1;
            min-width: 120px;
        }
        
        .coupon-input-group .btn {
            white-space: nowrap;
        }
        
        .coupon-applied {
            background: #d4edda !important;
            border-color: #c3e6cb !important;
        }
        
        .coupon-error {
            background: #f8d7da !important;
            border-color: #f5c6cb !important;
        }
        
        .coupon-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .coupon-badge-success {
            background: #28a745;
            color: white;
        }
        
        .coupon-badge-danger {
            background: #dc3545;
            color: white;
        }
        
        .coupon-badge-info {
            background: #17a2b8;
            color: white;
        }
        
        .coupon-status-text {
            font-size: 13px;
            margin-left: 5px;
        }
        
        .coupon-status-text.success {
            color: #28a745;
        }
        
        .coupon-status-text.error {
            color: #dc3545;
        }
        
        .coupon-status-text.info {
            color: #17a2b8;
        }
    </style>
</head>

<?php $currency_symbol = $this->customlib->getHospitalCurrencyFormat(); ?>
<div class="content-wrapper" id="billingApp">
    <section class="content">
        <div class="card">
            <div class="card-body">
                <form @submit.prevent="processAndPreview">
                    <div class="modal-header modal-media-header border-0">
                        <div class="row" style="width: 100%;">
                            <div class="col-lg-5 col-md-5 col-sm-11">
                                <div class="row">
                                    <div class="col-lg-9 col-md-7 col-sm-8 col-xs-8">
                                        <div class="p-2 select2-full-width">
                                            <select class="form-control patient-select searchable-select" 
                                                    v-model="formData.patient_id" 
                                                    @change="getPatientDetails">
                                                <option value="">Select Patient</option>
                                                <?php foreach ($patient_users as $patient_user) { ?>
                                                    <option value="<?php echo $patient_user['id']; ?>">
                                                        <?php echo $patient_user['patient_name']; ?> - <?php echo $patient_user['mobileno']; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-5 col-sm-4 col-xs-2">
                                        <div class="p-2">
                                            <?php if ($this->rbac->hasPrivilege('patient', 'can_add')) { ?>
                                               <button type="button" class="btn btn-primary btn-sm" @click="openPatientModal">
                                                    <i class="fa fa-plus"></i> Add New Patient
                                                </button>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 col-md-5 col-sm-11">
                                <div class="row pt-sm-2">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pup-scroll-area">
                        <div class="tabinsetbottom pt5">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-lg-2 col-md-3 col-sm-4">
                                        <label>Bill No 
                                            <input readonly v-model="formData.bill_no" class="transparentbg-border" type="text">
                                        </label>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-4">
                                        <label>Case ID 
                                            <input readonly v-model="formData.case_reference_id" type="text" class="transparentbg-border">
                                        </label>
                                    </div>
                                    <div class="col-lg-7 col-md-5 col-sm-4 text-right text-md-left">
                                        <label>Date 
                                            <input v-model="formData.date" type="date" class="transparentbg-border">
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="modal-body pb0">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive" >
                                                <table class="table table-striped table-bordered table-hover">
                                                    <thead>
                                                        <tr class="font13">
                                                            <th width="13%" class="d-none">Charge Category</th>
                                                            <th width="25%">Enter Charge Name</th>
                                                            <th width="8%">Qty</th>
                                                            <th width="10%">Unit Price (৳)</th>
                                                            <th width="8%">Tax (%)</th>
                                                            <th width="10%">Disc. % (%)</th>
                                                            <th width="10%">Disc. Fixed (৳)</th>
                                                            <th class="text-right" width="11%">Amount (৳)</th>
                                                            <th class="text-right" width="5%"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(item, index) in formData.bill_items" :key="index"
                                                            :class="{'discount-eligible': item.is_discount_eligible, 'discount-ineligible': !item.is_discount_eligible && item.charge_id}">
                                                            
                                                            <td class="d-none">
                                                                <select class="form-control charge-category-select"
                                                                        v-model="item.charge_category_id"
                                                                        @change="onCategoryChange(index)">
                                                                    <option value="">Select Category</option>
                                                                    <?php foreach ($charge_categories as $charge_category) { ?>
                                                                        <option value="<?php echo $charge_category['id']; ?>">
                                                                            <?php echo $charge_category['name']; ?>
                                                                        </option>
                                                                    <?php } ?>
                                                                </select>
                                                            </td>

                                                            <td>
                                                                <select class="form-control charge-select searchable-select" 
                                                                        :data-row-index="index"
                                                                        v-model="item.charge_id"
                                                                        @change="onChargeSelect(index)">
                                                                    <option value="">Search and Select Charge</option>
                                                                    <option v-for="charge in allCharges" 
                                                                            :key="charge.id" 
                                                                            :value="charge.id"
                                                                            :data-category-id="charge.charge_category_id">
                                                                        <span class="charge-with-category">
                                                                            <span class="charge-name">{{ charge.name }}</span>
                                                                            <span v-if="charge.is_discount == 1" class="discount-eligible-badge">✓ Discount</span>
                                                                            <span v-else class="discount-ineligible-badge">✗ No Discount</span>
                                                                            <br>
                                                                            <span class="charge-price">Price: {{ charge.standard_charge }} ৳</span>
                                                                            <span class="charge-source"> | Source: {{ charge.source || 'None' }}</span>
                                                                            <span v-if="charge.test_duration && charge.test_duration.trim()" class="charge-duration"> | Test duration: {{ charge.test_duration }}</span>
                                                                        </span>
                                                                    </option>
                                                                </select>
                                                            </td>
                                                            
                                                            <td>
                                                                <input type="text" 
                                                                       class="form-control" 
                                                                       v-model.number="item.qty" 
                                                                       v-number-input
                                                                       @input="calculateItemAmount(index)" 
                                                                       min="1"
                                                                       step="1">
                                                            </td>
                                                            
                                                            <td>
                                                                <input type="text" 
                                                                       class="form-control" 
                                                                       v-model.number="item.unit_price" 
                                                                       v-number-input
                                                                       @input="calculateItemAmount(index)">
                                                            </td>
                                                            
                                                            <td>
                                                                <input type="text" 
                                                                       class="form-control" 
                                                                       v-model.number="item.tax" 
                                                                       v-number-input
                                                                       @input="calculateItemAmount(index)" 
                                                                       min="0"
                                                                       step="0.01">
                                                            </td>
                                                            
                                                            <td>
                                                                <input type="text" 
                                                                       class="form-control" 
                                                                       v-model.number="item.discount_percentage" 
                                                                       v-number-input
                                                                       @input="calculateItemAmount(index)" 
                                                                       min="0" 
                                                                       max="100"
                                                                       step="0.01"
                                                                       :disabled="!item.is_discount_eligible">
                                                                <small v-if="!item.is_discount_eligible && item.charge_id" class="text-danger">
                                                                    <i class="fa fa-info-circle"></i> Discount Not Applicable
                                                                </small>
                                                            </td>

                                                            <td>
                                                                <input type="text" 
                                                                       class="form-control" 
                                                                       v-model.number="item.discount_fixed" 
                                                                       v-number-input
                                                                       @input="calculateItemAmount(index)" 
                                                                       min="0"
                                                                       step="0.01"
                                                                       :disabled="!item.is_discount_eligible">
                                                            </td>
                                                            
                                                            <td class="text-right">
                                                                <strong>{{ item.amount.toFixed(2) }}</strong>
                                                            </td>
                                                            
                                                            <td>
                                                                <button type="button" 
                                                                        class="btn btn-danger btn-sm" 
                                                                        @click="removeBillItem(index)" 
                                                                        :disabled="formData.bill_items.length === 1">
                                                                    <i class="fa fa-remove"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <button type="button" class="btn btn-info btn-sm" @click="addBillItem">
                                                    <i class="fa fa-plus"></i> Add Item
                                                </button>
                                            </div>

                                            <div class="divider mt-3 mb-3"></div>
                                            
                                            <!-- Custom Items Section -->
                                            <div class="custom-items-section">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="mb-0">
                                                        <i class="fa fa-plus-circle"></i> Custom Items 
                                                        <small class="text-muted">(Not in charge table)</small>
                                                    </h5>
                                                    <button type="button" 
                                                            class="btn btn-success btn-sm" 
                                                            @click="addCustomItem">
                                                        <i class="fa fa-plus"></i> Add Custom Item
                                                    </button>
                                                </div>
                                                
                                                <div v-if="formData.custom_items.length > 0" class="table-responsive">
                                                    <table class="table c_table table-striped table-bordered table-hover">
                                                        <thead class="bg-info">
                                                            <tr class="font13">
                                                                <th width="20%">Item Name</th>
                                                                <th width="15%">Description</th>
                                                                <th width="8%">Qty</th>
                                                                <th width="10%">Unit Price (৳)</th>
                                                                <th width="8%">Tax (%)</th>
                                                                <th width="10%">Disc. % (%)</th>
                                                                <th width="10%">Disc. Fixed (৳)</th>
                                                                <th class="text-right" width="11%">Amount (৳)</th>
                                                                <th class="text-right" width="5%"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="(item, index) in formData.custom_items" :key="'custom-' + index">
                                                                <td>
                                                                    <input type="text" 
                                                                           class="form-control" 
                                                                           v-model="item.item_name" 
                                                                           placeholder="Enter item name"
                                                                           required>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control"
                                                                            v-model="item.description"
                                                                            required>
                                                                        <option value="" disabled>Select service</option>
                                                                        <option value="Pharmacy">Pharmacy</option>
                                                                        <option value="OPD First Visit">OPD First Visit</option>
                                                                        <option value="OPD Service">OPD Service</option>
                                                                        <option value="Chamber Visit">Chamber Visit</option>
                                                                        <option value="Follow Up">Follow Up</option>
                                                                        <option value="Procedure">Procedure</option>
                                                                        <option value="Operations">Operations</option>
                                                                        <option value="Dressing">Dressing</option>
                                                                        <option value="Home Service">Home Service</option>
                                                                        <option value="OPD Nursing Service">OPD Nursing Service</option>
                                                                        <option value="Others">Others</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input type="text" 
                                                                           class="form-control" 
                                                                           v-model.number="item.qty" 
                                                                           v-number-input
                                                                           @input="calculateCustomItemAmount(index)" 
                                                                           min="1"
                                                                           step="1"
                                                                           required>
                                                                </td>
                                                                <td>
                                                                    <input type="text" 
                                                                           class="form-control" 
                                                                           v-model.number="item.unit_price" 
                                                                           v-number-input
                                                                           @input="calculateCustomItemAmount(index)" 
                                                                           min="0"
                                                                           step="0.01"
                                                                           required>
                                                                </td>
                                                                <td>
                                                                    <input type="text" 
                                                                           class="form-control" 
                                                                           v-model.number="item.tax" 
                                                                           v-number-input
                                                                           @input="calculateCustomItemAmount(index)" 
                                                                           min="0"
                                                                           max="100"
                                                                           step="0.01">
                                                                </td>
                                                                <td>
                                                                    <input type="text" 
                                                                           class="form-control" 
                                                                           v-model.number="item.discount_percentage" 
                                                                           v-number-input
                                                                           @input="calculateCustomItemAmount(index)" 
                                                                           min="0" 
                                                                           max="100"
                                                                           step="0.01">
                                                                </td>
                                                                <td>
                                                                    <input type="text" 
                                                                           class="form-control" 
                                                                           v-model.number="item.discount_fixed" 
                                                                           v-number-input
                                                                           @input="calculateCustomItemAmount(index)" 
                                                                           min="0"
                                                                           step="0.01">
                                                                </td>
                                                                <td class="text-right">
                                                                    <strong class="text-primary">{{ item.amount.toFixed(2) }}</strong>
                                                                </td>
                                                                <td>
                                                                    <button type="button" 
                                                                            class="btn btn-danger btn-sm" 
                                                                            @click="removeCustomItem(index)">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            
                                            <div class="divider mt-3 mb-3"></div>
                                            
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label>Referral From</label>
                                                        <input type="text"
                                                               class="form-control"
                                                               v-model="formData.referal_from"
                                                               list="doctorList"
                                                               placeholder="Who referred this patient?" required>
                                                        <datalist id="doctorList">
                                                            <option value="Dr. Israt Jahan Shila"></option>
                                                            <option value="Dr. Rakib Hossen"></option>
                                                            <option value="Dr. Mehedi Hasan"></option>
                                                            <option value="Dr. Rifat Bin Basir"></option>
                                                            <option value="Dr. Hamidur Rahman"></option>
                                                            <option value="Dr. Ibrahim Khalil"></option>
                                                            <option value="Dr. Tania Sultana"></option>
                                                            <option value="Dr. Farhana Tasnim"></option>
                                                            <option value="Dr. Kayes Azad"></option>
                                                            <option value="Dr. Nusrat Ara"></option>
                                                            <option value="Dr. Shampa Saha"></option>
                                                            <option value="Dr. Sharmin Nahar"></option>
                                                            <option value="Dr. Ashik Ibne Shakur"></option>
                                                            <option value="Dr. Sakib Mahmud"></option>
                                                            <option value="Dr. Md. Imanur Rahman"></option>
                                                            <option value="Dr. Md. Samiul Islam"></option>
                                                            <option value="Dr. Abdul Mubin Mia"></option>
                                                            <option value="Self"></option>
                                                        </datalist>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label>Note</label>
                                                        <textarea class="form-control" 
                                                                  v-model="formData.note" 
                                                                  rows="3"></textarea>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-sm-6">
                                                    <div class="bill-summary">
                                                        <table class="table table-sm">
                                                            <tr>
                                                                <th>Subtotal (৳)</th>
                                                                <td class="text-right">{{ subtotal.toFixed(2) }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>
                                                                    Discount
                                                                    <select class="discount-type-select" v-model="discountType">
                                                                        <option value="fixed">Fixed</option>
                                                                        <option value="percent">Percent</option>
                                                                    </select>
                                                                </th>
                                                                <td class="text-right">
                                                                    <input type="text" 
                                                                           class="form-control d-inline" 
                                                                           style="width: 100px; float: right;" 
                                                                           v-model.number="discountValue" 
                                                                           v-number-input
                                                                           @input="calculateTotals" 
                                                                           min="0"
                                                                           step="0.01">
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <th>
                                                                    Round Off
                                                                    <select class="discount-type-select" v-model="additionalDiscountType">
                                                                        <option value="fixed">Fixed (৳)</option>
                                                                        <option value="percent">Percent (%)</option>
                                                                    </select>
                                                                </th>
                                                                <td class="text-right">
                                                                    <input type="text"
                                                                           class="form-control d-inline"
                                                                           style="width: 100px; float: right;"
                                                                           v-model.number="additionalDiscountValue"
                                                                           v-number-input
                                                                           @input="calculateTotals"
                                                                           min="0"
                                                                           step="0.01">
                                                                </td>
                                                            </tr>

                                                            <!-- COUPON SECTION - Always Visible -->
                                                            <!-- COUPON SECTION - Below Round Off with vertical layout -->
<tr>
    <th>
        <span class="text-info">
            <i class="fa fa-ticket"></i> Coupon Code
        </span>
    </th>
    <td class="text-right">
        <!-- Coupon Input - Full width on right side -->
        <input type="text"
               class="form-control d-inline"
               style="width: 25%; float: right;"
               v-model="couponCode"
               placeholder="Token Number"
               :disabled="couponApplied"
               @keyup.enter="applyCoupon">
       
        <!-- Apply Button - Below the input -->
        <div style="width: 100%; text-align: right; margin-top: 5px;margin-top: px;">
            <button type="button" 
                    class="btn btn-primary btn-sm" 
                    @click="applyCoupon"
                    :disabled="couponApplied || !couponCode || isApplyingCoupon">
                <i class="fa fa-spinner fa-spin" v-if="isApplyingCoupon"></i>
                <i class="fa fa-check" v-else></i>
                {{ isApplyingCoupon ? 'Checking...' : 'Apply Coupon' }}
            </button>
            <button type="button" 
                    v-if="couponApplied"
                    class="btn btn-danger btn-sm ml-2" 
                    @click="removeCoupon">
                <i class="fa fa-times"></i> Remove
            </button>
        </div>
        
        <!-- Status Messages -->
        <div v-if="couponApplied" class="mt-1 text-left" style="width: 100%; text-align: right;">
            <span class="coupon-badge coupon-badge-success">
                <i class="fa fa-check-circle"></i> Applied
            </span>
            <strong>{{ couponCode }}</strong>
            <span class="coupon-status-text success">
                (Discount: {{ couponDiscountAmount }} ৳)
            </span>
        </div>
        
        <div v-if="couponError" class="mt-1 text-left" style="width: 100%; text-align: right;">
            <span class="coupon-badge coupon-badge-danger">
                <i class="fa fa-exclamation-circle"></i> Error
            </span>
            <span class="coupon-status-text error">
                {{ couponErrorMessage }}
            </span>
        </div>
        
        <div v-if="!couponApplied && !couponError && couponCode" class="mt-1 text-left" style="width: 100%; text-align: right;">
            <span class="coupon-badge coupon-badge-info">
                <i class="fa fa-info-circle"></i> Pending
            </span>
            <span class="coupon-status-text info">
                Click Apply to validate
            </span>
        </div>
        
        <div v-if="!couponApplied && !couponError && !couponCode" class="mt-1 text-left" style="width: 100%; text-align: right;">
            <small class="text-muted">
                <i class="fa fa-info-circle"></i> 
                Enter a coupon/token code for discount
            </small>
        </div>
    </td>
</tr>
                                                            <!-- END COUPON SECTION -->

                                                            <tr>
                                                                <th class="text-right">Item Discount</th>
                                                                <td class="text-right" id="totalDiscount"> <strong>{{ Math.max(0, subtotal - grandTotal).toFixed(2) }} ৳</strong></td>
                                                            </tr>

                                                            <tr>
                                                                <th>Tax (৳)</th>
                                                                <td class="text-right">{{ totalTax.toFixed(2) }}</td>
                                                            </tr>
                                                            <tr class="bg-light">
                                                                <th><strong>Grand Total (৳)</strong></th>
                                                                <td class="text-right"><strong>{{ grandTotal.toFixed(2) }}</strong></td>
                                                            </tr>
                                                        </table>

                                   <hr>
                                                        
                                                        <h5 class="mb-3">Payment Details</h5>
                                                        <div v-for="(payment, index) in formData.payments" :key="index" class="payment-row">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label>Primary Payment Mode</label>
                                                                        <select class="form-control" v-model="formData.payment_mode">
                                                                            <option value="Cash">Cash</option>
                                                                            <option value="Bkash">Bkash</option>
                                                                            <option value="Nagad">Nagad</option>
                                                                            <option value="Rocket">Rocket</option>
                                                                            <option value="Card">Card</option>
                                                                            <option value="Bank Transfer">Bank Transfer</option>
                                                                            <option value="Check">Check</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-5">
                                                                    <label>Amount (৳)</label>
                                                                    <input type="text" 
                                                                           class="form-control" 
                                                                           v-model.number="payment.amount" 
                                                                           v-number-input
                                                                           @input="calculatePaidDue" 
                                                                           min="0"
                                                                           step="0.01">
                                                                </div>
                                                                <div class="col-md-1">
                                                                    <label>&nbsp;</label>
                                                                    <button type="button" 
                                                                            class="btn btn-danger btn-sm d-block" 
                                                                            @click="removePayment(index)" 
                                                                            v-if="formData.payments.length > 1">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button type="button" class="add-payment" @click="addPaymentRow">
                                                            <i class="fa fa-plus"></i> Add Payment Mode
                                                        </button>
                                                        
                                                        <div class="paid-due-display mt-3">
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <h4><strong>Paid:</strong> {{ totalPaid.toFixed(2) }} ৳</h4>
                                                                </div>
                                                                <div class="col-6 text-right">
                                                                    <h4><strong>Due:</strong> {{ dueAmount.toFixed(2) }} ৳</h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer sticky-footer">
                        <div class="pull-right">
                           <button type="submit" class="btn btn-primary btn-lg" :disabled="isSubmitting">
                               <i class="fa fa-eye"></i> Preview &amp; Process
                           </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    
    <!-- ============================================= -->
    <!-- Add Patient Modal - ONLY REQUIRED FIELDS -->
    <!-- ============================================= -->
    <div class="modal fade" id="addPatientModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="modal-title"><i class="fa fa-user-plus"></i> Add New Patient</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" style="margin-top: -25px;">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                   <form @submit.prevent="savePatient">
    <!-- Row 1: Patient Name, Mobile No, Gender -->
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="form-group">
                <label>Patient Name <span style="color: red;">*</span></label>
                <input type="text" class="form-control" v-model="newPatient.patient_name" required>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="form-group">
                <label>Mobile No <span style="color: red;">*</span></label>
                <input type="text" class="form-control" v-model="newPatient.mobileno" placeholder="Enter mobile number" required>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="form-group">
                <label>Gender <span style="color: red;">*</span></label>
                <select class="form-control" v-model="newPatient.gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Row 2: Age, Month, Day, DOB, Blood Group -->
    <div class="row">
        <div class="col-md-2 mb-3">
            <div class="form-group">
                <label>Age (Years)</label>
                <input type="number" class="form-control" v-model.number="newPatient.age" min="0" placeholder="Yrs">
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="form-group">
                <label>Months</label>
                <input type="number" class="form-control" v-model.number="newPatient.month" min="0" max="11" placeholder="Mon">
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="form-group">
                <label>Days</label>
                <input type="number" class="form-control" v-model.number="newPatient.day" min="0" max="30" placeholder="Days">
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" class="form-control" v-model="newPatient.dob">
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="form-group">
                <label>Blood Group</label>
                <select class="form-control" v-model="newPatient.blood_group">
                    <option value="">Select</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Row 3: Marital Status, Guardian Name -->
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="form-group">
                <label>Marital Status</label>
                <select class="form-control" v-model="newPatient.marital_status">
                    <option value="">Select Status</option>
                    <option value="Single">Single</option>
                    <option value="Married">Married</option>
                    <option value="Widowed">Widowed</option>
                    <option value="Separated">Separated</option>
                </select>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="form-group">
                <label>Guardian Name</label>
                <input type="text" class="form-control" v-model="newPatient.guardian_name" placeholder="Enter guardian name">
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="form-group">
                <label>Guardian Mobile</label>
                <input type="text" class="form-control" v-model="newPatient.guardian_mobile" placeholder="Guardian mobile number">
            </div>
        </div>
    </div>

    <!-- Row 4: Email, Known Allergies, Note -->
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" v-model="newPatient.email" placeholder="Enter email address">
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="form-group">
                <label>Address</label>
                <textarea class="form-control" v-model="newPatient.address" rows="2" placeholder="Enter full address"></textarea>
            </div>
        </div>
<div class="row">
        <div class="col-md-4 mb-3">
            <div class="form-group">
                <label>Known Allergies</label>
                <textarea class="form-control" v-model="newPatient.known_allergies" rows="2" placeholder="Any known allergies"></textarea>
            </div>
        </div>
    </div>
        <div class="col-md-4 mb-3">
            <div class="form-group">
                <label>Note</label>
                <textarea class="form-control" v-model="newPatient.note" rows="2" placeholder="Additional notes"></textarea>
            </div>
        </div>
    </div>

  

    <!-- Row 6: Active Status Checkbox -->
    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="isActive" v-model="newPatient.is_active" checked>
                <label class="form-check-label" for="isActive">Active Patient</label>
            </div>
        </div>
    </div>

    <!-- Hidden medimine_id -->
    <input type="hidden" v-model="newPatient.medimine_id">

    <!-- Footer -->
    <div class="modal-footer mt-3">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
            <i class="fa fa-times"></i> Close
        </button>
        <button type="submit" class="btn btn-primary" :disabled="isSavingPatient">
            <i class="fa fa-save"></i> {{ isSavingPatient ? 'Saving...' : 'Save Patient' }}
        </button>
    </div>
</form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Load jQuery first if not already loaded -->
<script>
if (typeof jQuery === 'undefined') {
    document.write('<script src="https://code.jquery.com/jquery-3.6.0.min.js"><\/script>');
}
</script>

<!-- Load Select2 -->

<!--<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/jquery-ui.css">-->




<?php
$genderList = $this->customlib->getGender_Patient();
$marital_status = $this->config->item('marital_status');
?>

<div class="modal fade" id="myModalpa" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content modal-media-content mx-2">
            <div class="modal-header modal-media-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line('add_patient'); ?></h4>
            </div>
            <form id="formaddpa" accept-charset="utf-8" action="" enctype="multipart/form-data" method="post">
                <div class="scroll-area">
                    <div class="modal-body pt0 pb0">
                        <div class="ptt10">
                            <div class="row row-eq h-vh-lg-100-100-1">
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-6">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('name'); ?></label><small class="req"> *</small>
                                                <input id="name" name="name" placeholder="" type="text" class="form-control" value="<?php echo set_value('name'); ?>" />
                                                <span class="text-danger"><?php echo form_error('name'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('guardian_name') ?></label>
                                                <input type="text" name="guardian_name" placeholder="" value="" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <div class="row">
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label> <?php echo $this->lang->line('gender'); ?></label>
                                                        <select class="form-control" name="gender" id="addformgender">
                                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                                            <?php
                                                            foreach ($genderList as $key => $value) {
                                                            ?>
                                                                <option value="<?php echo $key; ?>" <?php if (set_value('gender') == $key) echo "selected"; ?>><?php echo $value; ?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="dob"><?php echo $this->lang->line('date_of_birth'); ?></label>
                                                        <input type="text" name="dob" id="birth_date" placeholder="" class="form-control date patient_dob" /><?php echo set_value('dob'); ?>
                                                    </div>
                                                </div>
                                                <div class="col-sm-5" id="calculate">
                                                    <div class="form-group">
                                                        <label><?php echo $this->lang->line('age') . ' (' . $this->lang->line('yy_mm_dd') . ')'; ?> </label><small class="req"> *</small>
                                                        <div style="clear: both;overflow: hidden;">
                                                            <input type="text" placeholder="<?php echo $this->lang->line('year'); ?>" name="age[year]" id="age_year" value="" class="form-control patient_age_year" style="width: 30%; float: left;">
                                                            <input type="text" id="age_month" placeholder="<?php echo $this->lang->line('month'); ?>" name="age[month]" value="" class="form-control patient_age_month" style="width: 36%;float: left; margin-left: 4px;">
                                                            <input type="text" id="age_day" placeholder="<?php echo $this->lang->line('day'); ?>" name="age[day]" value="" class="form-control patient_age_day" style="width: 26%;float: left; margin-left: 4px;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <div class="row">
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label><?php echo $this->lang->line('blood_group'); ?></label>
                                                        <select name="blood_group" class="form-control">
                                                            <option value=""><?php echo $this->lang->line('select') ?></option>
                                                            <?php
                                                            foreach ($bloodgroup as $key => $value) {
                                                            ?>
                                                                <option value="<?php echo $key; ?>" <?php if (set_value('blood_group') == $key) {
                                                                                                        echo "selected";
                                                                                                    }
                                                                                                    ?>><?php echo $value; ?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label for="pwd"><?php echo $this->lang->line('marital_status'); ?></label>
                                                        <select name="marital_status" class="form-control">
                                                            <option value=""><?php echo $this->lang->line('select') ?></option>
                                                            <?php foreach ($marital_status as $mkey => $mvalue) {
                                                            ?>
                                                                <option value="<?php echo $mkey; ?>" <?php if (set_value('marital_status') == $mkey) echo "selected"; ?>><?php echo $mvalue; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label for="exampleInputFile">
                                                            <?php echo $this->lang->line('patient_photo'); ?>
                                                        </label>
                                                        <div><input class="filestyle form-control" type='file' name='file' id="file" size='20' data-height="26" />
                                                        </div>
                                                        <span class="text-danger"><?php echo form_error('file'); ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="pwd"><?php echo $this->lang->line('phone'); ?></label>
                                                <input id="number" autocomplete="off" name="mobileno" type="text" placeholder="" class="form-control" value="<?php echo set_value('mobileno'); ?>" />
                                                <span class="text-danger"><?php echo form_error('mobileno'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('email'); ?></label>
                                                <input type="text" placeholder="" id="addformemail" value="<?php echo set_value('email'); ?>" name="email" class="form-control">
                                                <span class="text-danger"><?php echo form_error('email'); ?></span>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="address"><?php echo $this->lang->line('address'); ?></label>
                                                <input name="address" placeholder="" class="form-control" /><?php echo set_value('address'); ?>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="pwd"><?php echo $this->lang->line('remarks'); ?></label>
                                                <textarea name="note" id="note" class="form-control"><?php echo set_value('note'); ?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="email"><?php echo $this->lang->line('any_known_allergies'); ?></label>
                                                <textarea name="known_allergies" id="" placeholder="" class="form-control"><?php echo set_value('known_allergies'); ?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label for="tpa"><?php echo $this->lang->line("tpa"); ?></label>
                                                <select class="form-control" name='organisation_id'>
                                                        <option value=""><?php echo $this->lang->line('select') ?></option>
                                                        <?php foreach ($organisation as $orgkey => $orgvalue) {
                                                        ?>
                                                            <option value="<?php echo $orgvalue["id"]; ?>"><?php echo $orgvalue["organisation_name"] ?></option>
                                                        <?php } 
                                                        ?>
                                                    </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label for="insurance_id"><?php echo $this->lang->line("tpa_id"); ?></label>
                                                <input name="insurance_id" placeholder="" class="form-control" /><?php echo set_value('insurance_id'); ?>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label for="validity"><?php echo $this->lang->line("tpa_validity"); ?></label>
                                                <input name="validity" placeholder="" class="form-control date" /><?php echo set_value('validity'); ?>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line("national_identification_number"); ?></label>
                                                <input name="identification_number" placeholder="" class="form-control" /><?php echo set_value('identification_number'); ?>
                                            </div>
                                        </div>
                                        <div>
                                            <?php
                                            echo display_custom_fields('patient');
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="pull-right">
                        <button type="submit" id="formaddpabtn" data-loading-text="<?php echo $this->lang->line('processing'); ?>" class="btn btn-info pull-right"><i class="fa fa-check-circle"></i> <?php echo $this->lang->line('save'); ?></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="viewDetailReportModal" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog pup100" role="document">
        <div class="modal-content modal-media-content">
            <div class="modal-header modal-media-header">
                <button type="button" class="close" data-placement="bottom" data-toggle="tooltip" title="<?php echo $this->lang->line('close'); ?>" data-dismiss="modal">&times;</button>
                <div class="modalicon">
                    <div id='action_detail_report_modal'></div>
                </div>
                <h4 class="modal-title"><?php echo $this->lang->line('bill_details'); ?></h4>
            </div>
            <div class="modal-body ptt10 pb0">
                <div id="reportbilldata"></div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="viewModalBill" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content modal-media-content mx-2">
            <div class="modal-header modal-media-header">
                <button type="button" class="close" data-toggle="tooltip" title="<?php echo $this->lang->line('close'); ?>" data-dismiss="modal">&times;</button>
                <div class="modalicon"></div>
                <h4 class="modal-title"><?php echo $this->lang->line('bill ') . " " . $this->lang->line('details'); ?></h4>
            </div>
            <div class="modal-body pt0 pb0">
                <div id="reportdata"></div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="viewModal" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content modal-media-content mx-2">
            <div class="modal-header modal-media-header">
                <button type="button" class="close" data-toggle="tooltip" title="<?php echo $this->lang->line('close'); ?>" data-dismiss="modal">&times;</button>
                <div class="modalicon"></div>
                <h4 class="modal-title"><?php echo $this->lang->line('bill_details'); ?></h4>
            </div>
            <div class="modal-body pt0 pb0 min-h-3">
                <div id="pharmacy_reportdata"></div>
            </div>
        </div>
    </div>
</div>
<!-- CSS -->
<link rel="stylesheet" href="<?php echo base_url('backend/bootstrap/css/select2.min.css'); ?>">

<!-- JavaScript -->
<script src="<?php echo base_url('backend/bootstrap/js/jquery-3.6.0.min.js'); ?>"></script>
<script src="<?php echo base_url('backend/bootstrap/js/select2.min.js'); ?>"></script>
<script src="<?php echo base_url('backend/bootstrap/js/vue.js'); ?>"></script>
<script src="<?php echo base_url('backend/bootstrap/js/axios.min.js'); ?>"></script>
<script>
// Charges data from PHP
const chargesData = <?php echo json_encode($charges); ?>;
const chargeCategoriesData = <?php echo json_encode($charge_categories); ?>;
const chargeTypesData = <?php echo json_encode($charge_types); ?>;
const patientsData = <?php echo json_encode($patient_users); ?>;
const staffsData = <?php echo json_encode($staffs); ?>;
const initialBill = <?php echo isset($bill) ? json_encode($bill) : 'null'; ?>;
const initialMode = '<?php echo isset($page_mode) ? $page_mode : 'create'; ?>';
const saveBillUrl = '<?php echo base_url("admin/ABill/process_bill"); ?>';
const updateBillBaseUrl = '<?php echo base_url("admin/ABill/update_bill/"); ?>';
const printBillBaseUrl = '<?php echo base_url("admin/ABill/print/"); ?>';
const indexBillUrl = '<?php echo base_url("admin/ABill"); ?>';
const receiptPrintBaseUrl = '<?php echo base_url("admin/ABill/print_bill/"); ?>';

// Payment modes
const paymentModes = {
    'Cash': 'Cash',
    'Bkash': 'Bkash',
    'Nagad': 'Nagad',
    'Rocket': 'Rocket',
    'Check': 'Check Payment',
    'bank_transfer': 'Bank Transfer',
    'UPI': 'UPI',
    'Card': 'Card'
};

// Function to convert amount to words
function amountToWords(number) {
    const num = Math.round(number);
    if (num === 0) return 'Zero';
    
    const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
    const teens = ['Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
    const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
    
    function convertHundreds(n) {
        let result = '';
        if (n > 99) {
            result += ones[Math.floor(n / 100)] + ' Hundred ';
            n %= 100;
        }
        if (n > 19) {
            result += tens[Math.floor(n / 10)] + ' ';
            n %= 10;
        } else if (n > 9) {
            result += teens[n - 10] + ' ';
            n = 0;
        }
        if (n > 0) {
            result += ones[n] + ' ';
        }
        return result.trim();
    }
    
    let result = '';
    let n = num;
    
    if (n >= 10000000) {
        result += convertHundreds(Math.floor(n / 10000000)) + ' Crore ';
        n %= 10000000;
    }
    
    if (n >= 100000) {
        result += convertHundreds(Math.floor(n / 100000)) + ' Lakh ';
        n %= 100000;
    }
    
    if (n >= 1000) {
        result += convertHundreds(Math.floor(n / 1000)) + ' Thousand ';
        n %= 1000;
    }
    
    result += convertHundreds(n);
    
    return result.trim() + ' Only';
}

// Wait for DOM to be ready
jQuery(document).ready(function($) {

new Vue({
    el: '#billingApp',
    directives: {
        numberInput: {
            bind(el, binding, vnode) {
                el.dataset.lastValue = el.value || '0';
                
                el.addEventListener('click', function() {
                    this.select();
                });
                
                el.addEventListener('focus', function() {
                    this.select();
                });
                
                el.addEventListener('keyup', function(e) {
                    if (e.key === 'ArrowUp' || e.key === 'ArrowDown' || e.key === 'Enter') {
                        return;
                    }
                    
                    let value = this.value;
                    let filtered = value.replace(/[^\d.]/g, '');
                    
                    const parts = filtered.split('.');
                    if (parts.length > 2) {
                        filtered = parts[0] + '.' + parts.slice(1).join('');
                    }
                    
                    if (value !== filtered) {
                        this.value = filtered;
                        const event = new Event('input', { bubbles: true });
                        this.dispatchEvent(event);
                    }
                    
                    el.dataset.lastValue = filtered;
                });
                
                el.addEventListener('keydown', function(e) {
                    if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        let currentValue = parseFloat(this.value) || 0;
                        let step = parseFloat(this.step) || 1;
                        let newValue = currentValue + step;
                        
                        const max = parseFloat(this.max);
                        if (!isNaN(max) && newValue > max) {
                            newValue = max;
                        }
                        
                        this.value = newValue.toString();
                        const event = new Event('input', { bubbles: true });
                        this.dispatchEvent(event);
                        
                        setTimeout(() => this.select(), 0);
                    } else if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        let currentValue = parseFloat(this.value) || 0;
                        let step = parseFloat(this.step) || 1;
                        let newValue = currentValue - step;
                        
                        const min = parseFloat(this.min);
                        if (!isNaN(min) && newValue < min) {
                            newValue = min;
                        }
                        
                        this.value = newValue.toString();
                        const event = new Event('input', { bubbles: true });
                        this.dispatchEvent(event);
                        
                        setTimeout(() => this.select(), 0);
                    } else if (e.key === 'Enter') {
                        e.preventDefault();
                        const form = this.closest('form') || document;
                        const inputs = Array.from(form.querySelectorAll('input:not([readonly]):not([disabled]), select:not([disabled]), textarea:not([disabled])'));
                        const currentIndex = inputs.indexOf(this);
                        
                        if (currentIndex > -1 && currentIndex < inputs.length - 1) {
                            const nextInput = inputs[currentIndex + 1];
                            nextInput.focus();
                            
                            if (nextInput.select) {
                                nextInput.select();
                            }
                        }
                    }
                });
                
                el.addEventListener('blur', function() {
                    let value = this.value.trim();
                    
                    if (value === '' || value === '.') {
                        this.value = '0';
                        const event = new Event('input', { bubbles: true });
                        this.dispatchEvent(event);
                        return;
                    }
                    
                    if (value.startsWith('.')) {
                        this.value = '0' + value;
                        const event = new Event('input', { bubbles: true });
                        this.dispatchEvent(event);
                    }
                    
                    if (value.endsWith('.')) {
                        this.value = value.slice(0, -1);
                        const event = new Event('input', { bubbles: true });
                        this.dispatchEvent(event);
                    }
                });
            }
        }
    },
    data: {
        mode: initialMode,
        formData: {
            id: null,
            patient_id: '',
            bill_no: 'Loading...',
            case_reference_id: 'Loading...',
            date: new Date().toISOString().split('T')[0],
            prescription_no: '',
            is_tpa: false,
            referal_from: '',
            referral_doctor: '',
            consultant_doctor: '',
            doctor_name: '',
            note: '',
            bill_items: [
                {
                    charge_type_id: '',
                    charge_category_id: '',
                    charge_id: '',
                    qty: 1,
                    unit_price: 0,
                    tax: 0,
                    discount_fixed: 0,
                    discount_percentage: 0,
                    amount: 0,
                    is_discount_eligible: false
                }
            ],
            payments: [
                {
                    mode: 'Cash',
                    amount: 0
                }
            ],
            custom_items: [],
            round_off: 0,
            additional_discount: 0,
            additional_discount_type: 'fixed',
            payment_mode: 'Cash'
        },
        newPatient: {
            patient_name: '',
            guardian_name: '',
            gender: '',
            marital_status: '',
            blood_group: '',
            age: 0,
            month: 0,
            day: 0,
            dob: '',
            mobileno: '',
            guardian_mobile: '',
            email: '',
            address: '',
            known_allergies: '',
            note: '',
            is_active: true,
            medimine_id: ''
        },
        charges: chargesData.map(charge => ({
            ...charge,
            is_discount_eligible: charge.is_discount == 1
        })),
        chargeCategories: chargeCategoriesData,
        chargeTypes: chargeTypesData,
        patients: patientsData,
        staffs: staffsData,
        discountType: 'fixed',
        discountValue: 0,
        additionalDiscountType: 'fixed',
        additionalDiscountValue: 0,
        isSubmitting: false,
        isPopulating: false,
        isSavingPatient: false,
        paymentModes: paymentModes,
        // Coupon related data
        couponCode: '',
        couponApplied: false,
        couponError: false,
        couponErrorMessage: '',
        couponDiscountAmount: 0,
        couponTokenId: null,
        isApplyingCoupon: false
    },
    computed: {
        allCharges() {
            return this.charges.map(charge => ({
                ...charge,
                category_name: this.getCategoryName(charge.charge_category_id)
            }));
        },
        subtotal() {
            const billItemsTotal = this.formData.bill_items.reduce((sum, item) => sum + item.amount, 0);
            const customItemsTotal = this.formData.custom_items.reduce((sum, item) => sum + item.amount, 0);
            return billItemsTotal + customItemsTotal;
        },
        eligibleSubtotal() {
            let total = 0;
            this.formData.bill_items.forEach(item => {
                if (item.is_discount_eligible) {
                    total += item.amount;
                }
            });
            this.formData.custom_items.forEach(item => {
                total += item.amount;
            });
            return total;
        },
        itemDiscountTotal() {
            let totalDiscount = 0;
            
            this.formData.bill_items.forEach(item => {
                if (item.is_discount_eligible) {
                    const baseAmount = item.qty * item.unit_price;
                    const fixedDiscount = parseFloat(item.discount_fixed) || 0;
                    const percentageDiscount = (baseAmount * (parseFloat(item.discount_percentage) || 0)) / 100;
                    totalDiscount += fixedDiscount + percentageDiscount;
                }
            });
            
            this.formData.custom_items.forEach(item => {
                const baseAmount = item.qty * item.unit_price;
                const fixedDiscount = parseFloat(item.discount_fixed) || 0;
                const percentageDiscount = (baseAmount * (parseFloat(item.discount_percentage) || 0)) / 100;
                totalDiscount += fixedDiscount + percentageDiscount;
            });
            
            return totalDiscount;
        },
        discountAmount() {
            if (this.discountValue <= 0) {
                return 0;
            }
            
            if (this.discountType === 'percent') {
                return (this.eligibleSubtotal * this.discountValue) / 100;
            }
            return this.discountValue;
        },
        additionalDiscountAmount() {
            if (this.additionalDiscountValue <= 0) {
                return 0;
            }
            
            if (this.additionalDiscountType === 'percent') {
                return (this.eligibleSubtotal * this.additionalDiscountValue) / 100;
            }
            return this.additionalDiscountValue;
        },
        // Coupon discount amount (applied after regular discount)
        couponDiscountAmountComputed() {
            return this.couponApplied ? this.couponDiscountAmount : 0;
        },
        totalTax() {
            let totalTax = 0;
            
            this.formData.bill_items.forEach(item => {
                const baseAmount = item.qty * item.unit_price;
                let discountAmount = 0;
                
                if (item.is_discount_eligible) {
                    discountAmount = (parseFloat(item.discount_fixed) || 0) + (baseAmount * (parseFloat(item.discount_percentage) || 0) / 100);
                }
                
                const afterDiscount = baseAmount - discountAmount;
                const taxAmount = (afterDiscount * (parseFloat(item.tax) || 0)) / 100;
                totalTax += taxAmount;
            });
            
            this.formData.custom_items.forEach(item => {
                const baseAmount = item.qty * item.unit_price;
                const discountAmount = (parseFloat(item.discount_fixed) || 0) + (baseAmount * (parseFloat(item.discount_percentage) || 0) / 100);
                const afterDiscount = baseAmount - discountAmount;
                const taxAmount = (afterDiscount * (parseFloat(item.tax) || 0)) / 100;
                totalTax += taxAmount;
            });
            
            return totalTax;
        },
        grandTotal() {
            // Apply coupon discount after all other discounts
            return this.subtotal - this.itemDiscountTotal - this.discountAmount - this.additionalDiscountAmount - this.couponDiscountAmountComputed + this.totalTax + parseFloat(this.formData.round_off || 0);
        },
        totalPaid() {
            return this.formData.payments.reduce((sum, payment) => sum + (parseFloat(payment.amount) || 0), 0);
        },
        dueAmount() {
            return Math.max(0, this.grandTotal - this.totalPaid);
        },
        selectedPatient() {
            return this.patients.find(p => p.id == this.formData.patient_id) || {};
        },
        selectedStaff() {
            return this.staffs.find(s => s.id == this.formData.consultant_doctor) || {};
        },
        amountInWords() {
            return amountToWords(this.grandTotal);
        },
        validationErrors() {
            const errors = [];
            
            if (!this.formData.patient_id) {
                errors.push('Please select a patient');
            }
            
            if (!this.formData.payment_mode) {
                errors.push('Please select a primary payment method');
            }
            
            const hasBillItems = this.formData.bill_items.length > 0 && this.formData.bill_items[0].charge_id;
            const hasCustomItems = this.formData.custom_items.length > 0 && this.formData.custom_items[0].item_name;
            
            if (!hasBillItems && !hasCustomItems) {
                errors.push('Please add at least one bill item or custom item');
            }
            
            return errors;
        },
        isValidForm() {
            return this.validationErrors.length === 0;
        }
    },
    mounted() {
        const vm = this;
        
        if (initialBill) {
            this.populateFromBill(initialBill);
        } else {
            this.generateBillNumber();
        }

        setTimeout(() => {
            vm.initSelect2();
            if (vm.mode === 'edit') {
                vm.syncSelectValues();
            }
        }, 300);
    },
    methods: {
        getCategoryName(categoryId) {
            const category = this.chargeCategories.find(c => c.id == categoryId);
            return category ? category.name : 'N/A';
        },
        
        async generateBillNumber() {
            if (this.mode === 'edit') {
                return;
            }
            try {
                const response = await axios.get('<?php echo base_url("admin/ABill/generate_bill_no"); ?>');
                
                if (response.data.status === 'success') {
                    this.formData.bill_no = response.data.bill_no;
                    this.formData.case_reference_id = response.data.case_reference_id;
                } else {
                    this.formData.bill_no = '';
                    this.formData.case_reference_id = '';
                }
            } catch (error) {
                this.formData.bill_no = '';
                this.formData.case_reference_id = '';
            }
        },
        
        populateFromBill(bill) {
            this.mode = 'edit';
            this.isPopulating = true;

            const items = (bill.bill_items || []).map(item => {
                const charge = this.charges.find(c => c.id == item.charge_id);
                const is_discount_eligible = charge ? charge.is_discount == 1 : false;
                
                return {
                    charge_type_id: item.charge_type_id ? String(item.charge_type_id) : '',
                    charge_category_id: item.charge_category_id ? String(item.charge_category_id) : '',
                    charge_id: item.charge_id ? String(item.charge_id) : '',
                    qty: parseFloat(item.qty || 0),
                    unit_price: parseFloat(item.unit_price || 0),
                    tax: parseFloat(item.tax || 0),
                    discount_fixed: parseFloat(item.discount_fixed || 0),
                    discount_percentage: parseFloat(item.discount_percentage || 0),
                    amount: parseFloat(item.amount || 0),
                    is_discount_eligible: is_discount_eligible
                };
            });

            this.formData = Object.assign({}, this.formData, {
                id: bill.id,
                patient_id: bill.patient_id ? String(bill.patient_id) : '',
                bill_no: bill.bill_no,
                case_reference_id: bill.case_reference_id || '',
                date: bill.date || new Date().toISOString().split('T')[0],
                prescription_no: bill.prescription_no || '',
                is_tpa: bill.is_tpa == 1,
                referal_from: bill.referal_from || '',
                referral_doctor: bill.referral_doctor || '',
                consultant_doctor: bill.consultant_doctor ? String(bill.consultant_doctor) : '',
                doctor_name: bill.doctor_name || '',
                note: bill.note || '',
                round_off: parseFloat(bill.round_off || 0),
                additional_discount: parseFloat(bill.additional_discount || 0),
                additional_discount_type: bill.additional_discount_type || 'fixed',
                payment_mode: bill.payment_mode || 'Cash',
                bill_items: items.length ? items : [{
                    charge_type_id: '',
                    charge_category_id: '',
                    charge_id: '',
                    qty: 1,
                    unit_price: 0,
                    tax: 0,
                    discount_fixed: 0,
                    discount_percentage: 0,
                    amount: 0,
                    is_discount_eligible: false
                }],
                custom_items: (bill.custom_items || []).map(item => ({
                    item_name: item.item_name,
                    description: item.description || '',
                    qty: parseFloat(item.qty || 0),
                    unit_price: parseFloat(item.unit_price || 0),
                    tax: parseFloat(item.tax || 0),
                    discount_fixed: parseFloat(item.discount_fixed || 0),
                    discount_percentage: parseFloat(item.discount_percentage || 0),
                    amount: parseFloat(item.amount || 0)
                })),
                payments: (bill.payments || []).map(payment => ({
                    mode: payment.payment_mode || 'Cash',
                    amount: parseFloat(payment.amount || 0),
                    payment_date: payment.payment_date || ''
                }))
            });

            if (!this.formData.payments.length) {
                this.formData.payments = [{
                    mode: this.formData.payment_mode || 'Cash',
                    amount: parseFloat(bill.paid_amount || 0),
                    payment_date: bill.date || ''
                }];
            }

            this.discountType = bill.discount_type || 'fixed';
            this.discountValue = parseFloat(bill.discount_value || 0);
            this.additionalDiscountType = bill.additional_discount_type || 'fixed';
            this.additionalDiscountValue = parseFloat(bill.additional_discount || 0);
            
            // Load coupon data if exists
            if (bill.coupon_code) {
                this.couponCode = bill.coupon_code;
                this.couponApplied = true;
                this.couponDiscountAmount = parseFloat(bill.coupon_discount || 0);
                this.couponTokenId = bill.coupon_token_id || null;
            }
            
            this.isPopulating = false;
        },
        
        syncSelectValues() {
            const vm = this;

            this.isPopulating = true;

            if (this.formData.patient_id) {
                $('.patient-select').val(this.formData.patient_id).trigger('change.select2');
            }

            if (this.formData.consultant_doctor) {
                $('.staff-select').val(this.formData.consultant_doctor).trigger('change.select2');
            }

            this.formData.bill_items.forEach(function(item, index) {
                const $row = $('tbody tr').eq(index);
                const $categorySelect = $row.find('.charge-category-select');
                if ($categorySelect.length) {
                    $categorySelect.val(item.charge_category_id).trigger('change.select2');
                }
                
                const $chargeSelect = $row.find('.charge-select');
                if ($chargeSelect.length && item.charge_id) {
                    $chargeSelect.val(item.charge_id).trigger('change.select2');
                }
            });

            this.isPopulating = false;
        },
        
        initSelect2() {
            const vm = this;
            
            if (typeof jQuery === 'undefined' || typeof jQuery.fn.select2 === 'undefined') {
                setTimeout(() => {
                    vm.initSelect2();
                }, 500);
                return;
            }
            
            try {
                if ($('.patient-select').length > 0) {
                    $('.patient-select').select2({
                        width: '100%',
                        placeholder: 'Search and select patient',
                        allowClear: true,
                        minimumInputLength: 1,
                        escapeMarkup: function (markup) { return markup; },
                        templateResult: function (data) {
                            if (!data.id) { return data.text; }
                            return $('<span>' + data.text + '</span>');
                        }
                    }).on('change', function() {
                        vm.formData.patient_id = $(this).val();
                        vm.getPatientDetails();
                    });
                }
                
                if ($('.staff-select').length > 0) {
                    $('.staff-select').select2({
                        width: '100%',
                        placeholder: 'Search and select staff',
                        allowClear: true,
                        minimumInputLength: 1
                    }).on('change', function() {
                        vm.formData.consultant_doctor = $(this).val();
                    });
                }
                
                $('.charge-category-select').each(function() {
                    const $select = $(this);
                    const rowIndex = parseInt($select.attr('data-row-index'));
                    
                    if (!$select.hasClass('select2-hidden-accessible')) {
                        $select.select2({
                            width: '100%',
                            placeholder: 'Select or search category',
                            allowClear: true,
                            minimumInputLength: 1
                        }).on('change', function() {
                            const categoryId = $(this).val();
                            vm.formData.bill_items[rowIndex].charge_category_id = categoryId;
                        });
                    }
                });
                
                $('.charge-select').each(function() {
                    const $select = $(this);
                    const rowIndex = parseInt($select.attr('data-row-index'));
                    
                    if (!$select.hasClass('select2-hidden-accessible')) {
                        $select.select2({
                            width: '100%',
                            placeholder: 'Search and select charge',
                            allowClear: true,
                            minimumInputLength: 1,
                            escapeMarkup: function (markup) { return markup; },
                            templateResult: function (data) {
                                if (!data.id) { return data.text; }
                                
                                const charge = vm.charges.find(c => c.id == data.id);
                                if (charge) {
                                    const category = vm.getCategoryName(charge.charge_category_id);
                                    const discountBadge = charge.is_discount == 1 
                                        ? '<span class="discount-eligible-badge">✓ Discount</span>' 
                                        : '<span class="discount-ineligible-badge">✗ No Discount</span>';
                                    return $(
                                        '<div class="charge-with-category">' +
                                        '<span class="charge-name">' + charge.name + '</span> ' +
                                        '<span class="charge-price">Price: ' + charge.standard_charge + ' ৳</span>' +
                                        discountBadge +
                                        '<br>' +
                                        '<span class="charge-source">Source: ' + (charge.source || 'None') + '</span>' +
                                        (charge.test_duration && charge.test_duration.trim() ? '<span class="charge-duration"> | Test duration: ' + charge.test_duration + '</span>' : '') +
                                        '</div>'
                                    );
                                }
                                return data.text;
                            },
                            templateSelection: function (data) {
                                if (!data.id) { return data.text; }
                                
                                const charge = vm.charges.find(c => c.id == data.id);
                                if (charge) {
                                    return charge.name + ' - ' + charge.standard_charge + ' ৳ | Source: ' + (charge.source || 'None') +
                                        (charge.test_duration && charge.test_duration.trim() ? ' | Test duration: ' + charge.test_duration : '');
                                }
                                return data.text;
                            }
                        }).on('change', function() {
                            const chargeId = $(this).val();
                            vm.formData.bill_items[rowIndex].charge_id = chargeId;
                            vm.onChargeSelect(rowIndex);
                        });
                    }
                });
                
                $('.payment-mode-select').each(function() {
                    if (!$(this).hasClass('select2-hidden-accessible')) {
                        $(this).select2({
                            width: '100%',
                            placeholder: 'Select payment mode',
                            allowClear: true
                        });
                    }
                });
            } catch (error) {
                console.error('Error initializing Select2:', error);
            }
        },
        
        onChargeSelect(index) {
            const item = this.formData.bill_items[index];
            const charge = this.charges.find(c => c.id == item.charge_id);
            
            if (charge) {
                item.charge_category_id = charge.charge_category_id;
                item.unit_price = parseFloat(charge.standard_charge) || 0;
                item.is_discount_eligible = charge.is_discount == 1;
                
                if (!item.is_discount_eligible) {
                    item.discount_fixed = 0;
                    item.discount_percentage = 0;
                }
                
                this.$nextTick(() => {
                    const $categorySelect = $('tbody tr').eq(index).find('.charge-category-select');
                    if ($categorySelect.length && $categorySelect.hasClass('select2-hidden-accessible')) {
                        $categorySelect.val(charge.charge_category_id).trigger('change');
                    }
                });
                
                this.calculateItemAmount(index);
            }
        },
        
        onCategoryChange(index) {
            // Handle category change if needed
        },
        
        calculateItemAmount(index) {
            const item = this.formData.bill_items[index];
            const baseAmount = item.qty * item.unit_price;
            
            let discountAmount = 0;
            
            if (item.is_discount_eligible) {
                discountAmount = parseFloat(item.discount_fixed) || 0;
                if (item.discount_percentage > 0) {
                    discountAmount += (baseAmount * parseFloat(item.discount_percentage)) / 100;
                }
            } else {
                item.discount_fixed = 0;
                item.discount_percentage = 0;
            }
            
            const afterDiscount = baseAmount - discountAmount;
            const taxAmount = (afterDiscount * parseFloat(item.tax)) / 100;
            
            item.amount = afterDiscount + taxAmount;
            
            this.calculateTotals();
        },
        
        calculateTotals() {
            this.formData.additional_discount = this.additionalDiscountAmount;
            this.$forceUpdate();
        },
        
        calculatePaidDue() {
            this.$forceUpdate();
        },
        
        addBillItem() {
            const vm = this;
            const newIndex = this.formData.bill_items.length;
            
            this.formData.bill_items.push({
                charge_type_id: '',
                charge_category_id: '',
                charge_id: '',
                qty: 1,
                unit_price: 0,
                tax: 0,
                discount_fixed: 0,
                discount_percentage: 0,
                amount: 0,
                is_discount_eligible: false
            });
            
            this.$nextTick(() => {
                if (typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
                    const $newRow = $('tbody tr').eq(newIndex);
                    
                    // Initialize category select
                    const $categorySelect = $newRow.find('.charge-category-select');
                    if ($categorySelect.length > 0 && !$categorySelect.hasClass('select2-hidden-accessible')) {
                        $categorySelect.select2({
                            width: '100%',
                            placeholder: 'Select or search category',
                            allowClear: true,
                            minimumInputLength: 1
                        }).on('change', function() {
                            const categoryId = $(this).val();
                            vm.formData.bill_items[newIndex].charge_category_id = categoryId;
                        });
                    }
                    
                    // Initialize charge select
                    const $chargeSelect = $newRow.find('.charge-select');
                    if ($chargeSelect.length > 0 && !$chargeSelect.hasClass('select2-hidden-accessible')) {
                        $chargeSelect.select2({
                            width: '100%',
                            placeholder: 'Search and select charge',
                            allowClear: true,
                            minimumInputLength: 1,
                            escapeMarkup: function (markup) { return markup; },
                            templateResult: function (data) {
                                if (!data.id) { return data.text; }
                                
                                const charge = vm.charges.find(c => c.id == data.id);
                                if (charge) {
                                    const discountBadge = charge.is_discount == 1 
                                        ? '<span class="discount-eligible-badge">✓ Discount</span>' 
                                        : '<span class="discount-ineligible-badge">✗ No Discount</span>';
                                    return $(
                                        '<div class="charge-with-category">' +
                                        '<span class="charge-name">' + charge.name + '</span> ' +
                                        '<span class="charge-price">Price: ' + charge.standard_charge + ' ৳</span>' +
                                        discountBadge +
                                        '<br>' +
                                        '<span class="charge-source">Source: ' + (charge.source || 'None') + '</span>' +
                                        (charge.test_duration && charge.test_duration.trim() ? '<span class="charge-duration"> | Test duration: ' + charge.test_duration + '</span>' : '') +
                                        '</div>'
                                    );
                                }
                                return data.text;
                            },
                            templateSelection: function (data) {
                                if (!data.id) { return data.text; }
                                
                                const charge = vm.charges.find(c => c.id == data.id);
                                if (charge) {
                                    return charge.name + ' - ' + charge.standard_charge + ' ৳ | Source: ' + (charge.source || 'None') +
                                        (charge.test_duration && charge.test_duration.trim() ? ' | Test duration: ' + charge.test_duration : '');
                                }
                                return data.text;
                            }
                        }).on('change', function() {
                            const chargeId = $(this).val();
                            vm.formData.bill_items[newIndex].charge_id = chargeId;
                            vm.onChargeSelect(newIndex);
                        });
                        
                        // Auto-focus on the charge search field
                        setTimeout(() => {
                            $chargeSelect.select2('open');
                            const searchInput = $chargeSelect.next('.select2-container').find('.select2-search__field');
                            if (searchInput.length > 0) {
                                searchInput.focus();
                            }
                        }, 300);
                    }
                }
            });
        },
        
        removeBillItem(index) {
            if (this.formData.bill_items.length > 1) {
                this.formData.bill_items.splice(index, 1);
                this.calculateTotals();
            }
        },
        
        addCustomItem() {
            this.formData.custom_items.push({
                item_name: '',
                description: '',
                qty: 1,
                unit_price: 0,
                tax: 0,
                discount_fixed: 0,
                discount_percentage: 0,
                amount: 0
            });
        },
        
        removeCustomItem(index) {
            this.formData.custom_items.splice(index, 1);
            this.calculateTotals();
        },
        
        calculateCustomItemAmount(index) {
            const item = this.formData.custom_items[index];
            const baseAmount = item.qty * item.unit_price;
            
            let discountAmount = parseFloat(item.discount_fixed) || 0;
            if (item.discount_percentage > 0) {
                discountAmount += (baseAmount * parseFloat(item.discount_percentage)) / 100;
            }
            
            const afterDiscount = baseAmount - discountAmount;
            const taxAmount = (afterDiscount * parseFloat(item.tax)) / 100;
            
            item.amount = afterDiscount + taxAmount;
            
            this.calculateTotals();
        },
        
        addPaymentRow() {
            this.formData.payments.push({
                mode: '',
                amount: 0
            });
            
            this.$nextTick(() => {
                if (typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
                    $('.payment-mode-select').each(function() {
                        if (!$(this).hasClass('select2-hidden-accessible')) {
                            $(this).select2({
                                width: '100%',
                                placeholder: 'Select payment mode',
                                allowClear: true
                            });
                        }
                    });
                }
            });
        },
        
        removePayment(index) {
            if (this.formData.payments.length > 1) {
                this.formData.payments.splice(index, 1);
                this.calculatePaidDue();
            }
        },
        
        updatePaymentMode() {
            if (this.formData.payments.length > 0 && this.formData.payments[0].mode && !this.formData.payment_mode) {
                this.formData.payment_mode = this.formData.payments[0].mode;
            }
        },
        
        async openPatientModal() {
            // Fetch the next medimine_id when modal opens
            try {
                const response = await axios.get('<?php echo base_url("admin/ABill/getNextMedimineId"); ?>');
                if (response.data.status === 'success') {
                    this.newPatient.medimine_id = response.data.next_medimine_id;
                } else {
                    this.newPatient.medimine_id = '10000';
                }
            } catch (error) {
                console.warn('Could not fetch medimine_id:', error);
                this.newPatient.medimine_id = '10000';
            }
            
            // Show the modal
            $('#addPatientModal').modal('show');
        },
        
        async savePatient() {
            if (this.isSavingPatient) {
                return;
            }

            // Validate required fields
            if (!this.newPatient.patient_name || !this.newPatient.mobileno) {
                alert('Patient Name and Mobile Number are required.');
                return;
            }

            this.isSavingPatient = true;

            try {
                // Prepare data - ALL REQUIRED FIELDS
                const patientData = {
                    patient_name: this.newPatient.patient_name,
                    guardian_name: this.newPatient.guardian_name || '',
                    gender: this.newPatient.gender || '',
                    marital_status: this.newPatient.marital_status || '',
                    blood_group: this.newPatient.blood_group || '',
                    age: parseInt(this.newPatient.age) || 0,
                    month: parseInt(this.newPatient.month) || 0,
                    day: parseInt(this.newPatient.day) || 0,
                    dob: this.newPatient.dob || '',
                    mobileno: this.newPatient.mobileno,
                    guardian_mobile: this.newPatient.guardian_mobile || '',
                    email: this.newPatient.email || '',
                    address: this.newPatient.address || '',
                    known_allergies: this.newPatient.known_allergies || '',
                    note: this.newPatient.note || '',
                    is_active: this.newPatient.is_active ? 'yes' : 'no',
                    medimine_id: this.newPatient.medimine_id || ''
                };
                
                console.log('Sending patient data:', patientData);
                
                const response = await axios.post('<?php echo base_url("admin/ABill/add_patient"); ?>', patientData);
                
                if (response.data.status === 'success') {
                    const patient = response.data.patient;
                    
                    alert('Patient added successfully!');
                    
                    // Add the new patient to the list
                    this.patients.push({
                        id: patient.id,
                        patient_name: patient.patient_name,
                        mobileno: patient.mobileno,
                        patient_unique_id: patient.patient_unique_id || '',
                        medimine_id: patient.medimine_id || '',
                        age: patient.age || 0,
                        month: patient.month || 0,
                        day: patient.day || 0,
                        gender: patient.gender || '',
                        blood_group: patient.blood_group || '',
                        address: patient.address || '',
                        email: patient.email || '',
                        guardian_name: patient.guardian_name || '',
                        marital_status: patient.marital_status || '',
                        dob: patient.dob || '',
                        known_allergies: patient.known_allergies || '',
                        note: patient.note || ''
                    });
                    
                    // AUTO-SELECT the newly created patient
                    this.formData.patient_id = patient.id;
                    
                    // Reset form
                    this.resetPatientForm();
                    
                    // Close modal
                    $('#addPatientModal').modal('hide');
                    
                    // Refresh select2 with the new patient selected
                    this.$nextTick(() => {
                        this.refreshPatientSelect();
                    });


                    
                    // Fetch patient details
                    this.getPatientDetails();
                    
                } else {
                    alert('Error: ' + (response.data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error saving patient:', error);
                let errorMessage = 'Please try again.';
                if (error.response) {
                    errorMessage = error.response.data?.message || error.response.data || 'Server error occurred.';
                } else if (error.request) {
                    errorMessage = 'No response from server. Please check your connection.';
                } else {
                    errorMessage = error.message || 'An error occurred.';
                }
                alert('Error saving patient: ' + errorMessage);
            } finally {
                this.isSavingPatient = false;
            }
        },
        
        resetPatientForm() {
            this.newPatient = {
                patient_name: '',
                guardian_name: '',
                gender: '',
                marital_status: '',
                blood_group: '',
                age: 0,
                month: 0,
                day: 0,
                dob: '',
                mobileno: '',
                guardian_mobile: '',
                email: '',
                address: '',
                known_allergies: '',
                note: '',
                is_active: true,
                medimine_id: ''
            };
        },
        
        refreshPatientSelect() {
            if (typeof jQuery === 'undefined' || typeof jQuery.fn.select2 === 'undefined') {
                return;
            }

            try {
                const $select = $('.patient-select');
                
                if ($select.hasClass('select2-hidden-accessible')) {
                    $select.select2('destroy');
                }

                // Sort patients by created_at (or id) before populating
                // This ensures the latest appears first in dropdown
                const sortedPatients = [...this.patients].sort((a, b) => {
                    if (a.created_at && b.created_at) {
                        return new Date(b.created_at) - new Date(a.created_at);
                    }
                    return (b.id || 0) - (a.id || 0);
                });

                // Rebuild options with sorted list
                let options = '<option value="">Select Patient</option>';
                sortedPatients.forEach(p => {
                    options += `<option value="${p.id}">${p.patient_name} - ${p.mobileno}</option>`;
                });
                $select.html(options);

                $select.select2({
                    width: '100%',
                    placeholder: 'Search and select patient',
                    allowClear: true,
                    minimumInputLength: 1,
                    dropdownAutoWidth: true
                });

                // Set the value to the latest patient (first in sorted list)
                if (this.formData.patient_id) {
                    $select.val(this.formData.patient_id).trigger('change');
                } else if (sortedPatients.length > 0) {
                    // Auto-select the latest patient if none selected
                    const latestPatient = sortedPatients[0];
                    this.formData.patient_id = latestPatient.id;
                    $select.val(latestPatient.id).trigger('change');
                }

            } catch (e) {
                console.error('Error refreshing patient select:', e);
            }
        },
        
        getPatientDetails() {
            // If no patient selected and we have patients in the list
            if (!this.formData.patient_id && this.patients.length > 0) {
                // Sort patients to get the latest one
                const sorted = [...this.patients].sort((a, b) => {
                    // If we have created_at in patient data
                    if (a.created_at && b.created_at) {
                        return new Date(b.created_at) - new Date(a.created_at);
                    }
                    // Fallback: use id (higher id = newer record)
                    return (b.id || 0) - (a.id || 0);
                });
                
                if (sorted.length > 0) {
                    // Auto-select the latest patient
                    const latestPatient = sorted[0];
                    this.formData.patient_id = latestPatient.id;
                    
                    // Update the select2 dropdown to reflect the selection
                    this.$nextTick(() => {
                        if (typeof jQuery !== 'undefined' && jQuery('.patient-select').length > 0) {
                            jQuery('.patient-select').val(this.formData.patient_id).trigger('change');
                        }
                    });
                    
                    // Log the selected patient
                    console.log('Auto-selected latest patient:', latestPatient);
                }
            }
            
            // Find and return the selected patient
            const patient = this.patients.find(p => p.id == this.formData.patient_id);
            
            if (patient) {
                console.log('Selected patient details:', patient);
                return patient;
            } else {
                console.warn('No patient selected or patient not found');
                return null;
            }
        },
        
        getChargeName(chargeId) {
            const charge = this.charges.find(c => c.id == chargeId);
            return charge ? charge.name : 'N/A';
        },
        
        // ============ COUPON METHODS ============
        
        async applyCoupon() {
            if (this.isApplyingCoupon) {
                return;
            }
            
            // If coupon already applied, don't re-apply
            if (this.couponApplied) {
                return;
            }
            
            if (!this.couponCode || this.couponCode.trim() === '') {
                this.couponError = true;
                this.couponErrorMessage = 'Please enter a token number';
                return;
            }
            
            this.isApplyingCoupon = true;
            this.couponError = false;
            this.couponErrorMessage = '';
            
            try {
                const formData = new FormData();
                formData.append('token_number', this.couponCode.trim());
                
                const response = await axios.post('<?php echo base_url("admin/ABill/validate_coupon"); ?>', formData);
                
                if (response.data.status === 'success') {
                    this.couponApplied = true;
                    this.couponDiscountAmount = parseFloat(response.data.discount_amount) || 0;
                    this.couponTokenId = response.data.token_id || null;
                    this.couponError = false;
                    this.couponErrorMessage = '';
                    
                    // Show success message briefly
                    this.$nextTick(() => {
                        setTimeout(() => {
                            // Auto-hide success message after 3 seconds
                        }, 3000);
                    });
                    
                } else {
                    this.couponError = true;
                    this.couponErrorMessage = response.data.message || 'Invalid token';
                    this.couponApplied = false;
                    this.couponDiscountAmount = 0;
                    this.couponTokenId = null;
                }
            } catch (error) {
                console.error('Coupon validation error:', error);
                this.couponError = true;
                this.couponErrorMessage = 'Error validating token. Please try again.';
                this.couponApplied = false;
                this.couponDiscountAmount = 0;
                this.couponTokenId = null;
            } finally {
                this.isApplyingCoupon = false;
                this.calculateTotals();
            }
        },
        
        removeCoupon() {
            this.couponApplied = false;
            this.couponDiscountAmount = 0;
            this.couponTokenId = null;
            this.couponCode = '';
            this.couponError = false;
            this.couponErrorMessage = '';
            this.calculateTotals();
        },
        
        // ============ END COUPON METHODS ============
        
        async processAndPreview() {
            if (this.isSubmitting) {
                return;
            }

            if (!this.isValidForm) {
                alert(this.validationErrors.join('\n'));
                return;
            }

            this.isSubmitting = true;
            
            try {
                if (this.mode !== 'edit' && !/^BL\d{7,}$/.test(this.formData.bill_no || '')) {
                    await this.generateBillNumber();
                }

                const billData = {
                    ...this.formData,
                    discount_type: this.discountType,
                    discount_value: this.discountValue,
                    discount_amount: this.discountAmount,
                    item_discount_total: this.itemDiscountTotal,
                    additional_discount_type: this.additionalDiscountType,
                    additional_discount_value: this.additionalDiscountValue,
                    additional_discount: this.additionalDiscountAmount,
                    // Coupon data
                    coupon_discount: this.couponDiscountAmountComputed,
                    coupon_code: this.couponApplied ? this.couponCode : '',
                    coupon_token_id: this.couponApplied ? this.couponTokenId : 0,
                    subtotal: this.subtotal,
                    eligible_subtotal: this.eligibleSubtotal,
                    total_tax: this.totalTax,
                    grand_total: this.grandTotal,
                    total_paid: this.totalPaid,
                    due_amount: this.dueAmount,
                    patient_data: this.selectedPatient,
                    doctor_name: this.selectedStaff.name || '',
                    amount_in_words: this.amountInWords,
                };

                if (billData.custom_items && billData.custom_items.length > 0) {
                    billData.custom_items = billData.custom_items.map(item => ({
                        item_name: item.item_name || '',
                        description: item.description || '',
                        qty: parseFloat(item.qty || 0),
                        unit_price: parseFloat(item.unit_price || 0),
                        tax: parseFloat(item.tax || 0),
                        discount_fixed: parseFloat(item.discount_fixed || 0),
                        discount_percentage: parseFloat(item.discount_percentage || 0),
                        amount: parseFloat(item.amount || 0)
                    }));
                }

                const endpoint = (this.mode === 'edit' && this.formData.id)
                    ? updateBillBaseUrl + this.formData.id
                    : saveBillUrl;

                const response = await axios.post(endpoint, billData);

                if (response.data.status === 'success') {
                    const billId = response.data.bill_id || this.formData.id;
                    this.openMoneyReceipt(billId);
                    
                    setTimeout(() => {
                        window.location.href = indexBillUrl;
                    }, 2000);
                    
                } else {
                    alert('Error: ' + (response.data.message || 'Unable to process bill'));
                }
            } catch (error) {
                console.error('Error processing bill:', error);
                alert('Error processing bill. Please try again.');
            } finally {
                this.isSubmitting = false;
            }
        },
        
        openMoneyReceipt(billId) {
            const receiptUrl = receiptPrintBaseUrl + billId;
            const receiptWindow = window.open(receiptUrl, '_blank');
            
            if (receiptWindow) {
                receiptWindow.focus();
            }
        }
    }
});

});

 // End jQuery ready

// Function to update total discount display
function updateTotalDiscount() {
    const subtotalElement = document.getElementById("subtotalValue");
    const grandTotalElement = document.getElementById("grandTotalValue");
    const discountElement = document.getElementById("totalDiscount");

    if (!subtotalElement || !grandTotalElement || !discountElement) {
        return;
    }

    const subtotal = parseFloat(subtotalElement.innerText) || 0;
    const grandTotal = parseFloat(grandTotalElement.innerText) || 0;

    const discount = subtotal - grandTotal;

    discountElement.innerText = discount.toFixed(2) + " ৳";
}

// Update automatically
setInterval(updateTotalDiscount, 100);
</script>

</body>
</html>