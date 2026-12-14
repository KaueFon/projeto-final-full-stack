<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';

require_post();      // logout nunca via GET (evita logout forçado por link/imagem)
csrf_require();
logout_user();
redirect('login.php?msg=logout');