<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$escape = function ($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
$amounts = array_map(function ($amount) { return 'BDT ' . number_format($amount); }, $plan['amounts']);
$amount_heading = count($amounts) ? (count($amounts) > 1 ? 'From ' : '') . $amounts[0] : 'Custom amount';
$frequency = !empty($plan['flexible']) ? 'Monthly or custom contribution' : $plan['frequency'];
$periods = count($plan['periods']) ? implode(' / ', $plan['periods']) : 'Set by the selected scheme';
?>
<style>
.investment-topic-page{--it-navy:#062550;--it-blue:#087fa9;--it-muted:#62758b;--it-line:#dce5eb;background:#fff;color:var(--it-navy);padding:30px 48px 90px;font-family:Inter,sans-serif;line-height:1.7;border-top:1px solid #e5edf4}
.investment-topic-page *{box-sizing:border-box}
.it-container{max-width:1320px;margin:auto;min-width:0}
.investment-topic-page a{text-decoration:none}
.it-breadcrumb{display:flex;flex-wrap:wrap;gap:9px;font-size:12px;color:var(--it-muted);margin-bottom:68px}
.it-breadcrumb a{color:var(--it-muted)}
.it-breadcrumb a:hover{color:var(--it-blue)}
.it-breadcrumb [aria-current]{color:var(--it-navy);font-weight:600}
.it-hero{max-width:1030px;margin-bottom:56px}
.it-eyebrow{display:flex;align-items:center;gap:14px;font-size:11px;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:var(--it-blue);margin-bottom:24px}
.it-eyebrow:before{content:'';width:40px;height:2px;background:#44c3e5}
.it-hero h1{font-size:clamp(44px,5.5vw,78px);letter-spacing:-3px;line-height:1.08;font-weight:600;margin:0 0 28px;color:var(--it-navy);text-wrap:balance}
.it-hero p{max-width:800px;font-size:18px;line-height:1.85;color:var(--it-muted);margin:0}
.it-overview{min-width:0}
.it-summary{display:grid;grid-template-columns:1.25fr 1fr 1fr auto;gap:32px;align-items:center;border-top:2px solid var(--it-navy);border-bottom:1px solid var(--it-line);padding:31px 0}
.it-summary-label,.it-summary dt{display:block;font-size:10px;letter-spacing:1.3px;text-transform:uppercase;color:var(--it-muted);font-weight:600;margin-bottom:10px}
.it-amount{display:block;font-size:28px;line-height:1.35;letter-spacing:-.8px;font-weight:600;color:var(--it-navy)}
.it-summary dl{display:contents;margin:0}
.it-summary dl>div{padding-left:28px;border-left:1px solid var(--it-line)}
.it-summary dd{font-size:15px;line-height:1.7;color:var(--it-navy);margin:0}
.it-apply{display:inline-flex;align-items:center;justify-content:center;gap:28px;border:1px solid transparent;background:#44c3e5;color:var(--it-navy);padding:17px 24px;font-size:13px;font-weight:700;text-align:center;transition:background .2s ease,gap .2s ease}
.it-apply:hover{background:#8de3f1;color:var(--it-navy)}
.it-on-page{display:flex;align-items:center;flex-wrap:wrap;gap:12px 34px;padding:24px 0}
.it-on-page strong{font-size:10px;letter-spacing:1.3px;color:var(--it-muted);text-transform:uppercase;margin-right:auto}
.it-on-page a{display:block;color:var(--it-navy);font-size:12px;padding:5px 0;border-bottom:1px solid transparent;transition:color .2s ease,border-color .2s ease}
.it-on-page a:hover{color:var(--it-blue);border-color:#44c3e5}
.it-content{min-width:0}
.it-section{display:grid;grid-template-columns:minmax(200px,.8fr) minmax(0,2fr);gap:70px;padding:58px 0;border-top:1px solid var(--it-line);scroll-margin-top:140px;min-width:0}
.it-section-body{min-width:0}
.it-section h2{font-size:28px;line-height:1.25;letter-spacing:-.9px;font-weight:600;margin:0;color:var(--it-navy)}
.it-section h2>span{display:block;color:var(--it-blue);font-size:11px;letter-spacing:1.4px;font-weight:500;margin-bottom:18px}
.it-section h3{font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;margin:30px 0 14px;color:var(--it-navy)}
.it-section p{font-size:14px;color:var(--it-muted);margin:0 0 16px;line-height:1.9}
.it-list{display:grid;gap:19px;list-style:none;padding:0;margin:0}
.it-list li{position:relative;padding-left:26px;font-size:15px;line-height:1.85;color:#52677c}
.it-list li:before{content:'';position:absolute;left:0;top:11px;width:10px;height:2px;background:#29b6da}
.it-amounts{display:flex;gap:12px 28px;flex-wrap:wrap;list-style:none;padding:0;margin:0}
.it-amounts li{color:var(--it-navy);font-size:15px;font-weight:500}
.it-note{border-left:2px solid #44c3e5;padding:4px 0 4px 20px;margin-top:30px;font-size:13px;color:#62758b;line-height:1.9}
.it-faq{border-top:1px solid var(--it-line);padding:0}
.it-faq:first-child{border-top:0}
.it-faq:last-child{border-bottom:1px solid var(--it-line)}
.it-faq summary{position:relative;list-style:none;cursor:pointer;padding:22px 38px 22px 0;font-size:15px;font-weight:600;color:var(--it-navy);line-height:1.7}
.it-faq summary::-webkit-details-marker{display:none}
.it-faq summary:after{content:'+';position:absolute;right:2px;top:16px;font-size:25px;font-weight:300;color:var(--it-blue)}
.it-faq[open] summary:after{content:'−'}
.it-faq p{margin:0;padding:0 38px 26px 0;font-size:14px}
.it-bottom{display:flex;justify-content:space-between;align-items:center;gap:36px;padding:54px 0 0;border-top:2px solid var(--it-navy)}
.it-bottom h2{font-size:clamp(27px,3vw,39px);font-weight:600;line-height:1.2;margin:0 0 12px;letter-spacing:-1.2px;color:var(--it-navy)}
.it-bottom p{font-size:14px;color:var(--it-muted);margin:0}
.it-bottom .it-apply{flex-shrink:0;background:var(--it-navy);color:#fff}
.it-bottom .it-apply:hover{background:var(--it-blue)}
.investment-topic-page a:focus-visible,.it-faq summary:focus-visible{outline:3px solid #44c3e5;outline-offset:4px}
@media(max-width:1100px){.investment-topic-page{padding:28px 32px 70px}.it-summary{grid-template-columns:1.2fr 1fr 1fr;gap:24px}.it-summary .it-apply{grid-column:1/-1;justify-self:start}.it-summary dl>div{padding-left:20px}.it-section{gap:40px}.it-on-page{gap:12px 22px}}
@media(max-width:800px){.investment-topic-page{padding:24px 24px 56px}.it-breadcrumb{margin-bottom:44px}.it-hero{margin-bottom:38px}.it-hero h1{letter-spacing:-2px}.it-hero p{font-size:16px}.it-section{grid-template-columns:1fr;gap:28px;padding:38px 0;scroll-margin-top:105px}.it-section h2{font-size:27px}.it-section h2>span{display:inline-block;margin:0 14px 0 0;vertical-align:middle}.it-on-page{gap:10px 22px}.it-on-page strong{flex-basis:100%}.it-bottom{align-items:flex-start;flex-direction:column;gap:24px;padding-top:38px}}
@media(max-width:600px){.investment-topic-page{padding:20px 20px 48px}.it-breadcrumb{font-size:10px;gap:7px;margin-bottom:36px}.it-hero h1{font-size:40px;letter-spacing:-1.7px;margin-bottom:20px}.it-eyebrow{font-size:10px;letter-spacing:1.5px;margin-bottom:20px}.it-hero p{font-size:14px}.it-summary{grid-template-columns:1fr 1fr;gap:24px 18px;padding:25px 0}.it-contribution{grid-column:1/-1}.it-amount{font-size:30px}.it-summary dl>div{padding:0;border:0}.it-summary-label,.it-summary dt{font-size:9px;letter-spacing:1px;margin-bottom:7px}.it-summary dd{font-size:13px}.it-summary .it-apply{justify-self:stretch}.it-on-page{gap:8px 22px;padding:21px 0}.it-on-page a{font-size:11px}.it-section{padding:32px 0;gap:24px}.it-section h2{font-size:25px}.it-list{gap:16px}.it-list li{font-size:14px;padding-left:21px}.it-note{font-size:12px;padding-left:16px}.it-faq summary{font-size:14px;padding-top:19px;padding-bottom:19px}.it-faq p{font-size:13px}.it-bottom .it-apply{width:100%}body:has(.investment-topic-page) .main-header{gap:8px}body:has(.investment-topic-page) .main-header>nav{flex:0}body:has(.investment-topic-page) .main-header .logo-area{flex:0 1 110px}body:has(.investment-topic-page) .main-header .logo-area img{max-width:100%}body:has(.investment-topic-page) .home-account-mobile{margin-left:auto;margin-right:0}body:has(.investment-topic-page) .menu-toggle{flex-shrink:0;padding:8px}}
@media(prefers-reduced-motion:reduce){.it-apply,.it-on-page a{transition:none}}
</style>
<main class="investment-topic-page"><div class="it-container">
    <nav class="it-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= site_url() ?>">Home</a><span aria-hidden="true">/</span>
        <a href="<?= site_url('Apply_for_investment') ?>">Partnerships</a><span aria-hidden="true">/</span>
        <span aria-current="page"><?= $escape($plan_name) ?></span>
    </nav>
    <header class="it-hero">
        <div class="it-eyebrow"><?= $escape($plan['category']) ?></div>
        <h1><?= $escape($plan_name) ?></h1>
        <p><?= $escape($topic['summary']) ?></p>
    </header>
        <aside class="it-overview" aria-label="Plan overview">
            <div class="it-summary">
                <div class="it-contribution"><span class="it-summary-label">Contribution overview</span>
                <strong class="it-amount"><?= $escape($amount_heading) ?></strong></div>
                <dl>
                    <div><dt>Contribution mode</dt><dd><?= $escape($frequency) ?></dd></div>
                    <div><dt>Available period</dt><dd><?= $escape($periods) ?></dd></div>
                </dl>
                <a class="it-apply" href="<?= $escape($apply_url) ?>">Apply for this plan <span aria-hidden="true">&rarr;</span></a>
            </div>
            <nav class="it-on-page" aria-label="On this page">
                <strong>On this page</strong>
                <a href="#requirements">Requirements</a><a href="#benefits">Benefits</a>
                <a href="#terms">Terms &amp; Conditions</a><a href="#faq">Frequently asked questions</a>
            </nav>
        </aside>
        <div class="it-content">
            <section class="it-section" id="requirements" aria-labelledby="requirements-title">
                <h2 id="requirements-title"><span aria-hidden="true">01</span> Requirements</h2>
                <div class="it-section-body">
                <ul class="it-list">
                    <?php foreach ($topic['requirements'] as $requirement): ?><li><?= $escape($requirement) ?></li><?php endforeach; ?>
                    <li>Select a branch and provide your name, email, phone number, gender, local address and permanent address in the application.</li>
                    <li>Create an account password of at least 15 characters and complete the terms confirmation. Date of birth and a short biography are optional.</li>
                </ul>
                <h3>Contribution amounts</h3>
                <?php if ($amounts): ?>
                    <ul class="it-amounts" aria-label="Available amounts"><?php foreach ($amounts as $amount): ?><li><?= $escape($amount) ?></li><?php endforeach; ?></ul>
                    <?php if (!empty($plan['flexible'])): ?><p style="margin-top:12px">A custom contribution amount is also available when you select Custom mode.</p><?php endif; ?>
                <?php else: ?><p>Enter your chosen amount in BDT in the application.</p><?php endif; ?>
                <?php if (!empty($plan['risk'])): ?><div class="it-note">The application includes risk selections of 25%, 50% or 100%. Ask Medimine to explain how these selections apply to this plan before agreeing to its final terms.</div><?php endif; ?>
                </div>
            </section>
            <section class="it-section" id="benefits" aria-labelledby="benefits-title">
                <h2 id="benefits-title"><span aria-hidden="true">02</span> Benefits</h2>
                <div class="it-section-body">
                <ul class="it-list"><?php foreach ($topic['benefits'] as $benefit): ?><li><?= $escape($benefit) ?></li><?php endforeach; ?></ul>
                </div>
            </section>
            <section class="it-section" id="terms" aria-labelledby="terms-title">
                <h2 id="terms-title"><span aria-hidden="true">03</span> Terms &amp; Conditions</h2>
                <div class="it-section-body">
                <ul class="it-list"><?php foreach ($topic['terms'] as $term): ?><li><?= $escape($term) ?></li><?php endforeach; ?></ul>
                <div class="it-note">This page explains the available application options. Submitting the form records a pending expression of interest; the form does not collect a payment. Confirm the plan's final agreement with Medimine before proceeding.</div>
                </div>
            </section>
            <section class="it-section" id="faq" aria-labelledby="faq-title">
                <h2 id="faq-title"><span aria-hidden="true">04</span> Frequently asked questions</h2>
                <div class="it-section-body">
                <?php foreach ($topic['faqs'] as $faq): ?>
                    <details class="it-faq"><summary><?= $escape($faq['question']) ?></summary><p><?= $escape($faq['answer']) ?></p></details>
                <?php endforeach; ?>
                </div>
            </section>
            <section class="it-bottom" aria-label="Apply for this plan">
                <div><h2>Ready to take the next step?</h2><p>Continue with <?= $escape($plan_name) ?> selected.</p></div>
                <a class="it-apply" href="<?= $escape($apply_url) ?>">Start application <span aria-hidden="true">&rarr;</span></a>
            </section>
        </div>
</div></main>
