<?php
function GetDizaine() {
	
	$debut = new DateTime('1976-04-01');
	$maintenant = new DateTime();
	$ans = (int) $debut->diff($maintenant)->y;
	$dizaine = floor($ans / 10) * 10;

	return $dizaine;
}
function ScanPics($sDirectory) {
	
	$aDirContent = glob($sDirectory . "*");
	sort($aDirContent);
	
	$pics = "";
	
	foreach($aDirContent as $sDirItem) {
		$sDirItemPath = dirname($sDirItem);
		$array_sDirItem = explode(".", $sDirItem);
		$sExt = array_pop($array_sDirItem);
		if($sExt != "db" && $sExt != "esp" && $sExt != "AI") {
			$sDirName = mb_convert_encoding(basename($sDirItem, "." . $sExt), 'UTF-8', 'ISO-8859-1');
			if(substr($sDirName,0,2) != "~$") {
				if($sDirName != "index") {
					$pics .= "<div class='single-item default-portfolio-item Conception col-lg-3 col-md-3 col-sm-6 col-xs-6'>\n";
						$pics .= "<div class='inner-box'>\n";
							$pics .= "<figure class='img-box'>\n";
								$pics .= "<img src='".$sDirectory.$sDirName.".".$sExt."' alt='image'>\n";
								$pics .= "<div class='default-overlay'>\n";
									$pics .= "<div class='inner-box'>\n";
										$pics .= "<a href='".$sDirectory.$sDirName.".".$sExt."' class='lightbox-image option-btn' title='50 ans HKSI' data-fancybox-group='example-gallery'>\n";
											$pics .= "<i class='icon-add'></i>\n";
										$pics .= "</a>\n";
									$pics .= "</div>\n";
								$pics .= "</div>\n";
							$pics .= "</figure>\n";
						$pics .= "</div>\n";
					$pics .= "</div>\n";
				}
			}
		}
	}
	
	return $pics;
}
?>