<?php
ini_set('display_errors', 1);
  $postno = 0;
  if(isset($_POST["no"])) $postno = $_POST["no"];
  if(!isset($_GET["no"])){
      $no = $postno;
  }else{
    $no = $_GET["no"];				//$no ← スイッチ番号
  }
//print "no=".$no." postno=".$postno;
	//ファイルデータを連想配列に
	$data = file("data.txt");
	$result = array();
	foreach($data as $row){
	   $params = explode(",", $row);
	   if(isset($params[1])) $result[$params[0]] = $params[1];
	}
        if(count($result) < 7){
		$result = ["1"=>"off","2"=>"off","3"=>"off","4"=>"off","5"=>"off","6"=>"off","7"=>"off"]; 
	}
//print_r($result);
	//フラグが1になっている場合
	if(trim($result["$no"]) == "on"){
		$result[$no] = "off";
  		echo 'on';
	}

	//これからフラグを立てる場合
	else if(isset($result["$postno"])){
  		echo '<html><body><h1>Your Robot NO is '.$no.'</h1></body></html>';
		$result["$postno"] = "on";
	}
//print_r($result);

	//ファイル更新
	$file = fopen("data.txt", "w");
	foreach($result as $key => $value){
	   if($key!="") fwrite($file, $key.",".$value."\n");
	}
	fclose($file);
?>
