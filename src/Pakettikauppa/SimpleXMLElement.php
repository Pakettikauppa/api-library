<?php

namespace Pakettikauppa;

class SimpleXMLElement extends \SimpleXMLElement
{
  /**
   * Escapes input text
   *
   * Parameters are intentionally left untyped: PHP 7.x declares the parent method
   * without parameter types, so typed parameters would trigger an incompatible
   * declaration warning there. The return type satisfies PHP 8.1+ tentative return type.
   *
   * @param string $qualifiedName
   * @param string|null $value
   * @param string|null $namespace
   * @return SimpleXMLElement|null
   */
  public function addChild($qualifiedName, $value = null, $namespace = null): ?SimpleXMLElement
  {
    if ( $value !== null && $value !== '' )
    {
      $value = htmlspecialchars((string) $value, ENT_XML1);
    }

    return parent::addChild($qualifiedName, $value, $namespace);
  }
}
