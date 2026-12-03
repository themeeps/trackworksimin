<?php
class PerPage {
	public $perpage;
	
	function __construct() {
		$this->perpage = 10;
	}

    
                    // <li class="page-item disabled">
                    // <a class="page-link">Previous</a>
                    // </li>
                    // <li class="page-item"><a class="page-link" href="#">1</a></li>
                    // <li class="page-item"><a class="page-link" href="#">2</a></li>
                    // <li class="page-item"><a class="page-link" href="#">3</a></li>
                    // <li class="page-item">
                    // <a class="page-link" href="#">Next</a>
                    // </li>
	
	function getAllPageLinks($count,$href) {
		$output = '';
		if(!isset($_GET["page"])) $_GET["page"] = 1;
		if($this->perpage != 0)
			$pages  = ceil($count/$this->perpage);
		if($pages>1) {
			if($_GET["page"] == 1) 
				$output = $output . '<li class="page-item"> <a href="#" aria-label="Previous" class="page-link"> <span aria-hidden="true">«</span> </a> </li>';
			else	
				$output = $output . '<li class="page-item"><a href="#" onclick="getresult(\'' . $href . (1) . '\')" class="page-link">&#8810;</a></li>
            <li class="page-item"><a onclick="getresult(\'' . $href . ($_GET["page"]-1) . '\')" class="page-link">Prev</a></li>';
			
			
			// if(($_GET["page"]-3)>0) {
			// 	if($_GET["page"] == 1)
			// 		$output = $output . '<li class="page-item active"><a id=1>1</a></li>';
			// 	else				
			// 		$output = $output . '<li class="page-item"><a class="page-link" onclick="getresult(\'' . $href . '1\')" >1</a></li>';
			// }
			// if(($_GET["page"]-3)>1) {
			// 		$output = $output . '<li class="page-item"><a href="" class="page-item" class="page-link">...</a></li>';
			// }
			
			for($i=($_GET["page"]-2); $i<=($_GET["page"]+2); $i++)	{
				if($i<1) continue;
				if($i>$pages) break;
				if($_GET["page"] == $i)
					$output = $output . '<li class="page-item active"><a id='.$i.' class="page-link">'.$i.'</a></li>';
				else				
					$output = $output . '<li class="page-item"><a onclick="getresult(\'' . $href . $i . '\')" class="page-link">'.$i.'</a></li>';
			}
			
			// if(($pages-($_GET["page"]+2))>1) {
			// 	$output = $output . '<li class="page-item"><a href="" class="page-link">...</a></li>';
			// }
			// if(($pages-($_GET["page"]+2))>0) {
			// 	if($_GET["page"] == $pages)
			// 		$output = $output . '<li class="page-item active"><a id=' . ($pages) .' class="page-link">' . ($pages) .'</a></li>';
			// 	else				
			// 		$output = $output . '<li class="page-item"><a onclick="getresult(\'' . $href .  ($pages) .'\')" class="page-link">' . ($pages) .'</a></li>';
			// }
			
			if($_GET["page"] < $pages)
				$output = $output . '<li class="page-item"><a onclick="getresult(\'' . $href . ($_GET["page"]+1) . '\')" class="page-link">Next</a></li>
            <li class="page-item"><a  class="page-link" onclick="getresult(\'' . $href . ($pages) . '\')" >&#8811;</a></li>';
			else				
				$output = $output . '<li class="page-item"> <a href="#" aria-label="Next" class="page-link"> <span aria-hidden="true">»</span> </a></li>';
			
			
		}
		return $output;
	}
	function getPrevNext($count,$href) {
		$output = '';
		if(!isset($_GET["page"])) $_GET["page"] = 1;
		if($this->perpage != 0)
			$pages  = ceil($count/$this->perpage);
		if($pages>1) {
			if($_GET["page"] == 1) 
				$output = $output . '<li class="page-item"> <a href="#" aria-label="Previous" class="page-link"> <span aria-hidden="true">«</span> </a> </li>';
			else	
				$output = $output . '<li class="page-item"><a onclick="getresult(\'' . $href . ($_GET["page"]-1) . '\')" class="page-link">Prev</a></li>';			
			
			if($_GET["page"] < $pages)
				$output = $output . '<li class="page-item"><a onclick="getresult(\'' . $href . ($_GET["page"]+1) . '\')" class="page-link">Next</a></li>';
			else				
				$output = $output . '<li class="page-item"> <a href="#" aria-label="Next" class="page-link"> <span aria-hidden="true">»</span> </a></li>';
			
			
		}
		return $output;
	}
}
?>