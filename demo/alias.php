<?php

function getColumnAlias() {
    return json_decode(file_get_contents("alias.json"), true);
}
/*
function getDataAlias() {
    return json_decode(file_get_contents("data_alias.json"), true);
}
*/
function updateColumnAlias($newAlias) {
    file_put_contents("alias.json", json_encode($newAlias, JSON_PRETTY_PRINT));
}
/*
function updateDataAlias($newAlias) {
    file_put_contents("data_alias.json", json_encode($newAlias, JSON_PRETTY_PRINT));
}
*/
function applyAlias($data) {

    $columnAlias = getColumnAlias();
 /*   $dataAlias   = getDataAlias(); */

    $final = [];

    foreach ($data as $key => $value) {

        $newKey = isset($columnAlias[$key]) ? $columnAlias[$key] : $key;

     /*   if(isset($dataAlias[$key][$value])) {
            $value = $dataAlias[$key][$value];
        }
      */
        $final[$newKey] = $value;
    }

    return $final;
}
?>