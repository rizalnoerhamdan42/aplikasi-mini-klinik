<?php
function listFolderFiles($dir){
    $ffs = scandir($dir);
    foreach($ffs as $ff){
        if($ff != '.' && $ff != '..'){
            echo $dir.'/'.$ff."\n";
            if(is_dir($dir.'/'.$ff)) listFolderFiles($dir.'/'.$ff);
        }
    }
}

// Jalankan pada root proyek Laravel
listFolderFiles(__DIR__);
