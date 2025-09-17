<?php
// Est-t-on connecté, tentons nous de nous connecter, de nous inscrire ou de partir?
require_once ("try_login.php");
// Gestion de la capture d'un compte utilisateur par un administrateur (A PROGRAMMER: Ou un prof)
require_once ("try_log_as.php");
// Implémentation du mode administrateur
require_once ("try_log_as_admin.php");

