<?php
include "./index.php";


class Output extends Calculation{
 public function __construct(int $arg1, int $arg2)
 {
      
 }

 public function display( string $operator)
 {
    $this->operator = $operator;

//     if(method_exists($this, $this->operator))
//         {
//            print($this->operator());
//            return 0;
//         }else{
//             return false;
//         }
//  }

switch($this->operator)
{
    case 'add':
        echo "the Sum of ".$this->arg1.'and'.$this->arg2.' = '.$this->add();
        break;

    case 'subtract':
         echo "the difference between ".$this->arg1.'and'.$this->arg2.' = '.$this->subtract();
        break;

    case 'product':
         echo "the Product of ".$this->arg1.'and'.$this->arg2.' = '.$this->multiply();
        break;

    case 'divide':
         echo "the Multiple of ".$this->arg1.'and'.$this->arg2. ' = '.$this->divide();
        break;

    default:
      throw new ErrorException('Argument Not A Valid Method');
      break;
};
}

}

$display = new Output(34, 57);

$display->display('add');



?>