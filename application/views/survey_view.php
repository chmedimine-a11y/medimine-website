<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Awareness Test</title>
    <link rel="icon" type="image/png" href="<?php echo base_url('uploads/hospital_content/logo/1758361065-208096868168ce75e903991!Medimine-logo-369-76.png'); ?>">

    <style>
        :root {
            --apollo-blue-light: #eef2f6; /* Professional Apollo Background */
            --apollo-blue-dark: #004b87;  /* Deep Hospital Navy */
            --apollo-teal: #007a7a;
            --border-color: #d1d9e0;
            --white: #ffffff;
        }

        @font-face {
            font-family: 'SolaimanLipi';
            src: url('<?php echo base_url("assets/fonts/SolaimanLipi_22-02-2012.woff"); ?>') format('woff'),
                 url('<?php echo base_url("assets/fonts/SolaimanLipi_22-02-2012.ttf"); ?>') format('truetype');
        }

        body {
            font-family: 'SolaimanLipi', Arial, sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* --- Full Width Header (Apollo Style) --- */
        header.full-width-header {
            background-color: var(--apollo-blue-dark);
            border-bottom: 3px solid var(--apollo-blue-dark);
            width: 100%; /* Full screen width */
            padding: 20px 0; /* Keeping height low as requested */
            text-align: center;

        }

        .header-content {
            max-width: 850px;
            margin: 0 auto;

        }

        header h1 {
            margin: 0;
            font-size: 26px;
            color: white;
            text-transform: uppercase;
            font-weight: bold;
        }

        header p {
            margin: 5px 0 0;
            font-size: 16px;
            color: white;

        }

        /* --- Survey Layout --- */
        .survey-container {
            max-width: 850px;
            margin: 30px auto;
            background: var(--white);
            padding: 40px;
            border-radius: 4px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .instruction-text {
            background: #fdfdfd;
            padding: 15px;
            border: 1px dashed var(--border-color);
            margin-bottom: 30px;
            font-size: 15px;
            color: #666;
        }

        .question-block {
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f0f0f0;
        }

        h3 {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 600;
        }

        /* Professional Radio/Checkbox List */
        .option-label {
            display: block;
            width: 100%;
            margin: 8px 0;
            padding: 12px;
            background: #f9fbff;
            border: 1px solid #e1e8ef;
            border-radius: 4px;
            transition: 0.2s;
            cursor: pointer;
            box-sizing: border-box;
        }

        .option-label:hover {
            background: #ffffff;
            border-color: var(--apollo-blue-dark);
        }

        .option-label input {
            margin-right: 12px;
            accent-color: var(--apollo-blue-dark);
        }

.btn-container {
    text-align: center;
    margin-top: 20px;
    padding-bottom: 0;
    border-bottom: 0;
}

.btn-container,
.btn-container + *,
.survey-container form > .question-block:last-of-type {
    border-bottom: 0 !important;
}

        button {
            padding: 15px 60px;
            background: var(--apollo-blue-dark);
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            background: #003366;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        @media (max-width: 600px) {
            .survey-container { width: 92%; padding: 20px; }
        }
    </style>
    <style>
.other-row {
    display: flex;
    align-items: center;
    gap: 10px;
}

.other-row input[type="text"] {
    flex: 1;
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    display: none;
}

.header-flex {
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

/* Logo left side */
.logo {
    position: absolute;
    left: 0;
}


/* Center text */
.header-text {
    text-align: center;
}

.logo img {
    width: 200px;
    height: 200px;
    margin-left: 130px;
    object-fit: contain;
}

.logo {
    width: 50px;
    height: 50px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 5px;
}
</style>
<link rel="stylesheet" href="/assets/medimine-buttons-20261031.css?v=20261221deep"></head>
<body>
<header class="full-width-header">
    <div class="header-content header-flex">

        <!-- Logo -->
        <div class="logo">
            <img src="https://medimine.com.bd/./uploads/hospital_content/logo/1758361065-208096868168ce75e903991!Medimine-logo-369-76.png?1778009353" alt="Logo">
        </div>

        <!-- Text -->
        <div class="header-text">
            <h1>Health Awareness Test</h1>
            <p>Medimine Consultation Center</p>
        </div>

    </div>
</header>

<div class="survey-container">
   <div class="instruction-text" style="text-align: center;">
    আপনি কতটা স্বাস্থ্য সচেতন তা এই Health Awareness Test এর মাধ্যমে উপলব্ধি করতে পারবেন,
    <br>
    নিজের ও পরিবারের স্বাস্থ্য সুরক্ষায় এগিয়ে থাকতে এখনই Test এ অংশ নিয়ে ফেলুন।
</div>
    <form method="POST" action="<?php echo base_url('Test'); ?>">
<div class="question-block personal-info">
    <h3>ব্যক্তিগত তথ্য</h3>

    <div class="form-grid">

        <!-- Name -->
        <div class="form-group">
            <label>পূর্ণ নাম</label>
            <input type="text" name="name" placeholder="আপনার নাম লিখুন" required>
        </div>

<div class="form-group">
    <label>বয়স</label>
    <input type="number" name="age" placeholder="আপনার বয়স" required>
</div>

        <!-- Phone -->
        <div class="form-group">
            <label>মোবাইল নম্বর</label>
            <input type="text" name="phone" placeholder="01XXXXXXXXX" inputmode="numeric" pattern="01[0-9]{9}" minlength="11" maxlength="11" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)" required>
        </div>

        <div class="form-group">
            <label>ঠিকানা</label>
            <input type="text" name="address" placeholder="আপনার ঠিকানা লিখুন" required>
        </div>

        <!-- Gender -->
        <div class="form-group">
    <label for="gender">লিঙ্গ নির্বাচন করুন</label>

    <select name="gender" id="gender" required class="form-control">
        <option value="">-- নির্বাচন করুন --</option>
        <option value="Male">পুরুষ</option>
        <option value="Female">মহিলা</option>
        <option value="Other">অন্যান্য</option>
    </select>
</div>

<div class="form-group">
    <label for="profession">আপনার পেশা নির্বাচন করুন</label>

    <select name="profession" id="profession" class="form-control" required>
        <option value="">-- নির্বাচন করুন --</option>

        <option value="student">ছাত্র/ছাত্রী</option>
        <option value="teacher">শিক্ষক</option>
        <option value="doctor">ডাক্তার </option>
        <option value="nurse">নার্স </option>
        <option value="engineer">ইঞ্জিনিয়ার </option>
        <option value="It Professional">আইটি প্রফেশনাল</option>
        <option value="freelancer">ফ্রিল্যান্সার </option>
        <option value="businessman">ব্যবসায়ী </option>
        <option value="private job">প্রাইভেট চাকরি </option>
        <option value="government job">সরকারি চাকরি </option>
        <option value="banker">ব্যাংকার </option>
        <option value="farmer">কৃষক </option>
        <option value="driver">ড্রাইভার </option>
        <option value="tailor">দর্জি </option>
        <option value="mechanic">মেকানিক </option>
        <option value="housewife">গৃহিণী </option>
        <option value="construction worker">রাজমিস্ত্রি/শ্রমিক </option>
        <option value="shopkeeper">দোকানদার </option>
        <option value="delivery man">ডেলিভারি ম্যান </option>
        <option value="electrician">ইলেকট্রিশিয়ান </option>
        <option value="plumber">প্লাম্বার </option>
        <option value="lawyer">আইনজীবী </option>
        <option value="journalist">সাংবাদিক </option>
        <option value="artist">শিল্পী </option>
        <option value="actor">অভিনেতা </option>
        <option value="army">সেনাবাহিনী </option>
        <option value="navy">নৌবাহিনী </option>
        <option value="airforce">বিমান বাহিনী </option>
        <option value="defense">প্রতিরক্ষা বাহিনী </option>
        <option value="police">পুলিশ </option>
        <option value="fire service">ফায়ার সার্ভিস </option>
        <option value="retired">অবসরপ্রাপ্ত </option>
        <option value="unemployed">বেকার </option>
        <option value="other">অন্যান্য </option>
    </select>
</div>

    </div>
</div>
<div class="question-block">
    <h3>১. আপনার মতে বর্তমানে স্বাস্থ্যসেবার সবচেয়ে বড় সমস্যা কোনটি? <span style="font-size:14px; font-weight: normal;">(একাধিক উত্তর দেওয়া যাবে) </span></h3>

    <div class="options-two-col">

        <!-- LEFT COLUMN (4 items) -->
        <div class="col">
            <label class="option-label">
                <input type="checkbox" name="q1[]" value="চিকিৎসা খরচ বেশি"> চিকিৎসা খরচ বেশি
            </label>

            <label class="option-label">
                <input type="checkbox" name="q1[]" value="আস্থার অভাব"> আস্থার অভাব
            </label>

            <label class="option-label">
                <input type="checkbox" name="q1[]" value="যোগাযোগের অভাব"> যোগাযোগের অভাব
            </label>

            <label class="option-label">
                <input type="checkbox" name="q1[]" value="দীর্ঘ অপেক্ষা"> দীর্ঘ অপেক্ষা
            </label>
        </div>

        <!-- RIGHT COLUMN (3 items + others) -->
        <div class="col">
            <label class="option-label">
                <input type="checkbox" name="q1[]" value="নৈতিকতার অভাব"> নৈতিকতার অভাব
            </label>

            <label class="option-label">
                <input type="checkbox" name="q1[]" value="স্বাস্থ্য সম্পর্কে অজ্ঞতা"> স্বাস্থ্য সম্পর্কে অজ্ঞতা
            </label>

            <!-- Others -->
           <label class="option-label other-option">
    <input type="checkbox" name="q1[]" value="other">

    <span class="other-label">অন্যান্য:</span>

    <input type="text" class="other-input" placeholder="আপনার মতামত লিখুন" style="display:none;">
</label>
        </div>

    </div>
</div>



      <div class="question-block">
    <h3>২. একজন স্বাস্থ্যসেবা প্রদানকারীর কাছ থেকে আপনি সবচেয়ে বেশি কী প্রত্যাশা করেন?</h3>

    <div class="options-two-col">

        <div class="col">
            <label class="option-label">
                <input type="checkbox" name="q2[]" value="ভালোভাবে বুঝিয়ে বলা"> ভালোভাবে বুঝিয়ে বলা
            </label>

            <label class="option-label">
                <input type="checkbox" name="q2[]" value="দ্রুত আরোগ্য"> দ্রুত আরোগ্য
            </label>

            <label class="option-label">
                <input type="checkbox" name="q2[]" value="কম খরচ"> কম খরচ
            </label>
        </div>

        <div class="col">
            <label class="option-label">
                <input type="checkbox" name="q2[]" value="সম্মানজনক আচরণ"> সম্মানজনক আচরণ
            </label>

            <label class="option-label">
                <input type="checkbox" name="q2[]" value="কম পরীক্ষা"> কম পরীক্ষা
            </label>

            <!-- Others -->
            <label class="option-label other-option">
                <input type="checkbox" name="q2[]" value="other">
                <span class="other-label">অন্যান্য:</span>
                <input type="text" class="other-input" placeholder="আপনার মতামত লিখুন" style="display:none;">
            </label>
        </div>

    </div>
</div>


        <div class="question-block">
            <h3>৩. আপনি কোনটি বেশি পছন্দ করেন?</h3>
            <label class="option-label"><input type="radio" name="q3" value="বিস্তারিত"> বিস্তারিত সময় নিয়ে চিকিৎসা</label>
            <label class="option-label"><input type="radio" name="q3" value="দ্রুত"> দ্রুত চিকিৎসা</label>
        </div>


       <div class="question-block">
    <h3>৪. অসুস্থ হলে আপনি প্রথমে কী করেন?</h3>

 <div class="options-two-col">

        <!-- LEFT COLUMN (4 items) -->
        <div class="col">

    <label class="option-label">
        <input type="radio" name="q4" value="অপেক্ষা/উপেক্ষা">
        অপেক্ষা করি / উপেক্ষা করি
    </label>

    <label class="option-label">
        <input type="radio" name="q4" value="ঘরোয়া চিকিৎসা">
        ঘরোয়া চিকিৎসা করি
    </label>

    <label class="option-label">
        <input type="radio" name="q4" value="প্রেসক্রিপশন ছাড়া ফার্মেসি">
        প্রেসক্রিপশন ছাড়া ফার্মেসি থেকে ওষুধ খাই
    </label>

    <label class="option-label">
        <input type="radio" name="q4" value="স্থানীয় ডাক্তার">
        স্থানীয় ডাক্তারের কাছে যাই
    </label>

    <label class="option-label">
        <input type="radio" name="q4" value="হাসপাতাল/ডায়াগনস্টিক">
        হাসপাতাল / ডায়াগনস্টিক সেন্টারে যাই
    </label>

    <label class="option-label">
        <input type="radio" name="q4" value="সরকারি হাসপাতাল">
        সরকারি হাসপাতালে যাই
    </label>

</div>
<div class="col">
    <label class="option-label">
        <input type="radio" name="q4" value="বেসরকারি ক্লিনিক">
        বেসরকারি ক্লিনিকে যাই
    </label>

    <label class="option-label">
        <input type="radio" name="q4" value="ডায়াগনস্টিক সেন্টার">
        ডায়াগনস্টিক সেন্টারে যাই
    </label>

    <label class="option-label">
        <input type="radio" name="q4" value="ফার্মেসি">
        ফার্মেসিতে যাই
    </label>

    <label class="option-label">
        <input type="radio" name="q4" value="কবিরাজ/লোকজ চিকিৎসা">
        কবিরাজ / লোকজ চিকিৎসক
    </label>

    <label class="option-label">
        <input type="radio" name="q4" value="চিকিৎসা নেইনা">
        চিকিৎসা নেইনা
    </label>
</div>
</div>

        <div class="question-block">
    <h3>৫. গত ৬ মাসে আপনি নিচের কোন কোন উপসর্গগুলো অনুভব করেছেন? <span style="font-size:14px; font-weight: normal;">(একাধিক উত্তর দেওয়া যাবে) </span></h3>
<div class="options-two-col">

        <div class="col">
    <label class="option-label">
        <input type="checkbox" name="q5[]" value="বারবার মাথাব্যথা"> বারবার মাথাব্যথা
    </label>

    <label class="option-label">
        <input type="checkbox" name="q5[]" value="বুকের ব্যথা"> বুকের ব্যথা
    </label>

    <label class="option-label">
        <input type="checkbox" name="q5[]" value="শ্বাস নিতে কষ্ট"> শ্বাস নিতে কষ্ট
    </label>

    <label class="option-label">
        <input type="checkbox" name="q5[]" value="জ্বর"> জ্বর
    </label>

    <label class="option-label">
        <input type="checkbox" name="q5[]" value="দীর্ঘদিনের কাশি"> দীর্ঘদিনের কাশি
    </label>

</div>

        <!-- LEFT COLUMN (4 items) -->
        <div class="col">
    <label class="option-label">
        <input type="checkbox" name="q5[]" value="অতিরিক্ত দুর্বলতা / ক্লান্তি"> অতিরিক্ত দুর্বলতা / ক্লান্তি
    </label>

    <label class="option-label">
        <input type="checkbox" name="q5[]" value="ওজন কমা বা বাড়া"> ওজন কমা বা বাড়া
    </label>

    <label class="option-label">
        <input type="checkbox" name="q5[]" value="ঘুমের সমস্যা"> ঘুমের সমস্যা
    </label>

    <label class="option-label">
        <input type="checkbox" name="q5[]" value="কোনোটিই নয়"> কোনোটিই নয়
    </label>

    <!-- Others -->
      <label class="option-label other-option">
    <input type="checkbox" name="q5[]" value="other">

    <span class="other-label">অন্যান্য:</span>

    <input type="text" class="other-input" placeholder="আপনার মতামত লিখুন" style="display:none;">
</label>
</div>
</div>

        <div class="question-block">
            <h3>৬. গত ৬ মাসে আপনি কতবার ডাক্তার দেখিয়েছেন?</h3>
            <label class="option-label"><input type="radio" name="q6" value="0"> ০ বার</label>
            <label class="option-label"><input type="radio" name="q6" value="1-2"> ১–২ বার</label>
            <label class="option-label"><input type="radio" name="q6" value="3-5"> ৩–৫ বার</label>
             <label class="option-label"><input type="radio" name="q6" value="5+"> ৫ বারের বেশি</label>


        </div>

       <div class="question-block">
    <h3>৭. বর্তমানে আপনি কি নিচের কোনো রোগে ভুগছেন? <span style="font-size:14px; font-weight: normal;">(একাধিক উত্তর দেওয়া যাবে) </span></h3>

    <div class="options-two-col">

        <div class="col">

    <label class="option-label">
        <input type="checkbox" name="q7[]" value="ডায়াবেটিস"> ডায়াবেটিস
    </label>

    <label class="option-label">
        <input type="checkbox" name="q7[]" value="উচ্চ রক্তচাপ"> উচ্চ রক্তচাপ
    </label>

    <label class="option-label">
        <input type="checkbox" name="q7[]" value="হৃদরোগ"> হৃদরোগ
    </label>

    <label class="option-label">
        <input type="checkbox" name="q7[]" value="হাঁপানি / শ্বাসকষ্ট"> হাঁপানি / শ্বাসকষ্ট
    </label>

    <label class="option-label">
        <input type="checkbox" name="q7[]" value="গ্যাস্ট্রিক / অ্যাসিডিটি"> গ্যাস্ট্রিক / অ্যাসিডিটি
    </label>

</div>

        <div class="col">
    <label class="option-label">
        <input type="checkbox" name="q7[]" value="জয়েন্ট / হাঁটুব্যথা"> জয়েন্ট / হাঁটুব্যথা
    </label>

    <label class="option-label">
        <input type="checkbox" name="q7[]" value="থাইরয়েড সমস্যা"> থাইরয়েড সমস্যা
    </label>

    <label class="option-label">
        <input type="checkbox" name="q7[]" value="কোনোটিই নয়"> কোনোটিই নয়
    </label>

    <!-- Others -->
     <label class="option-label other-option">
    <input type="checkbox" name="q7[]" value="other">

    <span class="other-label">অন্যান্য:</span>

    <input type="text" class="other-input" placeholder="আপনার মতামত লিখুন" style="display:none;">
</label>
</div>
</div>

        <div class="question-block">
    <h3>৮. আপনি কি নিয়মিত ফল ও শাকসবজি খান?</h3>

    <label class="option-label">
        <input type="radio" name="q8" value="হ্যাঁ, প্রতিদিন">
        হ্যাঁ, প্রতিদিন
    </label>

    <label class="option-label">
        <input type="radio" name="q8" value="মাঝেমাঝে">
        মাঝে মাঝে
    </label>

    <label class="option-label">
        <input type="radio" name="q8" value="খুব কম">
        খুব কম
    </label>
</div>

       <div class="question-block">
    <h3>৯. রাতে আপনি সাধারণত কত ঘণ্টা ঘুমান?</h3>

    <label class="option-label">
        <input type="radio" name="q9" value="৫ ঘণ্টার কম">
        ৫ ঘণ্টার কম
    </label>

    <label class="option-label">
        <input type="radio" name="q9" value="৫-৬ ঘণ্টা">
        ৫–৬ ঘণ্টা
    </label>

    <label class="option-label">
        <input type="radio" name="q9" value="৭-৮ ঘণ্টা">
        ৭–৮ ঘণ্টা
    </label>

    <label class="option-label">
        <input type="radio" name="q9" value="৮ ঘণ্টার বেশি">
        ৮ ঘণ্টার বেশি
    </label>
</div>

       <div class="question-block">
    <h3>১০. কোন কোন বিষয় সম্পর্কে জানতে আপনি সবচেয়ে বেশি আগ্রহী? <span style="font-size:14px; font-weight: normal;">(একাধিক উত্তর দেওয়া যাবে) </span></h3>

 <div class="options-two-col">

        <!-- LEFT COLUMN (4 items) -->
        <div class="col">

    <label class="option-label">
        <input type="checkbox" name="q10[]" value="ডায়াবেটিস ও রক্তচাপ"> ডায়াবেটিস ও রক্তচাপ
    </label>

    <label class="option-label">
        <input type="checkbox" name="q10[]" value="নারীদের স্বাস্থ্য"> নারীদের স্বাস্থ্য
    </label>

    <label class="option-label">
        <input type="checkbox" name="q10[]" value="শিশুদের স্বাস্থ্য"> শিশুদের স্বাস্থ্য
    </label>

    <label class="option-label">
        <input type="checkbox" name="q10[]" value="খাদ্যাভ্যাস ও জীবনধারা"> খাদ্যাভ্যাস ও জীবনধারা
    </label>
</div>
<div class="col">

    <label class="option-label">
        <input type="checkbox" name="q10[]" value="মানসিক স্বাস্থ্য"> মানসিক স্বাস্থ্য
    </label>

    <label class="option-label">
        <input type="checkbox" name="q10[]" value="হৃদরোগ"> হৃদরোগ
    </label>



    <!-- Others -->
   <label class="option-label other-option">
    <input type="checkbox" name="q10[]" value="other">

    <span class="other-label">অন্যান্য:</span>

    <input type="text" class="other-input" placeholder="আপনার মতামত লিখুন" style="display:none;">
</label>
</div>
</div>
       <div class="question-block">
    <h3>১১. আপনি কি নিয়মিত স্বাস্থ্য পরীক্ষা (Check-up) করেন?</h3>

    <label class="option-label">
        <input type="radio" name="q11" value="হ্যাঁ, নিয়মিত">
        হ্যাঁ, নিয়মিত
    </label>

    <label class="option-label">
        <input type="radio" name="q11" value="মাঝে মাঝে">
        মাঝে মাঝে
    </label>

    <label class="option-label">
        <input type="radio" name="q11" value="কখনো না">
        কখনো না
    </label>
</div>
        <div class="question-block" style="border:none;">
    <h3>১২. আপনি কোন ধরনের স্বাস্থ্য প্যাকেজে আগ্রহী?</h3>

    <label class="option-label">
        <input type="radio" name="q12" value="কম খরচে Basic Check-up">
        কম খরচে Basic Check-up
    </label>

    <label class="option-label">
        <input type="radio" name="q12" value="ডায়াবেটিস/প্রেসার প্যাকেজ">
        ডায়াবেটিস / প্রেসার প্যাকেজ
    </label>

    <label class="option-label">
        <input type="radio" name="q12" value="মা ও শিশু স্বাস্থ্য">
        মা ও শিশু স্বাস্থ্য
    </label>

    <label class="option-label">
        <input type="radio" name="q12" value="ফুল বডি চেকআপ">
        ফুল বডি চেকআপ
    </label>
</div>

        <div class="btn-container">
            <button type="submit">Submit Now</button>
        </div>
    </form>
</div>

</body>

</html>

<script>
document.querySelectorAll(".other-option").forEach(option => {
    const checkbox = option.querySelector("input[type='checkbox']");
    const text = option.querySelector(".other-input");
    const label = option.querySelector(".other-label");

    checkbox.addEventListener("change", function () {
        if (this.checked) {
            label.style.display = "none";   // ✅ hide "অন্যান্য:"
            text.style.display = "block";   // show input
            text.focus();
        } else {
            label.style.display = "inline"; // show back
            text.style.display = "none";
            text.value = "";
        }
    });

    // Submit handling
    document.querySelector("form").addEventListener("submit", function () {
        if (checkbox.checked) {
            checkbox.value = text.value.trim() !== ""
                ? text.value
                : "অন্যান্য";
        }
    });
});
</script>

<style>
    /* Personal Info Styling */
.personal-info {
    background: #f8fbff;
    border: 1px solid #e1e8ef;
    border-radius: 6px;
    padding: 20px;
}

/* Grid layout */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

/* Full width row */
.full-width {
    grid-column: span 2;
}

/* Form group */
.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: #2c3e50;
}

.form-group input[type="text"] {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccd6dd;
    border-radius: 4px;
    font-size: 14px;
    transition: 0.2s;
}

.form-group input[type="number"] {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccd6dd;
    border-radius: 4px;
    font-size: 14px;
    transition: 0.2s;
}

/* Focus effect */
.form-group input[type="text"]:focus {
    border-color: #004b87;
    outline: none;
    box-shadow: 0 0 4px rgba(0,75,135,0.2);
}

/* Gender radio group */
.gender-group {
    display: flex;
    gap: 30px;
    margin-top: 5px;
}

.gender-group label {
    font-weight: normal;
    cursor: pointer;
}

/* Responsive */
@media (max-width: 600px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .full-width {
        grid-column: span 1;
    }
}

.options-two-col {
    display: flex;
    gap: 50px;
}

.col {
    flex: 1;
}

.option-label {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 8px;
}

.other-row input[type="text"] {
    flex: 1;
    padding: 6px;
    border: 1px solid #ccc;
    border-radius: 4px;
    display: none;
}

/* responsive */
@media (max-width: 768px) {
    .options-two-col {
        flex-direction: column;
    }
}

    .form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
}

.form-control {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    background: #fff;
}
</style>



