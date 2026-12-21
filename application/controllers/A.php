<?php

class A extends CI_Controller{
        
    public function up()
    {
        return '';
        
        $CI =& get_instance();
    
        try {
            // Load JSON data
            $json = @file_get_contents('https://medimine.com.bd/uploads/ajson/pathology_charge.json');
            if ($json === false) {
                throw new Exception("Failed to fetch JSON file from URL.");
            }
    
            $data = json_decode($json, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception("JSON decode error: " . json_last_error_msg());
            }
    
            foreach ($data as $index => $item) {
                
                try {
                    $chargeTypeName = trim($item['Charge Category'] ?? '');
                    $unitName = trim($item['Unit'] ?? '');
                    $name = trim($item['Name'] ?? '');
                    $standardCharge = floatval($item['Standard Charge ($)'] ?? 0);
    
                    if ($name === '') {
                        throw new Exception("Missing 'name' field in record index: {$index}");
                    }
                    
                    // echo "<pre>";
                    // print_r([
                    //     $chargeTypeName,    
                    //     $unitName,    
                    //     $name,    
                    //     $standardCharge,    
                    // ]);exist();
    
                    // Fetch related IDs
                    $chargeCategory = $CI->db->get_where('charge_categories', ['name' => $chargeTypeName])->row();
                    $chargeUnit = $CI->db->get_where('charge_units', ['unit' => $unitName])->row();
    
                    $charge_category_id = isset($chargeCategory->id) ? $chargeCategory->id : null;
                    $charge_unit_id = isset($chargeUnit->id) ? $chargeUnit->id : null;
                    $tax_category_id = 1;
                    
                    // Skip if charge already exists
                    $exists = $CI->db->get_where('charges', ['name' => $name])->num_rows();
                    
                    // echo "<pre>";
                    // print_r([
                    //     $charge_category_id,    
                    //     $charge_unit_id,    
                    //     $tax_category_id,    
                    //     $exists,    
                    // ]);exist();
    
                    if ($exists < 1) {
                        // Insert new record
                        $insertData = [
                            'charge_category_id' => $charge_category_id,
                            'tax_category_id'    => $tax_category_id,
                            'charge_unit_id'     => $charge_unit_id,
                            'name'               => $name,
                            'standard_charge'    => $standardCharge,
                            'date'               => date('Y-m-d'),
                            'description'        => '',
                            'status'             => 'active',
                            'created_at'         => date('Y-m-d H:i:s'),
                            'updated_at'         => date('Y-m-d H:i:s'),
                        ];
        
                        $CI->db->insert('charges', $insertData);
        
                        echo "Inserted new charge: {$name}\n";
                    }
                    
                } catch (Exception $e) {
                    // Log error for this item but continue processing others
                    log_message('error', "Error processing record {$index}: " . $e->getMessage());
                    echo "❌ Error in record {$index}: " . $e->getMessage() . "\n";
                    continue;
                }
            }
        } catch (Exception $e) {
            // Catch outer-level errors (e.g., file or JSON issues)
            log_message('error', "Migration failed: " . $e->getMessage());
            echo "❌ Migration failed: " . $e->getMessage() . "\n";
        }
    }
    
