<?php

namespace Aghori\commandAPI;

use Aghori\commandAPI\network\CustomAvailableCommandsPacket;
use Aghori\commandAPI\command\{Command, Parameter, RestoreCommand};

use Aghori\commandAPI\event\player\CommandsDataSendEvent;
use Aghori\commandAPI\event\command\{CommandRegisterEvent, CommandUnregisterEvent, CommandDataUploadEvent, CommandDataUnloadEvent, CommandPreExecuteEvent, CommandExecuteEvent};

use pocketmine\network\mcpe\protocol\CommandStepPacket; 
use pocketmine\command\{CommandSender, Command as CoreCommand};
use pocketmine\plugin\Plugin;
use pocketmine\Player;

class CommandManager {
	
	private Plugin $plugin;
	
	private array $commands = [];
	private array $aliases = [];

	private array $commandsData = [];
	
	public function __construct(Plugin $plugin) {
		$this->plugin = $plugin;
	}
	
	public function restoreCoreCommand(CoreCommand $coreCommand, Parameter ...$parameters) : bool {
		$command = new RestoreCommand($coreCommand, ...$parameters);
		return $this->register($command);
	}
	
	public function register(Command $command) : bool {
		$this->plugin->getServer()->getPluginManager()->callEvent($event = new CommandRegisterEvent($command));
		if($event->isCancelled()){
			return false;
		}
		
		$command = $event->getCommand();
		
		$name = $command->getName();
		$aliases = $command->getAliases();
		
		foreach(array_merge([$name], $aliases) as $cmdKey){
			if(trim($cmdKey) == ''){
				return false;
			}
			
			if(isset($this->commands[strtolower($cmdKey)])){
				return false;
			}
			
			if(isset($this->aliases[strtolower($cmdKey)])){
				return false;
			}
		}
        
        $this->commands[$name] = $command;
		
		foreach($aliases as $alias){
			$this->aliases[$alias] = $command;
		}
		
		$this->uploadCommandData($command);
		return true;
	}
	
	public function unregister(Command $command) : void {
		$this->plugin->getServer()->getPluginManager()->callEvent($event = new CommandUnregisterEvent($command));
		if($event->isCancelled()){
			return;
		}
		
		$command = $event->getCommand();
		
		unset($this->commands[$command->getName()]);
		foreach($command->getAliases() as $alias){
			unset($this->aliases[$alias]);
		}
		
		$this->unloadCommandData($command);
	}
	
	public function getCommand(string $cmdKey) : ?Command {
		return $this->commands[$cmdKey] ?? $this->aliases[$cmdKey] ?? null;
	}
	
	public function uploadCommandData(Command $command) : void {
		$data = $command->getCommandData();

		$this->plugin->getServer()->getPluginManager()->callEvent($event = new CommandDataUploadEvent($command, $data));
		if($event->isCancelled()){
			return;
		}
		
		$this->commandsData[$event->getCommand()->getName()]['versions'][0] = $event->getCommandData();		
		$this->sendCommandsEveryone();
	}
	
	public function unloadCommandData(Command $command) : void {
		$this->plugin->getServer()->getPluginManager()->callEvent($event = new CommandDataUnloadEvent($command));
		if($event->isCancelled()){
			return;
		}
		
		unset($this->commandsData[$command->getName()]);
		$this->sendCommandsEveryone();
	}
	
	public function getCommandData(string $name) : array {
		return $this->commandsData[$name] ?? [];
	}
	
	public function getCommandsData() : array {
		return $commandsData;
	}
	
	public function setCommandsData(array $commandsData) : void {
		$this->commandsData = $commandsData;
	}
	
	public function sendCommands(Player $player) : void {
		$data = $this->commandsData;

		foreach($data as $name => $cmdData){
			if(!$this->getCommand($name)->checkPermission($player)){
				unset($data[$name]);
			}
		}

		$this->plugin->getServer()->getPluginManager()->callEvent($event = new CommandsDataSendEvent($player, $data));
		if($event->isCancelled()){
			return;
		}
		
		if(count($event->getCommandsData()) > 0){
			$packet = new CustomAvailableCommandsPacket();
			$packet->commands = json_encode($event->getCommandsData());
			$event->getPlayer()->dataPacket($packet);
		}
	}
	
	public function sendCommandsEveryone() : void {
		foreach($this->plugin->getServer()->getOnlinePlayers() as $player){
			$this->sendCommands($player);
		}
	}
	
	public function dispath(CommandSender $sender, Command $command, array $arguments) : void {
		$this->plugin->getServer()->getPluginManager()->callEvent($event = new CommandPreExecuteEvent($command, $sender, $arguments));
		if($event->isCancelled()){
			return;
		}
		
		if(!($event->getSender() instanceof Player) and $event->getCommand()->isForPlayer() == true){
			return;
		}
		
		$event->getCommand()->execute($event->getSender(), $event->getArguments());
		$this->plugin->getServer()->getPluginManager()->callEvent(new CommandExecuteEvent($event->getCommand(), $event->getSender(), $event->getArguments()));
	}
}

?>