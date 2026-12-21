<div class="hao-dashboard hao-edit-profile">
    <section class="hao-account" aria-labelledby="hao-profile-title">
        <div>
            <a class="hao-profile-back" href="<?=$e($url('dashboard'))?>">&larr; <?=$t('Back to my account','আমার অ্যাকাউন্টে ফিরুন')?></a>
            <h1 id="hao-profile-title"><?=$t('Edit profile','প্রোফাইল সম্পাদনা করুন')?></h1>
            <p class="hao-account-contact"><?=$e($member['email'])?></p>
        </div>
        <?php if($profile['has_photo']):?><img class="hao-profile-avatar" src="<?=$e($url('account-document/photo'))?>" width="80" height="80" alt="<?=$e($t('Profile photo','প্রোফাইল ছবি'))?>"><?php endif;?>
    </section>
    <form class="hao-profile-form" method="post" action="<?=$e($url('account'))?>" enctype="multipart/form-data">
        <?=$token()?>
        <section class="hao-dashboard-panel" aria-labelledby="hao-profile-contact">
            <h2 id="hao-profile-contact"><?=$t('Contact information','যোগাযোগের তথ্য')?></h2>
            <div class="hao-profile-grid">
                <label><?=$t('Full name','পুরো নাম')?><input name="name" type="text" autocomplete="name" value="<?=$e($member['name'])?>" required maxlength="150"></label>
                <label><?=$t('Mobile number','মোবাইল নম্বর')?><input name="phone" type="tel" autocomplete="tel" value="<?=$e($member['phone'])?>" required maxlength="35"></label>
            </div>
        </section>
        <section class="hao-dashboard-panel" aria-labelledby="hao-profile-identity">
            <h2 id="hao-profile-identity"><?=$t('Identity and tax information','পরিচয় ও কর তথ্য')?></h2>
            <p class="hao-section-description"><?=$t('These fields are optional. Leave a saved number blank to keep it.','এই তথ্যগুলো ঐচ্ছিক। সংরক্ষিত নম্বর রাখতে ঘরটি খালি রাখুন।')?></p>
            <div class="hao-profile-grid">
                <?php foreach(['nid'=>$t('National ID (NID)','জাতীয় পরিচয়পত্র (NID)'), 'tin'=>$t('Tax ID (TIN)','কর শনাক্তকরণ নম্বর (TIN)')] as $field=>$label):?>
                    <div>
                        <label><?=$e($label)?><input type="text" name="<?=$e($field)?>" inputmode="numeric" autocomplete="off" maxlength="20"<?php if($profile[$field]!==''):?> placeholder="•••• <?=$e($profile[$field])?>"<?php endif;?>></label>
                        <?php if($profile[$field]!==''):?><label class="hao-profile-checkbox"><input type="checkbox" name="remove_<?=$e($field)?>" value="1"> <?=$t('Remove saved number','সংরক্ষিত নম্বর মুছুন')?></label><?php endif;?>
                    </div>
                <?php endforeach;?>
            </div>
        </section>
        <section class="hao-dashboard-panel" aria-labelledby="hao-profile-files">
            <h2 id="hao-profile-files"><?=$t('Photo and documents','ছবি ও নথি')?></h2>
            <p class="hao-section-description"><?=$t('Files are optional. Each file can be up to 2 MB.','ফাইল যোগ করা ঐচ্ছিক। প্রতিটি ফাইল সর্বোচ্চ ২ মেগাবাইট হতে পারে।')?></p>
            <div class="hao-profile-grid">
                <div>
                    <label><?=$t('Profile photo (JPG or PNG)','প্রোফাইল ছবি (JPG বা PNG)')?><input name="photo" type="file" accept="image/jpeg,image/png"></label>
                    <?php if($profile['has_photo']):?><label class="hao-profile-checkbox"><input type="checkbox" name="remove_photo" value="1"> <?=$t('Remove current photo','বর্তমান ছবি সরান')?></label><?php endif;?>
                </div>
                <div>
                    <label><?=$t('Tax certificate (PDF, JPG or PNG)','কর সনদ (PDF, JPG বা PNG)')?><input name="tax_certificate" type="file" accept="application/pdf,image/jpeg,image/png"></label>
                    <?php if($profile['has_tax']):?>
                        <a class="hao-profile-download" href="<?=$e($url('account-document/tax_certificate'))?>"><?=$t('Download saved certificate','সংরক্ষিত সনদ ডাউনলোড করুন')?></a>
                        <label class="hao-profile-checkbox"><input type="checkbox" name="remove_tax_certificate" value="1"> <?=$t('Remove saved certificate','সংরক্ষিত সনদ সরান')?></label>
                    <?php endif;?>
                </div>
            </div>
        </section>
        <div class="hao-profile-save"><button type="submit"><?=$t('Save profile','প্রোফাইল সংরক্ষণ করুন')?></button><a href="<?=$e($url('dashboard'))?>"><?=$t('Cancel','বাতিল')?></a></div>
    </form>
</div>
