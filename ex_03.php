<?php

function mascararCpf ($cpf)

{
  $cpf = preg_replace('/\D/', '', $cpf);


  return str_repeat("*", strlen($cpf)-4) . substr($cpf,-4);

}

echo mascararCpf ("12345987699");

?>