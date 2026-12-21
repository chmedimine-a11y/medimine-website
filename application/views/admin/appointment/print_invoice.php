<!DOCTYPE html>
<html>
<head>
    <title>Print Invoice - <?php echo $patient['patient_name']; ?></title>
    <style>
        /* A5 Paper Settings */
        @page {
            size: A5 portrait; /* Portrait usually fits patient data better on A5 */
            margin: 5mm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px; /* Slightly smaller for A5 optimization */
            color: #333;
            margin: 0;
            padding: 0;
        }

        .invoice-container {
            width: 100%;
            padding: 5px;
            box-sizing: border-box;
        }

        /* Center Header & Address */
        .header { 
            text-align: center; 
            
            margin-bottom: 10px; 
            padding-bottom: 5px;
        }
        .header h2 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 10px; color: #555; }

        /* Patient & Doctor Info Grid */
        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }
        .info-box {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .label { font-weight: bold; width: 60px; display: inline-block; }

        /* Table Styling */
        .table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 5px; 
        }
        .table th { 
            border-top: 1px solid #000; 
            border-bottom: 1px solid #000; 
            padding: 5px; 
            text-align: left; 
            background: #f4f4f4;
        }
        .table td { 
            border-bottom: 1px solid #eee; 
            padding: 8px 5px; 
        }

        .summary {
            text-align: right;
            margin-top: 10px;
            font-size: 13px;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            border-top: 1px dashed #ccc;
            padding-top: 5px;
        }

        /* Hide elements during print */
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
            .invoice-container { border: none; }
        }
    </style>
</head>
<body onload="window.print();">

    <div class="invoice-container" style="margin-top:80px;">
        <div class="header">
          <!--  <h2>MEDIMINE CONSULTATION CENTER</h2>
            <p>আরশিনগর মোড় (বসিলা ব্রিজ সংলগ্ন) ঢাকা-১৩১২</p>
            <p>Contact: +01984600800 | Email: mediminebd@gmail.com</p>
            <p style="font-weight: bold; margin-top: 5px; font-size: 12px;">CONSULTATION BILL</p>-->
        </div>

        <div style="text-align: right; margin-bottom: 10px;">
            <strong>Date:</strong> <?php echo date('d-M-Y h:i A'); ?>
        </div>

        <div class="info-section">
            <div class="info-box">
                <div style="border-bottom: 1px solid #ddd; margin-bottom: 5px;"><strong>PATIENT DETAILS</strong></div>
                <div><span class="label">Name:</span> <?php echo $patient['patient_name']; ?></div>
                <div><span class="label">ID:</span> <?php echo $patient['medimine_id']; ?></div>
                <div><span class="label">Phone:</span> <?php echo $patient['mobileno']; ?></div>
                <div><span class="label">Age/Sex:</span> <?php echo $patient['age']; ?> / <?php echo $patient['gender']; ?></div>
                <div><span class="label">Address:</span> <?php echo $patient['address']; ?></div>
            </div>
            <div class="info-box" style="padding-left: 15px;">
                <div style="border-bottom: 1px solid #ddd; margin-bottom: 5px;"><strong>CONSULTANT</strong></div>
                <div><span class="label">Doctor:</span> Dr. <?php echo $doctor['name'] . ' ' . $doctor['surname']; ?></div>
                <div><span class="label">Dept:</span> <?php echo $doctor['department_name']; ?></div>
               
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th style="text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>Consultation Fee</strong><br>
                        <small>Appointment ID: <?php echo $this->input->post('appointment_id'); ?></small>
                    </td>
                    <td style="text-align: right;"><?php echo number_format($amount, 2); ?></td>
                </tr>
            </tbody>
        </table>

        <div class="summary">
            <table style="width: 100%;">
                <tr>
                    <td style="text-align: right; width: 80%;"><strong>Grand Total:</strong></td>
                    <td style="text-align: right;"><strong><?php echo number_format($amount, 2); ?></strong></td>
                </tr>
                <tr>
                    <td style="text-align: right;">Paid via <?php echo $payment_mode; ?>:</td>
                    <td style="text-align: right;"><?php echo number_format($amount, 2); ?></td>
                </tr>
                <tr style="color: green;">
                    <td style="text-align: right;"><strong>Balance:</strong></td>
                    <td style="text-align: right;"><strong>0.00</strong></td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <p>Note: This is a computer-generated receipt.</p>
            <p>Thank you for choosing Medimine. Get well soon!</p>
        </div>
    </div>

    <div class="no-print" style="margin-top: 30px; text-align: center; border-top: 1px solid #ddd; padding-top: 10px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #007bff; color: #fff; border: none; cursor: pointer;">Print Receipt</button>
        <button onclick="window.location.href='<?php echo base_url('admin/appointment'); ?>'" style="padding: 10px 20px; background: #6c757d; color: #fff; border: none; cursor: pointer;">Back to List</button>
    </div>

</body>
</html>