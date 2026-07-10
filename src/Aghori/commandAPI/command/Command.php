<?php

namespace Aghori\commandAPI\command;

use Aghori\commandAPI\CommandAPI;
use Aghori\commandAPI\event\command\CommandLoadEvent;

use pocketmine\Server;
use pocketmine\command\CommandSender;

abstract class Command {

    private string $name;
	private array $parameters = [];
    
	private string $description = '';
	private ?string $permission = null;
    private array $aliases = [];
	
	private array $extraData = [];
	
	private static bool $isForPlayer = false;
	
    public function __construct(string $name, Parameter ...$parameters) {
		$this->name = $name;
		$this->parameters = $parameters;
		
		$this->load();
		Server::getInstance()->getPluginManager()->callEvent(new CommandLoadEvent($this));
    }
	
	protected function load() : void {}
	
	public abstract function execute(CommandSender $sender, array $arguments) : void;

	public static function forPlayer(bool $isForPlayer) : void {
		self::$isForPlayer = $isForPlayer;
	}
	
	public static function isForPlayer() : bool {
		return self::$isForPlayer;
	}

	public final function getCommandData() : array {
		$data = array_merge(
			[
				'aliases' => $this->getAliases(),
				'description' => $this->getDescription(),
				'permission' => 'any',
			],
			$this->getExtraData()
		);
		
		$data['overloads']['default'] = [];
		
        foreach($this->getParameters() as $parameter){
            $data['overloads']['default']['input']['parameters'][] = array_merge(
                [
                    'name' => $parameter->getName(),
                    'type' => $parameter->getType(),
                    'optional' => $parameter->getOptional()
                ],
                $parameter->getExtraData()
            );
        }
		
		return $data;
	}
	
	public final function getCommandsData() : array {
		return [
			$this->getName() => [
				'versions' => [
					0 => $this->getCommandData()
				]
			]
		];
	}
	
	public final function getName() : string {
		return $this->name;
	}
	
	public final function setDescription(string $description) : void {
		$this->description = $description;
	}
	
	public final function getDescription() : string {
		return $this->description;
	}
	
	public final function setPermission(?string $permission) : void {
		$this->permission = $permission;
	}
	
	public final function getPermission() : ?string {
		return $this->permission;
	}
	
	public final function checkPermission(CommandSender $sender) : bool {
		return ($this->permission === null) ? true : $sender->hasPermission($this->permission);
	}
	
	public final function setAliases(array $aliases) : void {
		$this->aliases = $aliases;
	}
	
	public final function getAliases() : array {
    	return $this->aliases;
    }
    
    public final function addAlias(string $alias) : void {
    	$this->aliases[] = $alias;
    }
    
    public final function removeAlias(string $alias) : void {
    	foreach($this->aliases as $index => $value){
    	    if($alias != $value){
    	        continue;
            }
            
            unset($this->aliases[$index]);
        }
    }

	public final function setExtraData(array $extraData) : void {
		$this->extraData = $extraData;
	}
	
	public final function getExtraData() : array {
		return $this->extraData;
	}

    public function getParameters() : array {
    	return $this->parameters;
    }
	
	public function getParameter(string $name) : ?Parameter {
		foreach($this->parameters as $parameter){
			if($parameter->getName() != $name){
				continue;
			}
			
			return $parameter;
		}
		
    	return null;
    }
}

?>