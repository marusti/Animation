<?php if(!defined('IS_CMS')) die();

/***************************************************************
* 
* Animation für moziloCMS.
* 
***************************************************************/
class Animation extends Plugin {

    /***************************************************************
    * 
    * Gibt den HTML-Code zurück, mit dem die Plugin-Variable ersetzt 
    * wird.
    * 
    ***************************************************************/

 public $admin_lang;
  private $cms_lang;
 
  function getContent($value) {
  	global $syntax;
 
    $values = explode("|", $value);
    
    $content = '';
    
    $content .= '<div class="mr-animation '.$values[0].'">
        '.$values[1].'
      </div>';
       $tail = '<script src="'.URL_BASE.PLUGIN_DIR_NAME.'/Animation/script.js"></script>';
       
       $syntax->insert_in_tail($tail);

    return $content;

    } // function getContent
    


    /***************************************************************
    * 
    * Gibt die Konfigurationsoptionen als Array zurück.
    * 
    ***************************************************************/
    function getConfig() {
 
    $config = array();
 
 
    return $config;
  }
 
    /***************************************************************
    * 
    * Gibt die Plugin-Infos als Array zurück
    *  
    ***************************************************************/
 
  function getInfo() {
 
    global $ADMIN_CONF;
 
    $this->admin_lang = new Language(PLUGIN_DIR_REL . 'Animation/sprachen/admin_language_' . $ADMIN_CONF->get('language') . '.txt');
 
    $info = array(
      // plugin name and version
      '<b>Animation</b> Revision: 1',
      // moziloCMS version
      '2.0',
      // short description, only <span> and <br /> are allowed
      $this->admin_lang->getLanguageValue('description'), 
      // author
      'Marusti WebDesign',
      // documentation url
      'https://www.marusti.com',
      // plugin tag for select box when editing a page, can be emtpy
      array(
        '{Animation|...|...}' => $this->admin_lang->getLanguageValue('placeholder'),
      )
    );
 
    return $info;
  }
}
 
?>