    public function up_pathologies()
    {
        $CI =& get_instance();
    
        try {
            // Load JSON data
            $json = @file_get_contents('https://medimine.com.bd/uploads/ajson/pathologies.json');
            if ($json === false) {
                throw new Exception("Failed to fetch JSON file from URL.");
            }
    
            $data = json_decode($json, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception("JSON decode error: " . json_last_error_msg());
            }
    
            foreach ($data as $index => $item) {
                
                try {
                    $test_name =        trim($item['Test Name'] ?? '');
                    $short_name =       trim($item['Short Name'] ?? '');
                    $test_type =        trim($item['Test Type'] ?? '');
                    $category =         trim($item['Category'] ?? '');
                    $sub_category =     trim($item['Sub Category'] ?? '');
                    $method =           trim($item['Method'] ?? '');
                    $report_days =      trim($item['Report Days'] ?? '');
                    $charge_category =  trim($item['Charge Category'] ?? '');
                    $charge_name =      trim($item['Charge Name'] ?? '');
                    
                    $parameter  = trim($item['Test Parameter Name'] ?? '');
                    $charge     = floatval($item['Charge ($)'] ?? 0);
                    $amount     = floatval($item['Amount ($)'] ?? 0);
                    
                    // Skip if charge already exists
                    $exists = $CI->db->get_where('pathology', ['test_name' => $test_name])->num_rows();
                    
                    
                    $pathology_category_id =  $this->pathology_cat($category);
                    $charge_id = $this->get_charge_id($charge_category, $charge_category, $amount);
                    
                    $insertData = [
                        'test_name'                     => $test_name,
                        'short_name'                    => $short_name,
                        'test_type'                     => $test_type,
                        'pathology_category_id'         => $pathology_category_id,
                        // 'unit'         => '',
                        'sub_category'                  => $sub_category,
                        'report_days'                   => $report_days,
                        'method'                        => $method,
                        'charge_id'                     => $charge_id,
                        
                        'created_at'                    => date('Y-m-d H:i:s'),
                        'updated_at'                    => date('Y-m-d H:i:s'),
                    ];
                    
                    // echo "<pre>";
                    // print_r([
                    //     $pathology_category_id,    
                    //     $charge_id,   
                    //     $insertData
                    // ]);exist();
                    
                    if ($exists < 1) {
                        // Insert new record
                        $CI->db->insert('pathology', $insertData);
        
                        echo "Inserted new charge: {$name}\n";
                    }
                    
                } catch (Exception $e) {
                    echo "❌ Error in record {$index}: " . $e->getMessage() . "\n";
                    exit();
                }
            }
        } catch (Exception $e) {
            echo "❌ Migration failed: " . $e->getMessage() . "\n";
            exit();
        }
    }
    
    public function pathology_cat($category_name){
        if ($category_name !== '') {
            $pcat = $this->db->get_where('pathology_category', ['category_name' => $category_name])->row();
        
            if ($pcat) {
                $cat_id = $pcat->id;
            } else {
                $this->db->insert('pathology_category', [
                    'category_name' => $category_name,
                    'created_at'    => date('Y-m-d H:i:s'),
                    'updated_at'    => date('Y-m-d H:i:s')
                ]);
                $cat_id = $this->db->insert_id();
            }
        } else {
            $cat_id = null;
        }
        
        return $cat_id;
    }
    
    public function get_charge_id($charge_name, $charge_category, $standard_charge){
        $charge_cat_id =  $this->get_charge_category_id($charge_category);
        
        if ($charge_name !== '') {
            $pcat = $this->db->get_where('charges', ['name' => $charge_name])->row();
            
            if ($pcat) {
                $cat_id = $pcat->id;
            } else {
                $this->db->insert('charges', [
                    'name' => $charge_name,
                    'charge_category_id' => $charge_cat_id,
                    'tax_category_id' => 1,
                    'charge_unit_id' => 2,
                    'standard_charge' => $standard_charge,
                    
                    'date' => date('Y-m-d'),
                    'status' => 'active', 
                    'created_at'    => date('Y-m-d H:i:s'),
                    'updated_at'    => date('Y-m-d H:i:s')
                ]);
                $cat_id = $this->db->insert_id();
                
                // if ($this->db->affected_rows() > 0) {
                //     echo "Insert successful. ID: " . $this->db->insert_id();
                // } else {
                //     // Show database error
                //     $error = $this->db->error();
                //     echo "insert failed: " . $error['message'] . "\n";
                //     echo "Error Code: " . $error['code'] . "\n";
                //     echo "Query: " . $this->db->last_query() . "\n";
                // }
                // echo "<pre>";
                // print_r([
                //     $cat_id
                // ]); exist();
            }
            
        } else {
            $cat_id = null;
        }
        return $cat_id;
    }
    
    public function get_charge_category_id($category_name)
    {
        // Ensure input is valid
        $category_name = trim($category_name);
        if ($category_name === '') {
            return null;
        }
    
        // 1️⃣ Check if category already exists
        $query = $this->db->get_where('charge_categories', ['name' => $category_name]);
        $row = $query->row();
    
        if ($row) {
            // Exists → return id
            return $row->id;
        }
    
        // 2️⃣ Create new category
        $insert_data = [
            'charge_type_id' => 4,          // pathology
            'name'           => $category_name,
            'description'    => '',
            'short_code'     => '',
            'is_default'     => '',
            'created_at'     => date('Y-m-d H:i:s'),
            'updated_at'     => date('Y-m-d H:i:s'),
        ];
    
        $this->db->insert('charge_categories', $insert_data);
    
        // 3️⃣ Return new ID (or null if failed)
        if ($this->db->affected_rows() > 0) {
            return $this->db->insert_id();
        } else {
            $error = $this->db->error();
            log_message('error', 'Failed to insert charge category: ' . $error['message']);
            return null;
        }
    }
}