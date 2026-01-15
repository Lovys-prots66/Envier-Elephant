<?php

function loader(string $path = './.env'){
    
    //check existence of file
    if(file_exists($path)){

        // open file
        $content = fopen($path, "r");
        // print(fread($content, filesize($path)));

        //initalize array
        $vars = [];

        // while haven't reached the end of file
        while(($line = fgets($content)) !== false){
            // get rid of whitespace chars
            $line = trim($line);
            // echo $line;

            // only valid vars; not a comment, empty line or invalid var structure
            if(!str_starts_with($line, "#") && str_contains($line, "=") && !empty($line)){
                
                // turn into array to get keys and values
                $debris = explode('=', $line, 2);
                
                $key = trim($debris[0]);
                $value = trim($debris[1]) ?? '';

                $vars[$key] = $value;
                }
            }
                
        fclose($content);
    
        foreach($vars as $key => $value):
            if(!isset($_ENV[$key])){
                $_ENV[$key] = $value;
                putenv("$key=$value");
            }
        endforeach;
    }
}