<?php
/**
 * extension_attributes module class
 *
 * @package munkireport
 * @author tuxudo
 **/
class Extension_attributes_controller extends Module_controller
{

    /*** Protect methods with auth! ****/
    public function __construct()
    {
        // Store module path
        $this->module_path = dirname(__FILE__);
    }

    /**
    * Default method
    *
    * @author AvB
    **/
    public function index()
    {
        echo "You've loaded the extension_attributes module!";
    }

    /**
    * Get attribute data for widget
    *
    * @param string $attribute
    **/
    public function attributesWidget($attribute = '')
    {
        // Protect this handler
        if (! $this->authorized()) {
            redirect('auth/login');
        }
        $attribute = rawurldecode($attribute);

        // Handle empty attribute case
        if (empty($attribute)) {
            // No specific attribute requested - show summary of all attributes
            $sql = "SELECT COUNT(*) AS count, displayname AS result 
                        FROM extension_attributes
                        LEFT JOIN reportdata USING (serial_number)
                        ".get_machine_group_filter()."
                        GROUP BY displayname
                        ORDER BY displayname DESC";

            $obj = new View();
            $queryobj = new Extension_attributes_model();
            $obj->view('json', array('msg' => current(array('msg' => $queryobj->query($sql)))));
            return;
        }

        // Detect wildcard character and sanitize appropriately
        $has_wildcards = preg_match('/[_%]/', $attribute);
        
        if ($has_wildcards) {
            // For LIKE queries, allow % and _ wildcards, spaces, but escape dangerous chars
            $attribute = preg_replace("/[^A-Za-z0-9_\-% ]+/", '', $attribute);
            
            // Use safe LIKE query construction
            $sql = "SELECT COUNT(*) AS count, result 
                        FROM extension_attributes
                        LEFT JOIN reportdata USING (serial_number)
                        ".get_machine_group_filter()."
                        AND displayname LIKE ?
                        GROUP BY result
                        ORDER BY result DESC";
        } else {
            // For exact matches, allow spaces but remove other dangerous chars
            $attribute = preg_replace("/[^A-Za-z0-9_\- ]+/", '', $attribute);
            
            // Use safe exact match query construction
            $sql = "SELECT COUNT(*) AS count, result 
                        FROM extension_attributes
                        LEFT JOIN reportdata USING (serial_number)
                        ".get_machine_group_filter()."
                        AND displayname = ?
                        GROUP BY result
                        ORDER BY result DESC";
        }

        $obj = new View();
        $queryobj = new Extension_attributes_model();
        $obj->view('json', array('msg' => current(array('msg' => $queryobj->query($sql, [$attribute])))));
    }

    /**
    * Retrieve data in json format
    *
    * @return void
    * @author tuxudo
    **/
    public function get_tab_data($serial_number = '')
    {
        // Sanitize input - fix regex pattern and validate
        $serial_number = preg_replace("/[^A-Za-z0-9_\-]+/", '', $serial_number);
        
        if (empty($serial_number)) {
            $obj = new View();
            $obj->view('json', array('msg' => []));
            return;
        }

        $obj = new View();
        
        // Use parameterized query to prevent SQL injection
        $sql = "SELECT displayname, result
                    FROM extension_attributes 
                    LEFT JOIN reportdata USING (serial_number)
                    ".get_machine_group_filter()."
                    AND serial_number = ?";

        $queryobj = new Extension_attributes_model();
        $obj->view('json', array('msg' => current(array('msg' => $queryobj->query($sql, [$serial_number])))));
    }
} // END class Extension_attributes_controller