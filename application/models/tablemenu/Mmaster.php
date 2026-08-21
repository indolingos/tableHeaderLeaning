<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

	function data(){
		$datatables = new Datatables(new CodeigniterAdapter);
 
        $datatables->query(
			"SELECT i_menu, e_menu, i_parent, e_folder, e_database
			FROM public.tm_menu WHERE e_folder <> '#' 
			AND f_status = TRUE AND length(e_database) > 0
			ORDER BY 1"
		);

        return $datatables->generate();
	}
}

/* End of file Mmaster.php */
