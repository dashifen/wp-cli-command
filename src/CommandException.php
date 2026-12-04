<?php

namespace Dashifen\WP\Handlers\Commands;

use Dashifen\Exception\Exception;

class CommandException extends Exception
{
  public const int INVALID_VALUE    = 1;
  public const int UNKNOWN_PROPERTY = 2;
}
