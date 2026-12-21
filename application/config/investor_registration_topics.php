<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Editorial descriptions; amounts, periods and validation come from Investment_plan.
$config['investor_registration_topics'] = array(
    'Branch investment' => array(
        'slug' => 'branch-investment',
        'summary' => 'Explore permanent asset participation focused on a Medimine branch. Choose your preferred branch and register your interest in its healthcare development.',
        'requirements' => array(
            'Choose the branch you wish to participate in and the Branch investment category.',
            'Select the listed one-time contribution and Permanent asset period.'
        ),
        'benefits' => array(
            'Focus your proposed participation on a branch of your choice.',
            'Use a defined contribution amount when discussing your application.',
            'Explore ongoing asset participation rather than a fixed-duration savings plan.'
        ),
        'terms' => array(
            'The application classifies this option as a permanent asset with a one-time contribution.',
            'The plan does not specify an ownership percentage, profit distribution or guaranteed return. Confirm these in the branch agreement.',
            'Confirm asset allocation, transfer and exit arrangements for the selected branch before making a commitment.'
        ),
        'faqs' => array(
            array('question' => 'Can I choose a specific branch?', 'answer' => 'Yes. Select your preferred branch from the branches available in the application.'),
            array('question' => 'Does submitting the form give me ownership?', 'answer' => 'No. The form records a pending application. Any ownership rights or asset allocation need to be set out in an agreement with Medimine.'),
            array('question' => 'Is there a fixed maturity date?', 'answer' => 'The available period is Permanent asset. The form does not list a fixed maturity date; discuss transfer and exit terms with Medimine.')
        )
    ),
    'Branch adviser' => array(
        'slug' => 'branch-adviser',
        'summary' => 'Register interest in the branch adviser category, combining a branch-focused application with permanent asset participation.',
        'requirements' => array(
            'Select the branch you would like to be associated with and choose Branch adviser.',
            'Use the listed one-time contribution and Permanent asset period. You may describe your experience in the optional biography field.'
        ),
        'benefits' => array(
            'Express interest in an adviser category linked to a preferred branch.',
            'Introduce your professional background and the contribution you would like to make.',
            'Use the permanent asset category as a starting point for discussing longer-term participation.'
        ),
        'terms' => array(
            'Selecting Branch adviser does not itself appoint you to an advisory position.',
            'Responsibilities, decision-making authority, remuneration and any asset rights must be confirmed in the relevant agreement.',
            'No return rate, profit distribution or exit arrangement is specified in the application options.'
        ),
        'faqs' => array(
            array('question' => 'How is this different from Branch investment?', 'answer' => 'Branch adviser is a separate permanent asset category with its own listed contribution amount. Its advisory responsibilities and rights must be discussed with Medimine.'),
            array('question' => 'Where can I share my experience?', 'answer' => 'Use the optional Brief Biography / Notes field to describe your background and partnership interests.'),
            array('question' => 'Is the adviser role confirmed after submission?', 'answer' => 'No. Submission records your interest. Appointment details and responsibilities require separate confirmation.')
        )
    ),
    'Company shareholder' => array(
        'slug' => 'company-shareholder',
        'summary' => 'Explore company-level participation through Medimine’s shareholder application category, with a listed one-time contribution under permanent assets.',
        'requirements' => array(
            'Choose Company shareholder and select a preferred branch in the application.',
            'Select the listed contribution amount and Permanent asset period.'
        ),
        'benefits' => array(
            'Express an interest in company-level shareholder participation.',
            'Review a defined contribution amount before starting discussions.',
            'Provide your contact details and background for consideration of your proposed participation.'
        ),
        'terms' => array(
            'The category name does not establish a share allotment or shareholder status when you submit the form.',
            'Share quantity, ownership percentage, voting rights and dividend arrangements are not specified in the application and require written confirmation.',
            'Confirm any transfer, dilution and exit provisions in the final agreement.'
        ),
        'faqs' => array(
            array('question' => 'How many shares does the listed amount provide?', 'answer' => 'The application lists a contribution amount, but not a share quantity or ownership percentage. Request those details from Medimine.'),
            array('question' => 'Are dividends guaranteed?', 'answer' => 'No guaranteed dividends or return rate are stated in the available plan. Any distribution arrangements must be established separately.'),
            array('question' => 'Why does this category also ask for a branch?', 'answer' => 'A branch preference is required for every application. Selecting a branch does not define the company share rights you may later agree to.')
        )
    ),
    'Company adviser' => array(
        'slug' => 'company-adviser',
        'summary' => 'Explore the company adviser category for proposed company-level involvement under Medimine’s permanent asset participation options.',
        'requirements' => array(
            'Choose Company adviser and provide the branch preference requested by the application.',
            'Select the listed one-time contribution and Permanent asset period. Add relevant experience in the optional notes if you wish.'
        ),
        'benefits' => array(
            'Register interest in a company-level adviser category.',
            'Present the experience and perspective you would like to contribute.',
            'Discuss permanent asset participation using the category’s defined contribution amount.'
        ),
        'terms' => array(
            'The application does not confirm an appointment, board position or management authority.',
            'Advisory duties, remuneration, asset rights and any profit participation require a separate agreement.',
            'Confirm the duration of any advisory appointment and the transfer or exit terms for asset participation; these are not specified by the form.'
        ),
        'faqs' => array(
            array('question' => 'Is Company adviser the same as Company shareholder?', 'answer' => 'No. They are separate application categories with different listed amounts. Their respective rights and responsibilities must be confirmed with Medimine.'),
            array('question' => 'Will I be appointed when I submit?', 'answer' => 'No. The application records a pending expression of interest and does not grant an advisory appointment.'),
            array('question' => 'Can I describe how I would contribute?', 'answer' => 'Yes. The optional biography field allows you to share relevant experience and your partnership interests.')
        )
    ),
    'Monthly DPS module' => array(
        'slug' => 'monthly-dps',
        'summary' => 'Plan regular monthly contributions with a choice of deposit amounts and multi-year periods. Review the available selections before choosing your preferences.',
        'requirements' => array(
            'Choose a monthly deposit from the listed amounts and select an available investment period.',
            'Select a risk preference and ask Medimine how it applies to the DPS arrangement.'
        ),
        'benefits' => array(
            'Choose from several monthly contribution amounts to suit your proposed budget.',
            'Compare different multi-year periods before applying.',
            'Record your amount, duration and risk preference together in one application.'
        ),
        'terms' => array(
            'The selected amount represents a monthly contribution, rather than the total contribution over the full period.',
            'The plan does not specify a maturity value, return rate or capital guarantee.',
            'Confirm deposit due dates, missed-payment treatment, early withdrawal and settlement arrangements with Medimine.'
        ),
        'faqs' => array(
            array('question' => 'Is the amount monthly or a one-time payment?', 'answer' => 'For Monthly DPS module, the selected amount is a monthly deposit.'),
            array('question' => 'What periods are available?', 'answer' => 'The application offers 3-year, 5-year and 10-year periods.'),
            array('question' => 'What will I receive at maturity?', 'answer' => 'A maturity amount is not specified in the available plan. Request the final payout and risk terms from Medimine before committing.')
        )
    ),
    'Fixed term' => array(
        'slug' => 'fixed-term',
        'summary' => 'Explore a one-time contribution for a selected term. Compare the available amounts and periods, then record your preferred combination.',
        'requirements' => array(
            'Choose one of the listed contribution amounts and investment periods.',
            'Select the required risk preference and confirm its meaning for your chosen term.'
        ),
        'benefits' => array(
            'Choose a defined investment duration from the available terms.',
            'Compare several one-time contribution amounts.',
            'Specify your proposed amount, duration and risk preference before discussing the agreement.'
        ),
        'terms' => array(
            'The contribution mode listed for Fixed term is One-time.',
            'The application does not state a return rate, payout schedule or guaranteed maturity amount.',
            'Confirm early exit, renewal, settlement and any fees in the final fixed-term agreement.'
        ),
        'faqs' => array(
            array('question' => 'Which terms can I choose?', 'answer' => 'The application offers 1-year, 2-year and 5-year terms.'),
            array('question' => 'Is a monthly payment required?', 'answer' => 'The listed contribution mode is One-time. Monthly contributions belong to a different category.'),
            array('question' => 'Can I exit before the term ends?', 'answer' => 'Early-exit conditions are not specified in the application. Confirm the applicable process and terms with Medimine.')
        )
    ),
    'As per scheme' => array(
        'slug' => 'scheme',
        'summary' => 'Apply for a specific scheme discussed with Medimine by entering its name, contribution amount and period in the application.',
        'requirements' => array(
            'Enter the name of the scheme you wish to apply for.',
            'Enter the scheme period and a positive contribution amount in BDT.',
            'Confirm the scheme’s availability and details with Medimine before applying.'
        ),
        'benefits' => array(
            'Identify the particular scheme your application relates to.',
            'Enter scheme-specific amounts and periods instead of using a preset list.',
            'Keep the scheme name and your proposed preferences together for review.'
        ),
        'terms' => array(
            'The form accepts a scheme name, period and amount; it does not publish a catalogue of approved schemes.',
            'Eligibility, benefits, contribution schedule and any returns depend on the identified scheme and require confirmation.',
            'Request the scheme’s written terms, including charges, cancellation and settlement provisions.'
        ),
        'faqs' => array(
            array('question' => 'Where do I find a scheme name?', 'answer' => 'Ask Medimine for the available scheme information, then enter the name of the scheme you intend to apply for.'),
            array('question' => 'Can I enter a custom period and amount?', 'answer' => 'Yes. This category provides fields for the scheme period and a positive amount in BDT. Those entries still need to match the intended scheme.'),
            array('question' => 'Are the same benefits available for every scheme?', 'answer' => 'The application does not specify common financial benefits for all schemes. Review the terms of the particular scheme with Medimine.')
        )
    ),
    'Advanced health deposit' => array(
        'slug' => 'health-deposit',
        'summary' => 'Set aside a proposed contribution for healthcare needs using a monthly deposit or custom amount. Explore the health-related access option before applying.',
        'requirements' => array(
            'Choose Monthly deposit or Custom amount as your payment mode.',
            'Enter a positive contribution amount in BDT and select a preferred branch.'
        ),
        'benefits' => array(
            'Organize a contribution around a healthcare need.',
            'Choose a monthly or custom contribution mode.',
            'The listed plan includes cash out for a health need; discuss how this access works with Medimine.'
        ),
        'terms' => array(
            'The listed period is “Cash out anytime for a health need.” Confirm the request procedure, processing time and any conditions with Medimine.',
            'The plan does not specify interest, investment returns, insurance cover or a healthcare discount.',
            'Confirm how deposits, eligible healthcare needs and any unused balance will be handled.'
        ),
        'faqs' => array(
            array('question' => 'Can I choose a monthly deposit?', 'answer' => 'Yes. Both Monthly deposit and Custom amount modes are available, with an amount entered in BDT.'),
            array('question' => 'When can I access the deposit?', 'answer' => 'The listed option states cash out anytime for a health need. Ask Medimine to confirm the procedure and conditions before contributing.'),
            array('question' => 'Does this provide insurance coverage?', 'answer' => 'Insurance coverage is not specified by this deposit option. Discuss the actual healthcare arrangements with Medimine.')
        )
    ),
    'Social responsibility payment' => array(
        'slug' => 'social-responsibility',
        'summary' => 'Express an interest in supporting treatment for a person selected by you, through a monthly or custom contribution arrangement.',
        'requirements' => array(
            'Choose Monthly deposit or Custom amount as your payment mode.',
            'Select a listed amount for Monthly mode, or enter your own positive amount for Custom mode.',
            'Discuss the person you wish to support and the treatment request or permission process with Medimine.'
        ),
        'benefits' => array(
            'Direct your proposed contribution toward someone’s healthcare needs.',
            'Choose between listed monthly amounts and a custom contribution.',
            'Explore treatment support on request or with permission, as described by the plan.'
        ),
        'terms' => array(
            'The plan describes treatment for a person selected by you, on request or with permission.',
            'Confirm beneficiary details, authorization, treatment arrangements and how contributions are used with Medimine.',
            'The available plan does not state an investment return, tax benefit, refund process or treatment guarantee.'
        ),
        'faqs' => array(
            array('question' => 'Can I choose the person I wish to support?', 'answer' => 'The plan describes treatment for a person selected by you. Confirm beneficiary details and the request or permission process with Medimine.'),
            array('question' => 'Can I contribute a custom amount?', 'answer' => 'Yes. Choose Custom amount to enter a positive amount in BDT. Monthly mode provides the listed deposit amounts.'),
            array('question' => 'Does submission arrange treatment immediately?', 'answer' => 'No. The form records your application. Treatment arrangements and the use of contributions require confirmation with Medimine.')
        )
    )
);
