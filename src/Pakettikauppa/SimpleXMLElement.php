<?php

namespace Pakettikauppa;

class SimpleXMLElement extends \SimpleXMLElement
{
  /**
   * Escapes input text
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
