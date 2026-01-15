<?php

function loader(string $path = './.env'){
    if(file_exists(".env")){
        $content = fopen($path, "r");
        print(fread($content, filesize($path)));
    }
}

loader();