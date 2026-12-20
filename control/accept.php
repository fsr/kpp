<?php
	// must match  141.76.100.128 - 255
	//$addr = $_SERVER['REMOTE_ADDR'];
	
	// Files (up to 4), course per file, directory
	// Kopieren aus Ablage in Lehrveranstaltung
	// löschen aus Ablage
	
	//echo preg_match('/^(?:141\.76\.100\.)[1|2]{1}[0-9]{2}$/',$addr,$result).'<br />';
	//foreach ($result as $item)
	//	echo $item.'<br />';
	
	//if(preg_match('/^(?:141\.76\.100\.)[1|2]{1}[0-9]{2}$/',$addr,$result) === 1){
	$file = 'file';
	$dir = 'dir';

	if(!is_dir('/srv/ftp/gedankenprotokolle/'.$_GET[$dir])){
		mkdir('/srv/ftp/gedankenprotokolle/'.$_GET[$dir]);
	}

	copy('/var/lib/kpp/unverified/'.$_GET[$file], '/srv/ftp/gedankenprotokolle/'.$_GET[$dir].'/'.$_GET[$file]);
	unlink('/var/lib/kpp/unverified/'.$_GET[$file]);
	//} else {
    	//echo 'wrong IP range';
    //}
	
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Protokoll Akzeptiert - <?php echo $_GET[$dir]; ?></title>
    <link rel="stylesheet" href="/pico.min.css">
</head>
<body>
    <div class="container">
        <h1>Protokoll wurde akzeptiert</h1>
        <p><strong>Das Protokoll für "<?php echo htmlspecialchars($_GET[$dir]); ?>" wurde erfolgreich akzeptiert.</strong></p>
    </div>
</body>
</html>