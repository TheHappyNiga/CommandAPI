<?php

namespace Aghori\commandAPI\event\player;

use pocketmine\event\player\PlayerEvent;
use pocketmine\event\Cancellable;;
use pocketmine\Player;

class CommandsDataSendEvent extends PlayerEvent implements Cancellable {
    public static $handlerList = null;
    
	protected array $commandsData = [];
	
	public function __construct(Player $player, array $commandsData) {
		$this->player = $player;
		$this->commandsData = $commandsData;
	}
	
	public function setPlayer(Player $player) : void {
		$this->player = $player;
	}
	
	public function setCommandsData(array $commandsData) : void {
		$this->commandsData = $commandsData;
	}
	
	public function getCommandsData() : array {
		return $this->commandsData;
	}
}

?>