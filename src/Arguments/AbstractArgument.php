<?php

namespace Dashifen\WPHandler\DataTransferObjects\Arguments;

use ArrayAccess;
use Dashifen\DTO\DataTransferTrait;

/**
 * AbstractArgument
 *
 * This object encapsulates information related to custom WP CLI command
 * arguments.
 */
abstract class AbstractArgument implements ArgumentInterface, ArrayAccess
{
  use DataTransferTrait;
  
  /**
   * AbstractArgument Constructor
   *
   * @param string     $type        positional, assoc, or flag
   * @param string     $name        name of the argument
   * @param string     $description description of what the argument does
   * @param array|null $options     set of viable options (for type = assoc)
   * @param string     $default     default value for it (for type = assoc)
   * @param bool       $repeating   can it repeat?  (e.g. plugin install a b c)
   * @param bool       $optional    is it optional  (i.e. type != positional)
   *
   * @throws ArgumentException
   *
   *                          if (!in_array($type, ['positional', 'assoc', 'flag'])) {
   *
   * }
   *
   * $this->type = $type;
   */
  public function __construct(
    protected(set) string $type {
      /**
       * This setter ensures that the $value we receive is a value type.
       *
       * @throws ArgumentException
       */
      set => !in_array($value, ['positional', 'assoc', 'flag'])
        ? throw new ArgumentException("Invalid type: $value", ArgumentException::INVALID_TYPE)
        : $value;
    },
    protected(set) string $name,
    protected(set) string $description,
    protected(set) ?array $options = null,
    protected(set) string $default = '',
    protected(set) bool $repeating = false,
    protected(set) bool $optional = true,
  ) {
    $hasDefault = !empty($this->default);
    $hasOptions = !empty($this->options);
    if ($hasDefault || $hasOptions) {
      
      // now that we know we have one or the other (or both), we need to see
      // if our default and options properties are valid.
      
      if (!$hasDefault && $hasOptions) {
        
        // if we have options, but the developer didn't specify a default one,
        // we'll make the opinionated choice to use the first one.  if they
        // don't like it, then they should have told us otherwise!
        
        $this->default = $this->options[0];
      } elseif ($hasDefault && !$hasOptions) {
        
        // if we have a default value but no options, we could wonder as to
        // why they set things up this way, but we can at least prevent WP from
        // yelling about it by making our list of options an array of the
        // single value we do have.
        
        $this->options = [$this->default];
      } elseif (!in_array($this->default, $this->options)) {
        
        // and here's the only real problem we can't solve here:  if we have
        // both a default and options but the former is not contained in the
        // latter, then we just have to throw an exception and let a dev fix
        // it.
        
        throw new ArgumentException(
          'Invalid default: ' . $this->default,
          ArgumentException::INVALID_DEFAULT
        );
      }
    }
  }
  
  /**
   * Returns true when $offset matches one of our properties.
   *
   * @param string $offset
   *
   * @return bool
   */
  public function offsetExists($offset): bool
  {
    return property_exists($this, $offset) && isset($this->offset);
  }
  
  /**
   * Returns the value of one of our properties as identified by $offset.
   *
   * @param string $offset
   *
   * @return mixed|null
   */
  public function offsetGet($offset): mixed
  {
    return $this->offsetExists($offset) ? $this->$offset : null;
  }
  
  /**
   * This method is required as per the ArrayAccess interface, but we don't
   * want to use it because it allows public access to our properties which is
   * against the "rules" for a repository.  So, if someone tries to use it we
   * throw an exception.  We also mark it final because we don't want anyone to
   * just override it.
   *
   * @param string $offset
   * @param mixed  $value
   *
   * @return never
   * @throws ArgumentException
   */
  final public function offsetSet($offset, mixed $value): never
  {
    throw new ArgumentException(
      "Attempt to set $offset via ArrayAccess",
      ArgumentException::ACCESS_VIOLATION
    );
  }
  
  /**
   * This method is required as per the ArrayAccess interface, but we don't
   * want to use it because it allows public access to our properties which is
   * against the "rules" for a repository.  So, if someone tries to use it we
   * throw an exception.  We also mark it final because we don't want anyone to
   * just override it.
   *
   * @param string $offset
   *
   * @return never
   * @throws ArgumentException
   */
  public function offsetUnset($offset): never
  {
    throw new ArgumentException(
      "Attempt to unset $offset via ArrayAccess",
      ArgumentException::ACCESS_VIOLATION
    );
  }
}
