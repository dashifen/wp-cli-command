<?php

namespace Dashifen\WPHandler\DataTransferObjects\Arguments;

use Dashifen\Exception\Exception;

class ArgumentException extends Exception
{
  public const int INVALID_TYPE     = 1;
  public const int INVALID_DEFAULT  = 2;
  public const int ACCESS_VIOLATION = 3;
}
