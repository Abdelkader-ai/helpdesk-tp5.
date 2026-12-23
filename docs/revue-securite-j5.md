# Revue de sécurité – Helpdesk

**Date :** 21/12/2026  
**Projet :** Helpdesk – Gestion des tickets

Cette revue combine une inspection du code et des tests manuels réalisés avant la livraison.

## 1. Contrôles de sécurité

| Contrôle | Constat | Statut |
|---|---|---|
| Requêtes PDO préparées | Les repositories utilisent `prepare()` et `execute()` pour les paramètres utilisateurs. | Vérifié par inspection |
| Échappement HTML | Les vues utilisent `e()`, qui appelle `htmlspecialchars()` avec `ENT_QUOTES` et UTF-8. | Vérifié par inspection |
| Validation côté serveur | `TicketService` valide le titre, la description, la priorité et le statut. | Vérifié par inspection |
| Valeurs autorisées | Les priorités et statuts sont contrôlés par des listes blanches dans `TicketService`. | Vérifié par inspection |
| Erreurs techniques non exposées | `Database` journalise le détail PDO et renvoie un message générique. | Vérifié par inspection |
| Secrets non versionnés | `.env` est ignoré par Git ; `.env.example` contient des valeurs d'exemple. | À confirmer avec Git |
| Hachage des mots de passe | `seed.php` utilise `password_hash()` et `AuthService` utilise `password_verify()`. | Vérifié par inspection |
| Pages privées protégées | `require_auth()` protège la liste et le détail des tickets. | Vérifié par inspection |
| Autorisation sur le détail | Camille ne peut pas consulter le ticket appartenant à Alex. | Test manuel réussi |
| Protection CSRF | Les formulaires POST vérifient le jeton CSRF. Une requête sans jeton a été refusée avec HTTP 403. | Test manuel réussi |
| Méthodes HTTP | La déconnexion refuse les méthodes autres que POST. | Vérifié par inspection |

## 2. Tests manuels réalisés

- **Accès non autorisé :** connexion avec le compte Camille, puis tentative d'ouverture du ticket d'Alex. Le message « Accès interdit »