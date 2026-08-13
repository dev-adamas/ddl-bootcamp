<?php

// class
// - fields/properties/attribute
// - methods

// access modifiers:
    // - 1 = private, public, protected, static
// private = used to declare a private property which can only be accessed within it's class.
// public = used to declare a public property which can be accessed wwithin the class and outside the class;
// protect = used to declare a protected property which can only be accessed within both it's class and a child/sub-class;

// static = declares a static attribute/property which has global access both within and outside a class without instantiating the class.

// DEMO:


/**
 * @class Calculation # class comprising of different methods for Arithmetic Operation/calculations;
 * 
 * @property int $arg1 # first Argument
 * @property int $arg2 $ second argument
 * 
 * @method int add() returns the sum of the operands ie: $arg1 + $arg2;
 * ...
 */

class Calculation{
   public $operator;
   public $arg1;

   public $arg2;

   public function __construct(int $arg1 /*property promotion */, int $arg2)
   {

    $this->arg1 = $arg1; // property initialization
    $this->arg2 = $arg2;

   }

   public function add(): int //type hinting;
   {
     return $this->arg1 + $this->arg2;
   }

   public function subtract(): float
   {
    return $this->arg1 - $this->arg2;
   }

   public function multiply(): int
   {
    return $this->arg1 * $this->arg2;
   }

   function divide(): float
   {
    return $this->arg1 / $this->arg2;
   }
 
}






?>