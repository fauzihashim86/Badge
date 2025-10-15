<?php
if(isset($_GET['id'])){
	$path_localhost="http://localhost/badge/";
	$_REAL_SCRIPT_DIR = realpath(dirname($_SERVER['SCRIPT_FILENAME']));
	// $wkhtmltopdf = "C:\Program Files\wkhtmltopdf\bin\wkhtmltopdf.exe";
	$wkhtmltopdf = "C:\Program Files\wkhtmltopdf-0.12.2.4\bin\wkhtmltopdf.exe";
	$id = $_GET['id'];
	$datetime_code = str_replace("/","",$id);
	// $datetime_code = date("YmdHis");
	?>
	<html>
		<head>
			<title><?php echo $id;?></title>
			<link rel="icon" href="src/images/mtd_logo.png" type="image/x-icon">
		</head>
		<body style="font:Normal 14px Arial;">
			<center>
				<div>
					<?php
					$getFile = "src\\pdf\\$datetime_code.pdf";
					if(file_exists($getFile)) {
						?><embed src="<?php echo $getFile; ?>" width="100%" height="1100px" /><?php
					} else {
						$myFile = "src\\pdf\\$datetime_code.bat";
						$fh = fopen($myFile, 'w') or die("can't open file");
						$stringData = "@echo off \n \"$wkhtmltopdf\" -B 10 -L 15 -R 15 -T 10 --page-size A4 --orientation \"Landscape\" \"$path_localhost/form.php?id=$id\" \"$_REAL_SCRIPT_DIR\\src\\pdf\\$datetime_code.pdf\" \n exit";
						fwrite($fh, $stringData);
						fclose($fh);
						exec("start src\\pdf\\$datetime_code.bat");
						$getFile = "src\\pdf\\$datetime_code.pdf";
						?><embed src="<?php echo $getFile; ?>" width="100%" height="1100px" /><?php
					}
					?>
				</div>
			</center>
		</body>
	</html>
<?php }?>
