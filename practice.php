<?php

    $searchRoot = 'test-search';
    $searchName = 'test.txt';
    $searchResult = [];
    function searchFiles(string $searchRoot, string $searchName, array &$searchResult)
    {
        $listElements = scandir($searchRoot);
        for ($i = 0; $i < count($listElements); $i++) {
            if ($listElements[$i] == '.' || $listElements[$i] == '..') {
                continue;
            }
            $fullAdres = $searchRoot . '/' . $listElements[$i];
              if (is_dir($fullAdres)) {
                searchFiles($fullAdres, $searchName, $searchResult);
            }
            else if($listElements[$i] == $searchName){
                $searchResult[] = $fullAdres;
            }
        }
    }
    searchFiles($searchRoot, $searchName, $searchResult);
    if (count($searchResult) == 0) {
        echo 'Поиск не дал результатов' . "\n";
    } else {
        print_r($searchResult);
        $filteredResult = array_filter($searchResult, function($file) {
            return filesize($file) > 0;
        });
        print_r($filteredResult);
    }