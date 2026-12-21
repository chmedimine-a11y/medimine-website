<?php
// Run with: php tests/investment_plan_test.php
// This suite does not connect to the database or create applicant accounts.
define('BASEPATH', dirname(__DIR__) . '/system/');
require dirname(__DIR__) . '/application/libraries/Investment_plan.php';
$plan = new Investment_plan();
$checks = 0;
function check_preference($input, $valid) {
    global $plan, $checks;
    $result = $plan->validate($input);
    if (isset($result['data']) !== $valid) {
        throw new RuntimeException('Unexpected validation result: ' . json_encode(array($input, $result)));
    }
    $checks++;
    return $result;
}
foreach ($plan->options() as $type => $option) {
    $periods = $option['periods'] ?: array('18 Months');
    $amounts = $option['amounts'] ?: array('1234.56');
    foreach ($periods as $period) {
        foreach ($amounts as $amount) {
            foreach (!empty($option['risk']) ? array('25', '50', '100') : array('') as $risk) {
                $input = array('investment_type' => $type, 'investment_period' => $period,
                    'interested_amount' => (string) $amount, 'risk_percent' => $risk,
                    'deposit_frequency' => 'Monthly', 'scheme_name' => 'Healthcare scheme');
                $result = check_preference($input, true);
                if ($result['data']['amount_unit'] !== 'BDT' || (float) $result['data']['interested_amount'] !== (float) $amount) {
                    throw new RuntimeException('Amount or unit changed.');
                }
            }
        }
    }
}
$fixed = array('investment_type' => 'Fixed term', 'investment_period' => '2 Years', 'interested_amount' => '200000', 'risk_percent' => '50');
foreach (array('investment_type' => 'Angel Investment', 'investment_period' => '3 Years', 'interested_amount' => '250000', 'risk_percent' => '75') as $key => $bad) {
    check_preference(array_merge($fixed, array($key => $bad)), false);
}
foreach (array('0', '-100', '1e5', 'NaN', '10000000000000', '100000.001', '1-5 Lakh', '', array('200000')) as $bad) {
    check_preference(array_merge($fixed, array('interested_amount' => $bad)), false);
}
foreach (array('investment_type', 'investment_period', 'risk_percent', 'scheme_name', 'deposit_frequency') as $key) {
    check_preference(array_merge($fixed, array($key => array('bad'))), false);
}
$custom = array('investment_type' => 'Social responsibility payment', 'investment_period' => 'On request / with permission',
    'interested_amount' => '1234.56', 'deposit_frequency' => 'Custom');
check_preference($custom, true);
check_preference(array_merge($custom, array('deposit_frequency' => 'Monthly')), false);
check_preference(array_merge($custom, array('deposit_frequency' => 'Weekly')), false);
$health = array_merge($custom, array('investment_type' => 'Advanced health deposit', 'investment_period' => 'Cash out anytime for a health need'));
check_preference($health, true);
check_preference(array_merge($health, array('deposit_frequency' => 'Monthly')), true);
$scheme = array('investment_type' => 'As per scheme', 'investment_period' => '18 Months', 'interested_amount' => '1234.56', 'scheme_name' => 'Healthcare scheme');
check_preference($scheme, true);
check_preference(array_merge($scheme, array('scheme_name' => '')), false);
check_preference(array_merge($scheme, array('investment_period' => '')), false);
check_preference(array_merge($scheme, array('scheme_name' => str_repeat('a', 256))), false);
$result = check_preference(array_merge($fixed, array('scheme_name' => 'stale', 'deposit_frequency' => 'Custom')), true);
if ($result['data']['scheme_name'] !== null || $result['data']['deposit_frequency'] !== 'One-time') {
    throw new RuntimeException('Irrelevant fields were retained.');
}
echo "$checks investment preference validation checks passed.\n";
