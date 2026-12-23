# Vérifications de sécurité

- Les requêtes avec des valeurs variables utilisent PDO `prepare()` et `execute()`.
- Les contenus affichés sont échappés avec `htmlspecialchars()` via `e()`.
- Les formulaires POST vérifient un jeton CSRF.
- Les pages privées appellent `require_auth()`.
- Les actions de modification et suppression sont réservées aux techniciens et administrateurs côté serveur.
- Les mots de passe sont créés avec `password_hash()` et vérifiés avec `password_verify()`.
- L'identifiant de session est renouvelé après authentification.

Test manuel : ouvrir `index.php` sans session, se connecter, tenter une requête POST sans jeton CSRF, puis se déconnecter et vérifier que `index.php` redirige vers `login.php`.
