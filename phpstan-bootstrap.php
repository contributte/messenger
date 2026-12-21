<?php declare(strict_types = 1);

use Nette\DI\Definition;

// Nette DI 3.2.9 and later define the legacy Definition alias when the new class loads.
class_exists(Definition::class);
