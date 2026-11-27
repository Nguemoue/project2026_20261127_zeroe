<?php

declare(strict_types=1);

// Doit rester invisible : vendor/ n'est pas parcouru.
$storedHash = md5('240610708');
$ok = md5('QNKCDZO') == $storedHash;
