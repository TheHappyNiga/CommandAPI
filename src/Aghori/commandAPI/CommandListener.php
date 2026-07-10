<?php

namespace Aghori\commandAPI;

use Aghori\commandAPI\CommandAPI;
use Aghori\commandAPI\network\CustomAvailableCommandsPacket;
use Aghori\commandAPI\command\Argument;

use pocketmine\plugin\Plugin;

use pocketmine\event\Listener;
use pocketmine\event\server\{DataPacketReceiveEvent, DataPacketSendEvent, ServerCommandEvent, RemoteServerCommandEvent};

use pocketmine\network\mcpe\protocol\{CommandStepPacket, AvailableCommandsPacket};

class CommandListener implements Listener {
	
	private Plugin $plugin;
	
	public function __construct(Plugin $plugin) {
		$this->plugin = $plugin;
	}

	public function atPacketRecive(DataPacketReceiveEvent $event) : void {
		$packet = $event->getPacket();
		if(!($packet instanceof CommandStepPacket)){
			return;
		}
		
		$event->setCancelled(true);
		
		$sender = $event->getPlayer();
		
		if($sender->spawned === false or !$sender->isAlive()){
			return; 
		}

		$command = CommandAPI::getCommandManager()->getCommand($packet->command);
		
		if(is_null($command)){
			return;
		}

		if(!$command->checkPermission($sender)){
			return;
		}

		$input = json_decode(json_encode($packet->inputJson), true);
		
		$arguments = [];

        if(!is_null($input)){
		    if(!is_array($input)){
			    $sender->getServer()->getNetwork()->blockAddress($event->getSender()->getAddress(), 1200);
				$sender->getSender()->close('', '', false);
		    }
			
		    if(count($input) > count($command->getParameters())){
			    return;
	    	}
			
			foreach($command->getParameters() as $index => $parameter){
				foreach($input as $name => $element){
					if(!$parameter->verify($element)){
						return;
					}

					foreach($parameter->getArguments($element) as $argument){
						$arguments[] = $argument;
					}
				}
			}
	    }
		
		CommandAPI::getCommandManager()->dispath($sender, $command, $arguments);
	}
	
	public function atPacketSend(DataPacketSendEvent $event) : void {
		$packet = $event->getPacket();
		
		if(!($packet instanceof AvailableCommandsPacket)){
			return;
		}
		
		if($packet instanceof CustomAvailableCommandsPacket){
			return;
		}

		$event->setCancelled(true);
		
		CommandAPI::getCommandManager()->sendCommands($event->getPlayer());
	}
	
	public function atServerCommand(ServerCommandEvent $event) : void {
		$line = $event->getCommand();

		if($line[0] == '/'){
			$event->setCommand(substr($line, 1));
			return;
		}
		
		$event->setCancelled(true);

		$elements = explode(' ', $line);

		$sender = $event->getSender();
		$command = CommandAPI::getCommandManager()->getCommand(array_shift($elements));
		
		if(is_null($command)){
			return;
		}
		
		$arguments = [];
		
		foreach($elements as $element){
			$arguments[] = new Argument(
				$element, 
				$element
			);
		}

		CommandAPI::getCommandManager()->dispath($sender, $command, $arguments);
	}
	
	public function atRemoteServerCommand(RemoteServerCommandEvent $event) : void {
		$this->atServerCommand($event);
	}
}

?>