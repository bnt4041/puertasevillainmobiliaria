<?php

/**
 * Acceso a BD
 *
 * @author Benito Barrios Voluta Estudio
 */
include __DIR__.'/../../conf/conf.php';
include_once 'BD.php';

if (!class_exists('hookAR')) {

class hookAR extends BD {
    private $pref;
    private $urlRoot;

    public function __construct($usuario, $pass, $servidor, $bd,$pref,$urlRoot) {
        parent::__construct($usuario, $pass, $servidor, $bd);
        $this->pref = $pref;
        $this->urlRoot =  $urlRoot;
    }

    

    public function addHookAR($nombre,$link){
        //Revisamos si estan todos los datos
        if(empty($nombre) || empty($link)){
            
            return "falta datos para hook";
        }
        //revisamos si existe el nombre const
        $rev = $this->query("select name FROM ".$this->pref."const where name = 'HOOK_AR_".$nombre."'");
        if(count($rev)>1){
            return "Existe nommbre de HookAr";
        }else{
            $id = $this->nuevoRegistro($this->pref."const",['name','value'],['HOOK_AR_'.$nombre,$this->urlRoot.$link]);
            return $id;    
        }
    }

    public function delHookAR($nombre){
        //Revisamos si estan todos los datos
        if(empty($nombre)){   
            return "falta datos para hook";
        }
        //borramos
        $rev = $this->query("delete FROM ".$this->pref."const where name = 'HOOK_AR_".$nombre."'");
        return "ok";
    }

    public function execHookAR($nombre,$object,$actionAR=""){
        //echo "llego";
        //Revisamos si estan todos los datos
        if(empty($nombre)){   
            return "ko";
        }
        //buscamos hook
        $link = ($this->query("select value FROM ".$this->pref."const where name = 'HOOK_AR_".$nombre."'"))[0][0];
        
        if(isset($link)){
            //echo $this->urlRoot.$link;
            include $this->urlRoot.$link;
            return "ok";
        }else{
            return "ko";
        }
    }
    
}

}