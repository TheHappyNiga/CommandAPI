<?php

namespace Aghori\commandAPI\command;

use Aghori\commandAPI\command\Argument;

class Parameter {
	
	public const TYPE_BOOL = 'bool';
	public const TYPE_INT = 'int';
	public const TYPE_FLOAT = 'float';
	public const TYPE_TEXT = 'rawtext';
	public const TYPE_STRING = 'string';
	public const TYPE_STRINGENUM = 'stringenum';
	public const TYPE_BLOCKPOS = 'blockpos';
	public const TYPE_TARGET = 'target';
	public const TYPE_COMPONENTS = 'components';
	
	private string $name;
	private string $type;
	private bool $optional = true;
	
    private array $extraData = [];

	public function __construct(string $name, string $type = self::TYPE_STRING, array $extraData = []) {
		$this->name = $name;
		$this->type = $type;
		
		$this->extraData = $extraData;
	}
	
	public function verify(string|array $value) : bool {
        switch($this->getType()){
			default:
                break;
            
            case self::TYPE_TEXT:
            case self::TYPE_STRING:
                if(strlen($value) > 256){
                	return false;
                }
                
                break;
                
            case self::TYPE_STRINGENUM:
				if(isset($this->getExtraData()['enum_values'])){
					if(!in_array($value, $this->getExtraData()['enum_values'])){
						return false;
					}
                }elseif(isset($this->getExtraData()['enum_type'])){
					if(strlen($value) > 32){
						return false;
					}
				}else{
					return false;
				}
				
                break;
                
            case self::TYPE_BLOCKPOS:
                if(count($value) > 6){
                	return false;
                }
                
                if(!isset($value['x'], $value['y'], $value['z'])){
	        		return false;
		        }
		
		        if(!is_int($value['x']) or !is_int($value['y']) or !is_int($value['z'])){
			        return false;
		        }
		
                break;
                
            case self::TYPE_TARGET:
                if(!isset($value['selector'])){
                	return false;
                }
                
                if(!in_array($value['selector'], ['nearestPlayer', 'allPlayers', 'allEntities', 'randomPlayer'])){
                	return false;
                }
       
                if($value['selector'] == 'nearestPlayer'){
                    if(!isset($value['rules'][0]['value'])){
			            return false;
		            }
		
		            if(!is_string($value['rules'][0]['value'])){
			            return false;
		            }
		
		            if(strlen($value['rules'][0]['value']) > 16){
			            return false;
		            }
                }
                
                break;
          
            case self::TYPE_COMPONENTS: //defendless
				if(is_null(json_encode($value))){
					return false;
				}
				
                break;
        }   
        
        return true;
	}
	
	public function getArguments(string|array $value) : array {
		switch($this->getType()){		
			default:
				return [
					new Argument(
						$value,
						$value
					)
				];
				
            case self::TYPE_BLOCKPOS:
                return [
					new Argument(
						$value['x'],
						$value
					),
					new Argument(
						$value['y'], 
						$value
					),
					new Argument(
						$value['z'],
						$value
					)
				];
               
            case self::TYPE_TARGET:
                switch($value['selector']){
                	case 'nearestPlayer':
                        if(count($value['rules']) > 1){
                            return [
								new Argument(
									$value['rules'][0]['value'],
									$value
								)
							];
                        }else{
                        	return [
								new Argument(
									'@p',
									$value
								)
							];
                        }
                        
                    case 'allPlayers':
                        return [
							new Argument(
								'@a',
								$value
							)
						];
                        
                    case 'allEntities': //да ну его нахуй, кстати.
                        return [
							new Argument(
								'@e',
								$value
							)
						];
                        
                    case 'randomPlayer':
                        return [
							new Argument(
								'@r',
								$value
							)
						];
				}
			case self::TYPE_COMPONENTS: //this takes the JSON format
				return new Argument(
					json_encode($value),
					$value
				);
        }
	}
	
	public function getExtraData() : array {
        return $this->extraData;
    }
	
	public function getOptional() : bool {
		return $this->optional;
	}
	
	public function getType() : string {
		return $this->type;
	}
	
	public function getName() : string {
		return $this->name;
	}
}

?>