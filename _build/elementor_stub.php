<?php
namespace Elementor;
class Controls_Manager{const CHOOSE='choose',COLOR='color',DATE_TIME='dt',GALLERY='gallery',HEADING='heading',ICONS='icons',MEDIA='media',NUMBER='number',RAW_HTML='raw',REPEATER='repeater',SELECT='select',SLIDER='slider',SWITCHER='switcher',TAB_CONTENT='tc',TAB_STYLE='ts',TEXT='text',TEXTAREA='ta',URL='url';}
class Group_Control_Typography{static function get_type(){return 'typo';}}
class Icons_Manager{static function render_icon($i,$a=[]){ if(!empty($i['value']['url'])) echo '<img src="'.htmlspecialchars($i['value']['url']).'" alt="" width="32" height="32">'; elseif(is_string($i['value']??null)) echo '<i class="'.htmlspecialchars($i['value']).'"></i>'; }}
class Repeater{public $c=[]; function add_control($id,$a=[]){$this->c[$id]=$a;} function add_responsive_control($id,$a=[]){} function add_group_control(){} function start_controls_tabs(){} function end_controls_tabs(){} function start_controls_tab(){} function end_controls_tab(){} function get_controls(){return $this->c;} function __call($n,$a){return $this;}}
abstract class Widget_Base{
  public $_s=[]; public $_defaults=[]; public $_id='w';
  function __construct($data=[],$args=null){ $this->_id=$data['id']??'w'; $this->_register_controls(); $this->_s=array_merge($this->_defaults,$data['settings']??[]); }
  function add_control($id,$a=[]){ if(array_key_exists('default',$a)) $this->_defaults[$id]=$a['default']; }
  function add_responsive_control($id,$a=[]){ $this->add_control($id,$a);} function add_group_control(){}
  function get_settings_for_display($k=null){ return $k?($this->_s[$k]??null):$this->_s; } function get_settings($k=null){return $this->get_settings_for_display($k);}
  function get_id(){return $this->_id;} function add_render_attribute(){} function get_render_attribute_string(){return '';}
  function __call($n,$a){return $this;}
  protected function _register_controls(){}
  public function render_to_string(){ ob_start(); $this->render(); return ob_get_clean(); }
}
