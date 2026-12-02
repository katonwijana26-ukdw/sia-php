<?php
function connect($host="localhost",$user="root",$pwd="",$db="db_siukdw"){
    $c = new mysqli($host,$user,$pwd,$db);
    if($c->connect_error)
        die("Koneksi gagal " . $c->connect_error);
    else
        return $c;
}

function checkbox($nama, $arr_pilihan, $chk=[]){
    $hasil = "";
    foreach($arr_pilihan as $k=>$pilihan){
        $cek = in_array($pilihan,$chk) ? "checked" : "";
        $hasil .= "<input type=\"checkbox\" name=\"$nama"."[]\" value=\"$pilihan\" $cek> $pilihan<br>";
    }
    return $hasil;
}
