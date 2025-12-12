<?php

function WordtoPdf($archivodocx,$rutasalida){
            \ConvertApi\ConvertApi::setApiSecret('EXieyFPLuDD1s9IF');
            $result =\ConvertApi\ConvertApi::convert('pdf', ['File' => $archivodocx]);
            $result->getFile()->save($rutatsalida.'pdf');
             return "ok";
}

