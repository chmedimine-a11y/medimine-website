<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Investment_plan {
    public function options() {
        $monthly = array(1000, 2000, 5000, 10000, 15000, 20000, 30000, 40000, 50000);
        $options = array();
        foreach (array('Branch investment' => 1000000, 'Branch adviser' => 2000000,
            'Company shareholder' => 2000000, 'Company adviser' => 5000000) as $name => $amount) {
            $options[$name] = array('category' => 'Permanent asset', 'periods' => array('Permanent asset'),
                'amounts' => array($amount), 'frequency' => 'One-time');
        }
        $options['Monthly DPS module'] = array('category' => 'Monthly savings',
            'periods' => array('3 Years', '5 Years', '10 Years'), 'amounts' => $monthly, 'frequency' => 'Monthly', 'risk' => true);
        $options['Fixed term'] = array('category' => 'Short-term investment',
            'periods' => array('1 Year', '2 Years', '5 Years'), 'amounts' => array(100000, 200000, 500000, 1000000, 2000000, 5000000),
            'frequency' => 'One-time', 'risk' => true);
        $options['As per scheme'] = array('category' => 'Scheme investment', 'periods' => array(),
            'amounts' => array(), 'frequency' => 'As per scheme', 'scheme' => true);
        $options['Advanced health deposit'] = array('category' => 'Healthcare deposit',
            'periods' => array('Cash out anytime for a health need'), 'amounts' => array(), 'flexible' => true);
        $options['Social responsibility payment'] = array('category' => 'Social responsibility',
            'periods' => array('On request / with permission'), 'amounts' => $monthly, 'flexible' => true);
        return $options;
    }

    // Validate against the same options used by the form; never trust browser filtering.
    public function validate($input) {
        $options = $this->options();
        foreach (array('investment_type', 'investment_period', 'interested_amount', 'deposit_frequency', 'risk_percent', 'scheme_name') as $key) {
            if (isset($input[$key]) && !is_scalar($input[$key])) {
                return array('error' => 'Invalid investment preferences.');
            }
        }
        $type = isset($input['investment_type']) ? $input['investment_type'] : '';
        if (!isset($options[$type])) return array('error' => 'Please select a valid investment type.');
        $plan = $options[$type];
        $period = trim(isset($input['investment_period']) ? $input['investment_period'] : '');
        $scheme = trim(isset($input['scheme_name']) ? $input['scheme_name'] : '');
        if (!empty($plan['scheme'])) {
            if ($scheme === '' || strlen($scheme) > 255 || $period === '' || strlen($period) > 255) {
                return array('error' => 'Enter the scheme name and its investment period (maximum 255 characters each).');
            }
        } elseif (!in_array($period, $plan['periods'], true)) {
            return array('error' => 'Please select an investment period offered by this plan.');
        }
        $frequency = isset($plan['frequency']) ? $plan['frequency'] : (isset($input['deposit_frequency']) ? $input['deposit_frequency'] : '');
        if (!empty($plan['flexible']) && !in_array($frequency, array('Monthly', 'Custom'), true)) {
            return array('error' => 'Please select monthly deposit or custom amount.');
        }
        $amount = isset($input['interested_amount']) ? (string) $input['interested_amount'] : '';
        if (!preg_match('/^[0-9]{1,13}(\.[0-9]{1,2})?$/D', $amount) || (float) $amount <= 0) {
            return array('error' => 'Enter a positive amount with no more than two decimal places.');
        }
        if (!empty($plan['amounts']) && $frequency !== 'Custom' && !in_array((float) $amount, $plan['amounts'])) {
            return array('error' => 'Please select an amount offered by this plan.');
        }
        $risk = null;
        if (!empty($plan['risk'])) {
            $risk = isset($input['risk_percent']) ? (string) $input['risk_percent'] : '';
            if (!in_array($risk, array('25', '50', '100'), true)) return array('error' => 'Please select risk taken: 25%, 50%, or 100%.');
        }
        return array('data' => array('investment_type' => $type, 'investment_period' => $period,
            'interested_amount' => $amount, 'currency' => 'BDT', 'amount_unit' => 'BDT',
            'deposit_frequency' => $frequency, 'risk_percent' => $risk,
            'scheme_name' => !empty($plan['scheme']) ? $scheme : null));
    }
}
