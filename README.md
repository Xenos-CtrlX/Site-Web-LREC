# Projet de Session Applications Web 1
## LREC_Lyna_Sarah_Lya-Audrey_Zaid

Équipe :
- Lyna Louma (Chef d'équipe)
- Sarah Chagnon
- Lya Audrey Elisma
- Zaid Goumeziane

***

### Consignes : 
-  Nous devons créer un site web dynamique interactif pour le LREC en utilisant les technologies vues en classe. 
-  Nous devons utiliser GitLab pour présenter le projet. 
    - Ce fichier « Readme » décrira le projet et ses configurations

### Remise : 
- Remettre une copie officielle sur GitLab et un dossier "Projet.zip" sur Léa (Une seule remise pour toute l'équipe!)
- Déposer le script SQL de la BDD avec les données.
- Le projet est à présenter le 10 décembre


***


### Liens :
- [Conversation Teams](https://teams.cloud.microsoft/l/chat/19%3A2120b4ca511f4504a1e2ea4ca9e9bb88%40thread.v2/conversations?context=%7B%22contextType%22%3A%22chat%22%7D)
- [OneDrive](https://1drv.ms/f/c/89bc2d2233d38480/IgA9ccFyTqZmT4asA3Clrv-CAbEWZM6HWpTZAYIDVtN7S7g)

#### Documentation du cours
- [Notes de cours](https://crosemont-lea.omnivox.ca/cvir/ddle/ListeDocuments.aspx?C=ROS&E=P&L=FRA&Ref=20261006091231&SID=58559efa-5749-4dcf-a27b-79670d42c979&Info=cW16UXBvUERsWXQwYW5Zd2d4aGRjMCtmSTNjMGVYbVlmZTg1a28zSnpJcEp0U3ZvUEhkd1YwY0xuM3ZRRnE0SU1qaUJzZERiT1dXMFVKWVdTNy85Z29mSkJaTWlNbE9aNWYrcUpsUUxlUmFkaC9sbm9CNFcvR3c1cnZaTC9Ic3VmL2xGbnhEb1lwVWxnRzYrTGVLSVVsbUp5MHJHb0pkaHhYR0J5RDRxN0RzQmtWYUtYdjRxdnQ3L3pTRUpqTXlG)


***


## Étape 1

Ce qu'il faut faire d'ici le 9 novembre :
- Valider la composition de l’équipe
- Identifier les fonctionnalités offertes par l’application et le public cible 
- Valider le design : 
    - Présenter des maquettes (version complète du site et version mobile) 
- Répartition des tâches entre coéquipiers 
- Éléments du site statique (HTML/CSS/Bootstrap) 
- Le site doit contenir les gabarits HTML/CSS des pages web qui seront dynamique dans l’étape 2 
- Création du dépôt Git. 
- Conception du model des données (schéma relationnel de la base des données et le script SQL) 


***


## Étape 2

Ce qu'il faut faire d'ici le 10 décembre :
- Avoir une nouvelle réunion d'équipe afin de rediscuter le projet, l'organisation, les tâches et leurs distribution
- Revoir les tâches incomplètes du Sprint 1 et les compléter
- Lister toutes les tâches à effectuer dans le tableau de bord de GitLab, dans le Sprint 2
- Transformer les pages HTML développées dans le Sprint 1 en pages PHP
- Créer les classes du modèle représentant les tables de la base de données
- Créer les DAOs
- Implémenter les méthodes des DAOs dans des classes d’accès aux données
- Factoriser les parties des vues qui se répètent en utilisant les inclusions (classes et gabarits
de la vue)
- Intégrer les classes de la vue en respectant le patron architectural MVC 2
- Créer les classes contrôleurs en respectant le patron architectural MVC 2 (1 contrôleur frontal +
1 contrôleur par action) (Optionnel selon l’avancement du cours)
- Intégrer la gestion des comptes utilisateurs
- Identifier les fonctionnalités du projet qui nécessitent d’être gérées par des sessions et
des cookies (par exemple : connexion, déconnexion des utilisateurs, préférences des services
offerts, etc.) et les implémenter
- Intégrer l’administration du site (formulaires pour l’ajout, la suppression, la modification et la
recherche d’éléments du site)
- Intégrer de manière pertinente les 4 opérations du CRUD (créer, lire, mettre à jour et effacer)
dans la gestion du site
- Répartir les issues et les tâches entre coéquipiers de manière équitable

Chaque membre de l’équipe doit identifier au minimum 1 ou 2 fonctionnalités qui vont des
méthodes DAOs, en passant par les contrôleurs, jusqu’aux vues en PHP, et les implémenter

Déposer une version de votre projet sur LEA et sur GitLab avec les différentes branches faites
par chaque membre de l’équipe.

L’évaluation se fera oralement à partir du 30 novembre 2026, par équipe, mais la note sera
individuelle. Le travail sera évalué en tenant compte des commits et des branches effectués par chaque membre de l’équipe dans GitLab


***


## Organisation de projet

- Tous les documents du projet doivent être mis dans le GitLab. Veuillez y mettre tous les fichiers, documents et liens dans des dossiers nommés de manière appropriée. Le OneDrive devrait seulement contenir des documents Word et les liens vers tout document partagé en ligne.
- Tout ajout de documents au GitLab doit être communiqué à l'équipe via la conversation Teams. Le nom de vos commits doivent refléter la modification que vous venez d'effectuer.
- Toutes les tâches seront affichées sur l'issue board de l'étape appropriée.
- Les membres de l'équipe doivent garder à jour les tâches qui leurs ont étées assignées dans l'issue board.
- Toute incapacité à travailler sur la tâche assignée doit être représenté dans la section "Health Status" des tâches affectées.

- Les membres de l'équipe doivent être connectés sur Teams et être dans la conversation "Projet_Final App_Web"
- Tout ajout et modification au OneDrive ou avancement dans les tâches doivent être communiquées via Teams en plus d'être refletées dans l'issue board.
- Toute incapacité à réaliser ses tâches doit être communiquée dans la conversation Teams de projet.

- Si un membre de l'équipe ne donne aucune nouvelles pour une durée de temps prolongée, ses tâches seront réassignées aux autres membres de l'équipe.


***


### Add your files

* [Create](https://docs.gitlab.com/user/project/repository/web_editor/#create-a-file) or [upload](https://docs.gitlab.com/user/project/repository/web_editor/#upload-a-file) files
* [Add files using the command line](https://docs.gitlab.com/topics/git/add_files/#add-files-to-a-git-repository) or push an existing Git repository with the following command:

```
cd existing_repo
git remote add origin https://git.dti.crosemont.quebec/2611610/lrec_lyna_sarah_lya-audrey.git
git branch -M main
git push -uf origin main
```

### Collaborate with your team

* [Invite team members and collaborators](https://docs.gitlab.com/user/project/members/)
* [Create a new merge request](https://docs.gitlab.com/user/project/merge_requests/creating_merge_requests/)
* [Automatically close issues from merge requests](https://docs.gitlab.com/user/project/issues/managing_issues/#closing-issues-automatically)
* [Enable merge request approvals](https://docs.gitlab.com/user/project/merge_requests/approvals/)
* [Set auto-merge](https://docs.gitlab.com/user/project/merge_requests/auto_merge/)

### Test and Deploy

Use the built-in continuous integration in GitLab.

* [Get started with GitLab CI/CD](https://docs.gitlab.com/ci/quick_start/)
* [Analyze your code for known vulnerabilities with Static Application Security Testing (SAST)](https://docs.gitlab.com/user/application_security/sast/)
* [Deploy to Kubernetes, Amazon EC2, or Amazon ECS using Auto Deploy](https://docs.gitlab.com/topics/autodevops/requirements/)
* [Use pull-based deployments for improved Kubernetes management](https://docs.gitlab.com/user/clusters/agent/)
* [Set up protected environments](https://docs.gitlab.com/ci/environments/protected_environments/)
