<?php

namespace Aghori\commandAPI\event\command;

use Aghori\commandAPI\event\command\CommandEvent;

use pocketmine\event\Cancellable;

class CommandDataUnloadEvent extends CommandEvent implements Cancellable {
	public static $handlerList = null;
	
}

?>