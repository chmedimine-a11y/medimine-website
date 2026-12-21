<div class="content-wrapper" style="background: #f4f7f6; padding: 10px; min-height: 100vh;margin-top: 50px;">

    <section class="content-header" style="padding: 5px 15px; margin-bottom: 10px; background: #fff; border-radius: 4px; border-bottom: 2px solid #3c8dbc; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <div style="display: flex; gap: 20px; font-size: 13px;">
            <span><strong>Name:</strong> <?= $survey['name']; ?></span>
            <span><strong>Phone:</strong> <?= $survey['phone']; ?></span>
            <span><strong>Gender:</strong> <?= $survey['gender']; ?></span>
            <span><strong>Address:</strong> <?= $survey['address']; ?></span>
            <span><strong>Profession:</strong> <?= $survey['profession']; ?></span>
        </div>
        <div>
            <?php if($survey['coupon_code']): ?>
                <span class="label label-success" style="font-size: 13px; padding: 5px 12px;"><?= $survey['coupon_code']; ?></span>
                <?php if($this->rbac->hasPrivilege('survey_point', 'can_edit')): ?>
                    <button class="btn btn-xs btn-primary" data-toggle="modal" data-target="#tokenModal"><i class="fa fa-refresh"></i> Change Gift Slip</button>
                <?php endif; ?>
            <?php elseif($this->rbac->hasPrivilege('survey_point', 'can_add')): ?>
                <button class="btn btn-xs btn-primary" data-toggle="modal" data-target="#tokenModal"><i class="fa fa-plus"></i> Add Gift Slip</button>
            <?php endif; ?>
        </div>
    </section>

   <section class="content" style="padding: 0;">
    <div class="box box-primary" style="border-radius: 0 0 4px 4px; margin-bottom: 0; border-top: none;">
        <div class="box-body" style="padding: 10px;">
            <div class="row">
                <?php
                // Define the questions in exact serial order
                $all_questions = [
                    "q1"  => "Q1. আপনার মতে বর্তমানে স্বাস্থ্যসেবার সবচেয়ে বড় সমস্যা কোনটি?",
                    "q2"  => "Q2. একজন স্বাস্থ্যসেবা প্রদানকারীর কাছ থেকে আপনি সবচেয়ে বেশি কী প্রত্যাশা করেন?",
                    "q3"  => "Q3. আপনি কোনটি বেশি পছন্দ করেন?",
                    "q4"  => "Q4. অসুস্থ হলে আপনি প্রথমে কী করেন?",
                    "q5"  => "Q5. গত ৬ মাসে আপনি নিচের কোন কোন উপসর্গগুলো অনুভব করেছেন?",
                    "q6"  => "Q6. গত ৬ মাসে আপনি কতবার ডাক্তার দেখিয়েছেন?",
                    "q7"  => "Q7. বর্তমানে আপনি কি নিচের কোনো রোগে ভুগছেন?",
                    "q8"  => "Q8. আপনি কি নিয়মিত ফল ও শাকসবজি খান?",
                    "q9"  => "Q9. রাতে আপনি সাধারণত কত ঘণ্টা ঘুমান?",
                    "q10" => "Q10. কোন কোন বিষয় সম্পর্কে জানতে আপনি সবচেয়ে বেশি আগ্রহী?",
                    "q11" => "Q11. আপনি কি নিয়মিত স্বাস্থ্য পরীক্ষা (Check-up) করেন?",
                    "q12" => "Q12. আপনি কোন ধরনের স্বাস্থ্য প্যাকেজে আগ্রহী?"
                ];

                // Split into two chunks of 6 questions each
                $chunks = array_chunk($all_questions, 6, true);

                foreach($chunks as $column_questions): ?>
                    <div class="col-md-6 col-sm-6">
                        <?php foreach($column_questions as $key => $q_text): ?>
                            <div style="background: #fff; border: 1px solid #d2d6de; border-radius: 4px; margin-bottom: 8px; display: flex; flex-direction: column; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                                <div style="background: #f9f9f9; padding: 6px 10px; border-bottom: 1px solid #eee; font-size: 12px; font-weight: 700; color: #333; line-height: 1.3;">
                                    <?= $q_text; ?>
                                </div>
                                <div style="padding: 6px 10px; color: #008d4c; font-weight: 600; font-size: 13px; background: #fff;">
                                    <i class="fa fa-angle-double-right text-blue"></i>
                                    <?= !empty($survey[$key]) ? $survey[$key] : '<span class="text-gray">No Answer</span>'; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
</div>

<div id="tokenModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header bg-blue" style="padding: 10px;">
                <button type="button" class="close" data-dismiss="modal" style="color:white; opacity:1;">&times;</button>
                <h4 class="modal-title" style="font-size: 16px;">Assign Token to <?= $survey['name']; ?></h4>
            </div>
            <form method="post" action="<?php echo base_url('Survey/apply_token'); ?>">
                <?php echo $this->customlib->getCSRF(); ?>
                <input type="hidden" name="survey_id" value="<?php echo $survey['id']; ?>">
                <div class="modal-body" style="padding: 0;">
                    <table class="table table-striped table-hover" style="margin-bottom:0; font-size: 12px;">
                        <thead>
                            <tr>
                                <th style="width:60px;">Pick</th>
                                <th>Gift Slip Number</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($tokens as $token) { ?>
                                <tr>
                                    <td class="text-center">
                                        <input type="radio" name="token_number" value="<?php echo html_escape($token['token_number']); ?>" required>
                                    </td>
                                    <td><strong><?php echo html_escape($token['token_number']); ?></strong></td>
                                    <td><?php echo html_escape(isset($token['less_amount']) ? $token['less_amount'] : '0'); ?></td>
                                    <td>
                                        <span class="label label-success">available</span>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Confirm & Assign Gift Slip</button>
                </div>
            </form>
        </div>
    </div>
</div>
