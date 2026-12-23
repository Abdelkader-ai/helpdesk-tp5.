# Recette fonctionnelle – Helpdesk

**Date :** 21/12/2026  
**Projet :** Helpdesk – Gestion des tickets  
**Environnement :** PHP / MySQL / Apache (WAMP)

## 1. Résultats des tests

| ID | Scénario | Résultat observé | Statut |
|---|---|---|---|
| REC-01 | Ouverture de l’application | La page de connexion s’affiche correctement. | PASS |
| REC-02 | Connexion valide | La connexion avec un compte utilisateur fonctionne. | PASS |
| REC-03 | Affichage des tickets | La liste des tickets s’affiche. | PASS |
| REC-04 | Création valide | Un ticket peut être créé et apparaît dans la liste. | PASS |
| REC-05 | Création invalide | Le navigateur bloque un titre vide grâce au champ obligatoire. La validation serveur n’a pas été vérifiée séparément. | PARTIEL |
| REC-06 | Détail d’un ticket | Les informations du ticket sélectionné s’affichent. | PASS |
| REC-07 | Identifiant inexistant | Le message « Ticket introuvable » s’affiche. | PASS |
| REC-08 | Accès non autorisé | Camille ne peut pas consulter le ticket d’Alex : « Accès interdit ». | PASS |
| REC-09 | Changement de statut | Le technicien peut modifier le statut d’un ticket. | PASS |
| REC-10 | Priorité invalide | La valeur `superurgent` est refusée avec le message « Priorité invalide ». | PASS |
| REC-11 | Requête sans CSRF | La requête POST sans jeton CSRF est refusée avec une réponse 403. | PASS |
| REC-12 | Déconnexion | La déconnexion fonctionne et une page privée redirige vers la connexion. | PASS |

## 2. Anomalies et observations

- La validation du titre vide est assurée côté navigateur. La validation serveur doit être distinguée de ce contrôle.
- Une priorité inconnue est correctement refusée côté serveur.
- L’accès à un ticket appartenant à un autre utilisateur est interdit au rôle utilisateur.
- Le rôle technicien peut modifier le statut des tickets.

## 3. Bilan

Les principaux parcours de l’application ont été testés : connexion, consultation, création, détail, modification du statut et déconnexion.

Les contrôles d’accès, de priorité et de protection CSRF ont également été vérifiés.

**Point restant à vérifier :** la validation serveur des champs obligatoires et la persistance des données directement en base de données.